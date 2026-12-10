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

    public function test_reviewer_can_switch_beasiswa_filter_and_exclude_ineligible_ipk(): void
    {
        $reviewer = User::where('role', 'reviewer')->firstOrFail();
        $beasiswas = Beasiswa::all();
        $b1 = $beasiswas->first();
        $b2 = $beasiswas->skip(1)->firstOrFail();

        // Switching to b2 (Bantuan Ekonomi) shows its seeded criteria (45% C2)
        $this->actingAs($reviewer)
            ->get("/reviewer/dashboard?beasiswa_id={$b2->id}")
            ->assertStatus(200)
            ->assertSee($b2->nama_program)
            ->assertSee('45%');

        // Create an ineligible student (IPK 3.20 < 3.50 for b1)
        $ineligibleUser = User::create([
            'name' => 'Venty Mahasiswa',
            'username' => '24.N1.0009',
            'email' => 'venty@student.unika.ac.id',
            'password' => bcrypt('password'),
            'role' => 'mahasiswa',
        ]);
        $ineligibleProfil = ProfilMahasiswa::create([
            'user_id' => $ineligibleUser->id,
            'nim' => '24.N1.0009',
            'nama_lengkap' => 'Venty Mahasiswa',
            'fakultas' => 'Ilmu Komputer',
            'prodi' => 'Teknik Informatika',
            'semester' => 4,
            'ipk' => 3.20,
            'penghasilan_ortu' => 2000000,
            'jumlah_tanggungan' => 3,
            'skor_prestasi' => 30,
        ]);
        $ineligiblePengajuan = PengajuanBeasiswa::create([
            'profil_id' => $ineligibleProfil->id,
            'beasiswa_id' => $b1->id,
            'nomor_pendaftaran' => 'SCL-LOW-001',
            'status_tahap' => 'submitted',
            'tgl_pengajuan' => now(),
        ]);

        // Run SAW calculation for b1: ineligible applicant must remain unranked (null)
        $this->actingAs($reviewer)
            ->post("/reviewer/beasiswa/{$b1->id}/hitung-saw")
            ->assertRedirect("/reviewer/dashboard?beasiswa_id={$b1->id}");

        $this->assertNull($ineligiblePengajuan->fresh()->total_skor_saw);

        // Filtering kelayakan=tidak_memenuhi shows Venty, kelayakan=memenuhi hides Venty
        $this->actingAs($reviewer)
            ->get("/reviewer/dashboard?beasiswa_id={$b1->id}&kelayakan=tidak_memenuhi")
            ->assertStatus(200)
            ->assertSee('Venty Mahasiswa')
            ->assertDontSee('Christian Landra Wicaksono');

        $this->actingAs($reviewer)
            ->get("/reviewer/dashboard?beasiswa_id={$b1->id}&kelayakan=memenuhi")
            ->assertStatus(200)
            ->assertSee('Christian Landra Wicaksono')
            ->assertDontSee('Venty Mahasiswa');
    }

    public function test_admin_can_filter_applicants_and_cannot_approve_below_ipk_minimal(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $b1 = Beasiswa::firstOrFail();

        $lowUser = User::create([
            'name' => 'Budi IPK Rendah',
            'username' => '24.N1.0099',
            'email' => 'budi.low@student.unika.ac.id',
            'password' => bcrypt('password'),
            'role' => 'mahasiswa',
        ]);
        $lowProfil = ProfilMahasiswa::create([
            'user_id' => $lowUser->id,
            'nim' => '24.N1.0099',
            'nama_lengkap' => 'Budi IPK Rendah',
            'fakultas' => 'Ekonomi',
            'prodi' => 'Manajemen',
            'semester' => 4,
            'ipk' => 2.95,
            'penghasilan_ortu' => 1500000,
            'jumlah_tanggungan' => 2,
            'skor_prestasi' => 20,
        ]);
        $lowPengajuan = PengajuanBeasiswa::create([
            'profil_id' => $lowProfil->id,
            'beasiswa_id' => $b1->id,
            'nomor_pendaftaran' => 'SCL-ADM-099',
            'status_tahap' => 'submitted',
            'tgl_pengajuan' => now(),
        ]);

        // Filter search & kelayakan=tidak_memenuhi on Admin dashboard
        $this->actingAs($admin)
            ->get('/admin/dashboard?kelayakan=tidak_memenuhi&search=Budi')
            ->assertStatus(200)
            ->assertSee('Budi IPK Rendah')
            ->assertDontSee('Christian Landra Wicaksono');

        // Admin cannot set 'diterima' when IPK < ipk_minimal
        $this->actingAs($admin)
            ->patch("/admin/pengajuan/{$lowPengajuan->id}/status", [
                'status_tahap' => 'diterima',
                'catatan_admin' => 'Coba luluskan',
            ])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertEquals('submitted', $lowPengajuan->fresh()->status_tahap);
    }

    public function test_mahasiswa_eligibility_guard_and_saw_profile_locking_work(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $b1 = Beasiswa::firstOrFail();
        $b2 = Beasiswa::skip(1)->firstOrFail();

        // Low-IPK student cannot apply to b1 (min 3.50)
        $lowUser = User::create([
            'name' => 'Andi Syarat',
            'username' => '24.N1.0123',
            'email' => 'andi@student.unika.ac.id',
            'password' => bcrypt('password'),
            'role' => 'mahasiswa',
        ]);
        $lowProfil = ProfilMahasiswa::create([
            'user_id' => $lowUser->id,
            'nim' => '24.N1.0123',
            'nama_lengkap' => 'Andi Syarat',
            'fakultas' => 'Teknik',
            'prodi' => 'Arsitektur',
            'semester' => 4,
            'ipk' => 3.10,
            'penghasilan_ortu' => 2500000,
            'jumlah_tanggungan' => 2,
            'skor_prestasi' => 10,
        ]);

        $this->actingAs($lowUser)
            ->post("/mahasiswa/beasiswa/{$b1->id}/ajukan")
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseMissing('pengajuan_beasiswas', [
            'profil_id' => $lowProfil->id,
            'beasiswa_id' => $b1->id,
        ]);

        // Closed scholarship blocks application even when IPK meets minimum
        $b2->update(['status' => 'tutup']);
        $this->actingAs($lowUser)
            ->post("/mahasiswa/beasiswa/{$b2->id}/ajukan")
            ->assertRedirect()
            ->assertSessionHas('error');

        // Student with verifikasi_berkas cannot modify IPK/gaji/tanggungan via PUT /mahasiswa/profil
        $verifiedStudent = User::where('role', 'mahasiswa')->firstOrFail();
        $verifiedProfil = $verifiedStudent->profilMahasiswa;
        $pengajuan = PengajuanBeasiswa::where('profil_id', $verifiedProfil->id)->firstOrFail();
        $pengajuan->update(['status_tahap' => 'verifikasi_berkas']);

        $origIpk = (float) $verifiedProfil->ipk;
        $origGaji = (float) $verifiedProfil->penghasilan_ortu;

        $this->actingAs($verifiedStudent)
            ->put('/mahasiswa/profil', [
                'nama_lengkap' => $verifiedProfil->nama_lengkap,
                'fakultas' => $verifiedProfil->fakultas,
                'prodi' => $verifiedProfil->prodi,
                'semester' => $verifiedProfil->semester,
                'ipk' => 4.00,
                'penghasilan_ortu' => 1000,
                'jumlah_tanggungan' => 10,
            ])
            ->assertRedirect();

        $this->assertEquals($origIpk, (float) $verifiedProfil->fresh()->ipk);
        $this->assertEquals($origGaji, (float) $verifiedProfil->fresh()->penghasilan_ortu);

        // Admin can correct verified SAW parameters on verifikasi page
        $this->actingAs($admin)
            ->patch("/admin/pengajuan/{$pengajuan->id}/data-saw", [
                'ipk' => 3.88,
                'penghasilan_ortu' => 3100000,
                'jumlah_tanggungan' => 3,
            ])
            ->assertRedirect();

        $this->assertEquals(3.88, (float) $verifiedProfil->fresh()->ipk);
    }

    public function test_admin_can_edit_beasiswa_and_update_criteria_weights(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $b1 = Beasiswa::with('kriteria')->firstOrFail();

        $this->actingAs($admin)
            ->get("/admin/beasiswa/{$b1->id}/edit")
            ->assertStatus(200)
            ->assertSee($b1->nama_program);

        $invalidKriteria = [];
        foreach ($b1->kriteria as $crit) {
            $invalidKriteria[$crit->id] = [
                'bobot' => 10, // total = 40% != 100%
                'sifat' => $crit->sifat,
            ];
        }

        $this->actingAs($admin)
            ->put("/admin/beasiswa/{$b1->id}", [
                'nama_program' => $b1->nama_program,
                'kategori' => $b1->kategori,
                'penyelenggara' => $b1->penyelenggara,
                'kuota' => 12,
                'ipk_minimal' => 3.45,
                'tgl_buka' => $b1->tgl_buka->toDateString(),
                'tgl_tutup' => $b1->tgl_tutup->toDateString(),
                'status' => 'buka',
                'kriteria' => $invalidKriteria,
            ])
            ->assertSessionHasErrors('kriteria');

        $validWeights = [45, 25, 15, 15];
        $validKriteria = [];
        foreach ($b1->kriteria->values() as $idx => $crit) {
            $validKriteria[$crit->id] = [
                'bobot' => $validWeights[$idx],
                'sifat' => $crit->sifat,
            ];
        }

        $this->actingAs($admin)
            ->put("/admin/beasiswa/{$b1->id}", [
                'nama_program' => $b1->nama_program . ' Revisi',
                'kategori' => $b1->kategori,
                'penyelenggara' => $b1->penyelenggara,
                'kuota' => 15,
                'ipk_minimal' => 3.45,
                'tgl_buka' => $b1->tgl_buka->toDateString(),
                'tgl_tutup' => $b1->tgl_tutup->toDateString(),
                'status' => 'tutup',
                'kriteria' => $validKriteria,
            ])
            ->assertRedirect('/admin/beasiswa');

        $b1->refresh();
        $this->assertEquals(15, $b1->kuota);
        $this->assertEquals('tutup', $b1->status);
        $this->assertEquals(45.0, (float) $b1->kriteria->firstWhere('kode_kriteria', 'C1')->bobot);
    }

    public function test_mahasiswa_sees_saw_breakdown_and_can_open_printable_card(): void
    {
        $reviewer = User::where('role', 'reviewer')->firstOrFail();
        $mahasiswa = User::where('role', 'mahasiswa')->firstOrFail();
        $otherMahasiswa = User::where('role', 'mahasiswa')->skip(1)->firstOrFail();
        $pengajuan = PengajuanBeasiswa::where('profil_id', $mahasiswa->profilMahasiswa->id)->firstOrFail();

        $this->actingAs($reviewer)
            ->post("/reviewer/beasiswa/{$pengajuan->beasiswa_id}/hitung-saw")
            ->assertRedirect();

        $this->actingAs($mahasiswa)
            ->get('/mahasiswa/dashboard')
            ->assertStatus(200)
            ->assertSee('Hasil Seleksi')
            ->assertSee('Cetak Kartu');

        $this->actingAs($mahasiswa)
            ->get("/mahasiswa/pengajuan/{$pengajuan->id}/cetak")
            ->assertStatus(200)
            ->assertSee($pengajuan->nomor_pendaftaran)
            ->assertSee('Rincian Skor Simple Additive Weighting');

        $this->actingAs($otherMahasiswa)
            ->get("/mahasiswa/pengajuan/{$pengajuan->id}/cetak")
            ->assertStatus(403);
    }

    public function test_reviewer_and_admin_can_export_saw_ranking_csv_while_mahasiswa_is_forbidden(): void
    {
        $reviewer = User::where('role', 'reviewer')->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();
        $mahasiswa = User::where('role', 'mahasiswa')->firstOrFail();
        $beasiswa = Beasiswa::firstOrFail();
        $beasiswa->update(['kuota' => 2]);

        foreach (ProfilMahasiswa::all() as $profil) {
            PengajuanBeasiswa::firstOrCreate(
                ['profil_id' => $profil->id, 'beasiswa_id' => $beasiswa->id],
                [
                    'nomor_pendaftaran' => 'SCL-CSV-' . $profil->id,
                    'status_tahap' => 'submitted',
                    'tgl_pengajuan' => now(),
                ]
            );
        }

        $this->actingAs($reviewer)
            ->post("/reviewer/beasiswa/{$beasiswa->id}/hitung-saw")
            ->assertRedirect();

        $reviewerResponse = $this->actingAs($reviewer)
            ->get("/reviewer/beasiswa/{$beasiswa->id}/export-csv");

        $reviewerResponse->assertStatus(200);
        $this->assertStringContainsString('text/csv', strtolower((string) $reviewerResponse->headers->get('Content-Type')));
        $this->assertStringContainsString('.csv', (string) $reviewerResponse->headers->get('Content-Disposition'));

        $csv = $reviewerResponse->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);
        $this->assertStringContainsString('Peringkat', $csv);
        $this->assertStringContainsString('Nomor Pendaftaran', $csv);
        $this->assertStringContainsString('Skor SAW (Vi)', $csv);
        $this->assertStringContainsString('Rekomendasi', $csv);
        $this->assertStringContainsString('Christian Landra Wicaksono', $csv);
        $this->assertStringContainsString('24.N2.0003', $csv);
        $this->assertStringContainsString('Masuk Kuota', $csv);
        $this->assertStringContainsString('Cadangan', $csv);

        $adminResponse = $this->actingAs($admin)
            ->get("/reviewer/beasiswa/{$beasiswa->id}/export-csv");

        $adminResponse->assertStatus(200);
        $this->assertStringContainsString('text/csv', strtolower((string) $adminResponse->headers->get('Content-Type')));
        $this->assertStringContainsString('Christian Landra Wicaksono', $adminResponse->streamedContent());

        $this->actingAs($mahasiswa)
            ->get("/reviewer/beasiswa/{$beasiswa->id}/export-csv")
            ->assertStatus(403);
    }

    public function test_closed_beasiswa_remains_visible_on_reviewer_dashboard(): void
    {
        $reviewer = User::where('role', 'reviewer')->firstOrFail();
        $beasiswas = Beasiswa::orderBy('id')->get();
        $openBeasiswa = $beasiswas->first();
        $closedBeasiswa = $beasiswas->skip(1)->firstOrFail();

        $closedBeasiswa->update(['status' => 'tutup']);

        $response = $this->actingAs($reviewer)
            ->get('/reviewer/dashboard');

        $response->assertStatus(200)
            ->assertSee('[Tutup] ' . $closedBeasiswa->nama_program);

        $html = $response->getContent();
        $selectStart = strpos($html, 'id="filter-beasiswa"');
        $this->assertNotFalse($selectStart);
        $openPos = strpos($html, $openBeasiswa->nama_program, $selectStart);
        $closedPos = strpos($html, '[Tutup] ' . $closedBeasiswa->nama_program, $selectStart);
        $this->assertNotFalse($openPos);
        $this->assertNotFalse($closedPos);
        $this->assertLessThan($closedPos, $openPos);

        $this->actingAs($reviewer)
            ->get("/reviewer/dashboard?beasiswa_id={$closedBeasiswa->id}")
            ->assertStatus(200)
            ->assertSee($closedBeasiswa->nama_program)
            ->assertSee('Program Tutup')
            ->assertSee("/reviewer/beasiswa/{$closedBeasiswa->id}/export-csv");
    }

    public function test_admin_beasiswa_destroy_blocks_when_has_applicants_and_succeeds_when_empty(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $beasiswaWithApplicants = Beasiswa::firstOrFail();

        // Program yang sudah memiliki pelamar wajib ditolak penghapusannya
        $this->actingAs($admin)
            ->delete("/admin/beasiswa/{$beasiswaWithApplicants->id}")
            ->assertRedirect('/admin/beasiswa')
            ->assertSessionHas('error');

        $this->assertDatabaseHas('beasiswas', ['id' => $beasiswaWithApplicants->id]);

        // Program baru tanpa pelamar dapat dihapus beserta kriterianya
        $emptyBeasiswa = Beasiswa::create([
            'nama_program' => 'Beasiswa Uji Hapus 2026',
            'kategori' => 'Internal',
            'penyelenggara' => 'UNIKA Soegijapranata',
            'kuota' => 3,
            'tgl_buka' => now()->toDateString(),
            'tgl_tutup' => now()->addDays(14)->toDateString(),
            'ipk_minimal' => 3.25,
            'status' => 'buka',
        ]);

        $emptyBeasiswa->kriteria()->create([
            'kode_kriteria' => 'C1',
            'nama_kriteria' => 'IPK',
            'bobot' => 100.00,
            'sifat' => 'benefit',
        ]);

        $this->actingAs($admin)
            ->delete("/admin/beasiswa/{$emptyBeasiswa->id}")
            ->assertRedirect('/admin/beasiswa')
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('beasiswas', ['id' => $emptyBeasiswa->id]);
        $this->assertDatabaseMissing('kriteria_penilaians', ['beasiswa_id' => $emptyBeasiswa->id]);
    }

    public function test_admin_approve_kuota_only_approves_eligible_top_saw_candidates_up_to_quota(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        $beasiswa = Beasiswa::create([
            'nama_program' => 'Beasiswa Uji Kuota SAW 2026',
            'kategori' => 'Prestasi Akademik',
            'penyelenggara' => 'UNIKA Soegijapranata',
            'kuota' => 2,
            'tgl_buka' => now()->toDateString(),
            'tgl_tutup' => now()->addDays(30)->toDateString(),
            'ipk_minimal' => 3.50,
            'status' => 'buka',
        ]);

        $profilEligible = ProfilMahasiswa::where('ipk', '>=', 3.50)->orderBy('id')->take(3)->get();
        $profilIneligible = ProfilMahasiswa::where('ipk', '<', 3.50)->firstOrFail();

        // Kandidat #1: eligible, seleksi_saw, skor tertinggi (0.9400) -> harus diterima
        $pTop1 = PengajuanBeasiswa::create([
            'profil_id' => $profilEligible[0]->id,
            'beasiswa_id' => $beasiswa->id,
            'nomor_pendaftaran' => 'SCL-KTA-001',
            'status_tahap' => 'seleksi_saw',
            'total_skor_saw' => 0.9400,
            'tgl_pengajuan' => now(),
        ]);

        // Kandidat #2: eligible, verifikasi_berkas, skor tertinggi kedua (0.8750) -> harus diterima
        $pTop2 = PengajuanBeasiswa::create([
            'profil_id' => $profilEligible[1]->id,
            'beasiswa_id' => $beasiswa->id,
            'nomor_pendaftaran' => 'SCL-KTA-002',
            'status_tahap' => 'verifikasi_berkas',
            'total_skor_saw' => 0.8750,
            'tgl_pengajuan' => now(),
        ]);

        // Kandidat #3: eligible, seleksi_saw, skor ketiga (0.7600) -> di luar kuota 2, tetap seleksi_saw
        $pThird = PengajuanBeasiswa::create([
            'profil_id' => $profilEligible[2]->id,
            'beasiswa_id' => $beasiswa->id,
            'nomor_pendaftaran' => 'SCL-KTA-003',
            'status_tahap' => 'seleksi_saw',
            'total_skor_saw' => 0.7600,
            'tgl_pengajuan' => now(),
        ]);

        // Kandidat tidak memenuhi IPK minimal meski punya total_skor_saw tinggi -> wajib dilewati
        $pIneligible = PengajuanBeasiswa::create([
            'profil_id' => $profilIneligible->id,
            'beasiswa_id' => $beasiswa->id,
            'nomor_pendaftaran' => 'SCL-KTA-004',
            'status_tahap' => 'seleksi_saw',
            'total_skor_saw' => 0.9950,
            'tgl_pengajuan' => now(),
        ]);

        $this->actingAs($admin)
            ->post("/admin/beasiswa/{$beasiswa->id}/approve-kuota")
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertEquals('diterima', $pTop1->fresh()->status_tahap);
        $this->assertNotEmpty($pTop1->fresh()->catatan_admin);
        $this->assertEquals('diterima', $pTop2->fresh()->status_tahap);
        $this->assertNotEmpty($pTop2->fresh()->catatan_admin);
        $this->assertEquals('seleksi_saw', $pThird->fresh()->status_tahap);
        $this->assertEquals('seleksi_saw', $pIneligible->fresh()->status_tahap);

        // Pemanggilan ulang saat kuota sudah penuh (2/2) harus ditolak dengan flash error
        $this->actingAs($admin)
            ->post("/admin/beasiswa/{$beasiswa->id}/approve-kuota")
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertEquals('seleksi_saw', $pThird->fresh()->status_tahap);
    }

    public function test_berkas_verification_guards_and_bulk_validate_all_work(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');

        $admin = User::where('role', 'admin')->firstOrFail();
        $mahasiswa = User::where('role', 'mahasiswa')->firstOrFail();
        $pengajuan = PengajuanBeasiswa::where('profil_id', $mahasiswa->profilMahasiswa->id)->firstOrFail();
        $pengajuan->update(['status_tahap' => 'draft']);

        // 1 dokumen wajib belum cukup untuk submit final atau naik ke verifikasi_berkas
        $khs = \App\Models\BerkasSyarat::create([
            'pengajuan_id' => $pengajuan->id,
            'nama_dokumen' => 'Transkrip Nilai (KHS)',
            'file_path' => 'berkas_beasiswa/test/khs.pdf',
            'file_type' => 'pdf',
            'file_size' => 100,
            'wajib' => true,
            'status_verifikasi' => 'pending',
        ]);

        $this->actingAs($mahasiswa)
            ->post("/mahasiswa/pengajuan/{$pengajuan->id}/submit")
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertEquals('draft', $pengajuan->fresh()->status_tahap);

        // Admin memvalidasi 1 berkas wajib: status tetap draft karena baru 1/4 berkas wajib
        $this->actingAs($admin)
            ->patch("/admin/berkas/{$khs->id}/status", ['status_verifikasi' => 'valid'])
            ->assertRedirect();
        $this->assertEquals('draft', $pengajuan->fresh()->status_tahap);

        // Lengkapi 3 berkas wajib lainnya sehingga total 4 berkas wajib
        foreach (['Kartu Keluarga (KK)', 'Slip Gaji Orang Tua / SKTM', 'KTM / KTP'] as $idx => $docName) {
            \App\Models\BerkasSyarat::create([
                'pengajuan_id' => $pengajuan->id,
                'nama_dokumen' => $docName,
                'file_path' => "berkas_beasiswa/test/doc_{$idx}.pdf",
                'file_type' => 'pdf',
                'file_size' => 100,
                'wajib' => true,
                'status_verifikasi' => 'pending',
            ]);
        }

        // Sekarang mahasiswa bisa submit final -> submitted
        $this->actingAs($mahasiswa)
            ->post("/mahasiswa/pengajuan/{$pengajuan->id}/submit")
            ->assertRedirect('/mahasiswa/dashboard');
        $this->assertEquals('submitted', $pengajuan->fresh()->status_tahap);

        // Admin klik "Tandai Semua Valid" -> semua berkas valid & status naik ke verifikasi_berkas
        $this->actingAs($admin)
            ->patch("/admin/pengajuan/{$pengajuan->id}/berkas-valid-semua")
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertEquals('verifikasi_berkas', $pengajuan->fresh()->status_tahap);
        $this->assertEquals(0, $pengajuan->berkas()->where('status_verifikasi', '!=', 'valid')->count());

        // Jika status sudah diterima, update berkas tidak boleh menurunkan status & mahasiswa tidak bisa upload/submit lagi
        $pengajuan->update(['status_tahap' => 'diterima']);
        $this->actingAs($admin)
            ->patch("/admin/berkas/{$khs->id}/status", ['status_verifikasi' => 'valid'])
            ->assertRedirect();
        $this->assertEquals('diterima', $pengajuan->fresh()->status_tahap);

        $this->actingAs($mahasiswa)
            ->post("/mahasiswa/pengajuan/{$pengajuan->id}/submit")
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertEquals('diterima', $pengajuan->fresh()->status_tahap);

        $file = \Illuminate\Http\UploadedFile::fake()->createWithContent('baru.pdf', '%PDF-1.4 test');
        $this->actingAs($mahasiswa)
            ->post("/mahasiswa/pengajuan/{$pengajuan->id}/berkas", [
                'nama_dokumen' => 'Transkrip Nilai (KHS)',
                'file' => $file,
            ])
            ->assertRedirect()
            ->assertSessionHas('error');
    }

    public function test_admin_quota_guard_tolak_sisa_category_weights_and_setup_database_protection(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        // /setup-database harus diblokir (403) untuk guest di luar environment local
        $this->get('/setup-database')->assertStatus(403);

        // Membuat program Bantuan Ekonomi via admin harus menghasilkan bobot default C2 = 45%
        $this->actingAs($admin)
            ->post('/admin/beasiswa', [
                'nama_program' => 'Beasiswa Ekonomi Uji 2026',
                'kategori' => 'Bantuan Ekonomi',
                'penyelenggara' => 'UNIKA Soegijapranata',
                'kuota' => 1,
                'tgl_buka' => now()->toDateString(),
                'tgl_tutup' => now()->addDays(20)->toDateString(),
                'ipk_minimal' => 3.00,
            ])
            ->assertRedirect('/admin/beasiswa');

        $beasiswa = Beasiswa::where('nama_program', 'Beasiswa Ekonomi Uji 2026')->with('kriteria')->firstOrFail();
        $this->assertEquals(45.0, (float) $beasiswa->kriteria->firstWhere('kode_kriteria', 'C2')->bobot);

        $profils = ProfilMahasiswa::orderBy('id')->take(3)->get();
        $p1 = PengajuanBeasiswa::create([
            'profil_id' => $profils[0]->id,
            'beasiswa_id' => $beasiswa->id,
            'nomor_pendaftaran' => 'SCL-EKO-001',
            'status_tahap' => 'diterima',
            'tgl_pengajuan' => now(),
        ]);
        $p2 = PengajuanBeasiswa::create([
            'profil_id' => $profils[1]->id,
            'beasiswa_id' => $beasiswa->id,
            'nomor_pendaftaran' => 'SCL-EKO-002',
            'status_tahap' => 'seleksi_saw',
            'tgl_pengajuan' => now(),
        ]);
        $p3 = PengajuanBeasiswa::create([
            'profil_id' => $profils[2]->id,
            'beasiswa_id' => $beasiswa->id,
            'nomor_pendaftaran' => 'SCL-EKO-003',
            'status_tahap' => 'verifikasi_berkas',
            'tgl_pengajuan' => now(),
        ]);

        // Manual approve p2 harus ditolak karena kuota 1/1 sudah penuh
        $this->actingAs($admin)
            ->patch("/admin/pengajuan/{$p2->id}/status", ['status_tahap' => 'diterima'])
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertEquals('seleksi_saw', $p2->fresh()->status_tahap);

        // Tolak sisa kandidat: p2 & p3 menjadi ditolak, p1 tetap diterima
        $this->actingAs($admin)
            ->post("/admin/beasiswa/{$beasiswa->id}/tolak-sisa")
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertEquals('diterima', $p1->fresh()->status_tahap);
        $this->assertEquals('ditolak', $p2->fresh()->status_tahap);
        $this->assertNotEmpty($p2->fresh()->catatan_admin);
        $this->assertEquals('ditolak', $p3->fresh()->status_tahap);
    }

    public function test_reviewer_saw_handles_zero_income_preserves_submitted_status_shows_matrix_and_stale_banner(): void
    {
        $reviewer = User::where('role', 'reviewer')->firstOrFail();

        $beasiswa = Beasiswa::create([
            'nama_program' => 'Beasiswa Uji Matriks SAW 2026',
            'kategori' => 'Bantuan Ekonomi',
            'penyelenggara' => 'UNIKA Soegijapranata',
            'kuota' => 2,
            'tgl_buka' => now()->toDateString(),
            'tgl_tutup' => now()->addDays(20)->toDateString(),
            'ipk_minimal' => 3.00,
            'status' => 'buka',
        ]);

        $profils = ProfilMahasiswa::orderBy('id')->take(2)->get();
        $profils[0]->update(['ipk' => 3.60, 'penghasilan_ortu' => 0, 'jumlah_tanggungan' => 4, 'skor_prestasi' => 80]);
        $profils[1]->update(['ipk' => 3.60, 'penghasilan_ortu' => 2000000, 'jumlah_tanggungan' => 4, 'skor_prestasi' => 80]);

        $pVerified = PengajuanBeasiswa::create([
            'profil_id' => $profils[0]->id,
            'beasiswa_id' => $beasiswa->id,
            'nomor_pendaftaran' => 'SCL-MTX-001',
            'status_tahap' => 'verifikasi_berkas',
            'tgl_pengajuan' => now(),
        ]);

        $pSubmitted = PengajuanBeasiswa::create([
            'profil_id' => $profils[1]->id,
            'beasiswa_id' => $beasiswa->id,
            'nomor_pendaftaran' => 'SCL-MTX-002',
            'status_tahap' => 'submitted',
            'tgl_pengajuan' => now(),
        ]);

        $this->actingAs($reviewer)
            ->post("/reviewer/beasiswa/{$beasiswa->id}/hitung-saw")
            ->assertRedirect("/reviewer/dashboard?beasiswa_id={$beasiswa->id}");

        // Status verifikasi_berkas naik ke seleksi_saw, tetapi submitted tetap submitted (belum diverifikasi Admin)
        $this->assertEquals('seleksi_saw', $pVerified->fresh()->status_tahap);
        $this->assertEquals('submitted', $pSubmitted->fresh()->status_tahap);

        // Normalisasi C2 untuk gaji Rp 2.000.000 tidak hancur menjadi ~0 meski ada kandidat bergaji Rp 0
        $c2Submitted = $pSubmitted->penilaianSaw()
            ->whereHas('kriteria', fn ($q) => $q->where('kode_kriteria', 'C2'))
            ->firstOrFail();
        $this->assertEquals(1.0, round((float) $c2Submitted->nilai_normalisasi, 4));

        // Dashboard menampilkan panel matriks normalisasi dan tidak menampilkan banner stale saat baru dihitung
        $this->actingAs($reviewer)
            ->get("/reviewer/dashboard?beasiswa_id={$beasiswa->id}")
            ->assertStatus(200)
            ->assertSee('Matriks Normalisasi SAW')
            ->assertSee('R = 1.0000')
            ->assertDontSee('Skor SAW Perlu Dihitung Ulang');

        // Setelah skor prestasi diubah di waktu berikutnya, banner "Skor SAW Perlu Dihitung Ulang" harus muncul
        $this->travel(2)->minutes();
        $this->actingAs($reviewer)
            ->patch("/reviewer/pengajuan/{$pVerified->id}/skor-prestasi", ['skor_prestasi' => 95])
            ->assertRedirect();

        $this->actingAs($reviewer)
            ->get("/reviewer/dashboard?beasiswa_id={$beasiswa->id}")
            ->assertStatus(200)
            ->assertSee('Skor SAW Perlu Dihitung Ulang');
    }
}
