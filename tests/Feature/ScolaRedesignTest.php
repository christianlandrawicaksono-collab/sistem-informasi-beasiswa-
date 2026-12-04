<?php

namespace Tests\Feature;

use App\Models\Beasiswa;
use App\Models\PengajuanBeasiswa;
use App\Models\ProfilMahasiswa;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ScolaRedesignTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_public_pages_render_with_nomu_vite_assets(): void
    {
        $beasiswa = Beasiswa::firstOrFail();

        foreach (['/', '/login', '/register', "/beasiswa/{$beasiswa->id}"] as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200);
            $content = $response->getContent();
            $this->assertTrue(
                str_contains($content, 'build/assets/app-') || str_contains($content, 'resources/css/app.css'),
                "Expected Vite built assets or dev server script on {$uri}"
            );
        }
    }

    public function test_mahasiswa_portal_pages_render_properly(): void
    {
        $mahasiswa = User::where('role', 'mahasiswa')->firstOrFail();
        $pengajuan = PengajuanBeasiswa::firstOrFail();

        $this->actingAs($mahasiswa)->get('/mahasiswa/dashboard')->assertStatus(200);
        $this->actingAs($mahasiswa)->get('/mahasiswa/profil')->assertStatus(200);
        $this->actingAs($mahasiswa)->get("/mahasiswa/pengajuan/{$pengajuan->id}/berkas")->assertStatus(200);
    }

    public function test_admin_portal_pages_render_properly(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $pengajuan = PengajuanBeasiswa::firstOrFail();

        $this->actingAs($admin)->get('/admin/dashboard')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/beasiswa')->assertStatus(200);
        $this->actingAs($admin)->get('/admin/beasiswa/create')->assertStatus(200);
        $this->actingAs($admin)->get("/admin/verifikasi/{$pengajuan->id}")->assertStatus(200);
    }

    public function test_reviewer_saw_dashboard_and_calculation_work(): void
    {
        $reviewer = User::where('role', 'reviewer')->firstOrFail();
        $beasiswa = Beasiswa::firstOrFail();

        foreach (ProfilMahasiswa::all() as $profil) {
            PengajuanBeasiswa::firstOrCreate(
                ['profil_id' => $profil->id, 'beasiswa_id' => $beasiswa->id],
                [
                    'nomor_pendaftaran' => 'SCL-TEST-' . $profil->id,
                    'status_tahap' => 'submitted',
                    'tgl_pengajuan' => now(),
                ]
            );
        }

        $this->actingAs($reviewer)
            ->post("/reviewer/beasiswa/{$beasiswa->id}/hitung-saw")
            ->assertRedirect();

        $this->actingAs($reviewer)
            ->get('/reviewer/dashboard')
            ->assertStatus(200)
            ->assertSee('0.9735')
            ->assertSee('Penilaian Skor Prestasi Pelamar');
    }

    public function test_mahasiswa_cannot_falsify_skor_prestasi_and_reviewer_can_score(): void
    {
        $mahasiswa = User::where('role', 'mahasiswa')->firstOrFail();
        $reviewer = User::where('role', 'reviewer')->firstOrFail();
        $profil = $mahasiswa->profilMahasiswa;
        $initialScore = (int) $profil->skor_prestasi;
        $pengajuan = PengajuanBeasiswa::firstOrFail();

        // Mahasiswa attempts to inject skor_prestasi=100 in profile update
        $this->actingAs($mahasiswa)
            ->put('/mahasiswa/profil', [
                'nama_lengkap' => $profil->nama_lengkap,
                'fakultas' => $profil->fakultas,
                'prodi' => $profil->prodi,
                'semester' => $profil->semester,
                'ipk' => $profil->ipk,
                'penghasilan_ortu' => $profil->penghasilan_ortu,
                'jumlah_tanggungan' => $profil->jumlah_tanggungan,
                'skor_prestasi' => 100,
            ])
            ->assertRedirect();

        $this->assertEquals($initialScore, (int) $profil->fresh()->skor_prestasi);

        // Reviewer updates skor_prestasi via rubric + numeric input route
        $this->actingAs($reviewer)
            ->patch("/reviewer/pengajuan/{$pengajuan->id}/skor-prestasi", [
                'skor_prestasi' => 92,
            ])
            ->assertRedirect();

        $this->assertEquals(92, (int) $pengajuan->profil->fresh()->skor_prestasi);
    }

    public function test_berkas_upload_and_secure_viewing_work(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');

        $mahasiswa = User::where('role', 'mahasiswa')->firstOrFail();
        $otherMahasiswa = User::where('role', 'mahasiswa')->skip(1)->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();
        $pengajuan = PengajuanBeasiswa::where('profil_id', $mahasiswa->profilMahasiswa->id)->firstOrFail();

        $file = \Illuminate\Http\UploadedFile::fake()->createWithContent('transkrip.pdf', '%PDF-1.4 test content');

        $this->actingAs($mahasiswa)
            ->post("/mahasiswa/pengajuan/{$pengajuan->id}/berkas", [
                'nama_dokumen' => 'Transkrip Nilai (KHS)',
                'file' => $file,
            ])
            ->assertRedirect();

        $berkas = \App\Models\BerkasSyarat::where('pengajuan_id', $pengajuan->id)->firstOrFail();
        $this->assertNotEmpty($berkas->file_data);

        // Owner & Admin can view, another student gets 403
        $this->actingAs($mahasiswa)->get("/berkas/{$berkas->id}/lihat")->assertStatus(200);
        $this->actingAs($admin)->get("/berkas/{$berkas->id}/lihat")->assertStatus(200);
        $this->actingAs($otherMahasiswa)->get("/berkas/{$berkas->id}/lihat")->assertStatus(403);

        // Mahasiswa B can upload KHS in PNG format and see PNG badge
        $otherPengajuan = PengajuanBeasiswa::create([
            'profil_id' => $otherMahasiswa->profilMahasiswa->id,
            'beasiswa_id' => $pengajuan->beasiswa_id,
            'nomor_pendaftaran' => 'SCL-PNG-001',
            'status_tahap' => 'draft',
            'tgl_pengajuan' => now(),
        ]);
        $pngFile = \Illuminate\Http\UploadedFile::fake()->createWithContent('khs.png', "\x89PNG\r\n\x1a\nfake");

        $this->actingAs($otherMahasiswa)
            ->post("/mahasiswa/pengajuan/{$otherPengajuan->id}/berkas", [
                'nama_dokumen' => 'Transkrip Nilai (KHS)',
                'file' => $pngFile,
            ])
            ->assertRedirect();

        $this->actingAs($otherMahasiswa)->get("/mahasiswa/pengajuan/{$otherPengajuan->id}/berkas")->assertStatus(200)->assertSee('PNG');
        $this->actingAs($admin)->get("/admin/verifikasi/{$otherPengajuan->id}")->assertStatus(200)->assertSee('PNG');
    }
}
