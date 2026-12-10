<?php

namespace App\Http\Controllers;

use App\Models\Beasiswa;
use App\Models\BerkasSyarat;
use App\Models\PengajuanBeasiswa;
use App\Models\ProfilMahasiswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MahasiswaController extends Controller
{
    public function dashboard(): View
    {
        $user = Auth::user();
        $profil = $user->profilMahasiswa ?? ProfilMahasiswa::firstOrCreate(
            ['user_id' => $user->id],
            [
                'nim' => $user->username ?? '24.N2.0001',
                'nama_lengkap' => $user->name,
                'fakultas' => 'Ilmu Komputer',
                'prodi' => 'Sistem Informasi',
                'semester' => 1,
            ]
        );

        $pengajuanAktif = PengajuanBeasiswa::with(['beasiswa.kriteria', 'berkas', 'penilaianSaw.kriteria'])
            ->where('profil_id', $profil->id)
            ->latest()
            ->first();

        // Rekomendasi beasiswa berdasarkan IPK dan prodi
        $rekomendasi = Beasiswa::where('status', 'buka')
            ->where('ipk_minimal', '<=', $profil->ipk ?: 0)
            ->take(3)
            ->get();

        $semuaPengajuan = PengajuanBeasiswa::with(['beasiswa', 'penilaianSaw.kriteria'])
            ->where('profil_id', $profil->id)
            ->latest()
            ->get();

        return view('mahasiswa.dashboard', compact('user', 'profil', 'pengajuanAktif', 'rekomendasi', 'semuaPengajuan'));
    }

    public function profil(): View
    {
        $user = Auth::user();
        $profil = $user->profilMahasiswa;
        $isSawLocked = $profil
            ? $profil->pengajuan()->whereIn('status_tahap', ['verifikasi_berkas', 'seleksi_saw', 'diterima'])->exists()
            : false;

        return view('mahasiswa.profil', compact('user', 'profil', 'isSawLocked'));
    }

    public function updateProfil(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $profil = $user->profilMahasiswa;
        $isSawLocked = $profil->pengajuan()
            ->whereIn('status_tahap', ['verifikasi_berkas', 'seleksi_saw', 'diterima'])
            ->exists();

        $rules = [
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'fakultas' => ['required', 'string', 'max:100'],
            'prodi' => ['required', 'string', 'max:100'],
            'semester' => ['required', 'integer', 'min:1', 'max:14'],
            'alamat' => ['nullable', 'string'],
            'no_hp' => ['nullable', 'string', 'max:20'],
        ];

        if (!$isSawLocked) {
            $rules['ipk'] = ['required', 'numeric', 'min:0.00', 'max:4.00'];
            $rules['penghasilan_ortu'] = ['required', 'numeric', 'min:0'];
            $rules['jumlah_tanggungan'] = ['required', 'integer', 'min:0'];
        }

        $validated = $request->validate($rules);

        $profil->update($validated);
        $user->update(['name' => $validated['nama_lengkap']]);

        $msg = $isSawLocked
            ? 'Data kontak berhasil disimpan. IPK, gaji ortu, & tanggungan tetap dikunci karena berkas sudah diverifikasi.'
            : 'Profil dan data akademik berhasil disimpan!';

        return back()->with('success', $msg);
    }

    public function ajukan(Beasiswa $beasiswa): RedirectResponse
    {
        $user = Auth::user();
        $profil = $user->profilMahasiswa;

        if ($beasiswa->status !== 'buka' || now()->toDateString() > $beasiswa->tgl_tutup->toDateString()) {
            return back()->with('error', 'Pendaftaran untuk program beasiswa ini sudah ditutup.');
        }

        if ((float) ($profil->ipk ?? 0) < (float) $beasiswa->ipk_minimal) {
            return back()->with(
                'error',
                'IPK Anda (' . number_format((float) ($profil->ipk ?? 0), 2) . ') belum memenuhi syarat minimal program ini (' . number_format((float) $beasiswa->ipk_minimal, 2) . ').'
            );
        }

        // Cek apakah sudah pernah mengajukan
        $sudahAda = PengajuanBeasiswa::where('profil_id', $profil->id)
            ->where('beasiswa_id', $beasiswa->id)
            ->exists();

        if ($sudahAda) {
            return back()->with('error', 'Anda sudah mengajukan pendaftaran untuk program beasiswa ini.');
        }

        $pengajuan = PengajuanBeasiswa::create([
            'profil_id' => $profil->id,
            'beasiswa_id' => $beasiswa->id,
            'nomor_pendaftaran' => 'SCL-' . date('Y') . '-' . strtoupper(Str::random(5)),
            'status_tahap' => 'draft',
            'tgl_pengajuan' => now(),
        ]);

        return redirect()->route('mahasiswa.berkas', $pengajuan->id)->with('success', 'Pengajuan berhasil dibuat! Sekarang tinggal upload berkas syaratnya ya.');
    }

    public function berkas(PengajuanBeasiswa $pengajuan): View
    {
        $this->authorizeAccess($pengajuan);
        $pengajuan->load(['beasiswa', 'berkas']);

        $dokumenWajib = [
            'Transkrip Nilai (KHS)',
            'Kartu Keluarga (KK)',
            'Slip Gaji Orang Tua / SKTM',
            'KTM / KTP',
            'Sertifikat Prestasi (Opsional)',
        ];

        return view('mahasiswa.berkas', compact('pengajuan', 'dokumenWajib'));
    }

    public function uploadBerkas(Request $request, PengajuanBeasiswa $pengajuan): RedirectResponse
    {
        $this->authorizeAccess($pengajuan);

        if (in_array($pengajuan->status_tahap, ['diterima', 'ditolak'], true)) {
            return back()->with('error', 'Pengajuan sudah berstatus final sehingga berkas tidak dapat diubah lagi.');
        }

        $request->validate([
            'nama_dokumen' => ['required', 'string'],
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:3072'], // Max 3MB
        ]);

        $file = $request->file('file');
        $rawContent = file_get_contents($file->getRealPath());
        $fileName = time() . '_' . Str::slug($request->nama_dokumen) . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('berkas_beasiswa/' . $pengajuan->id, $fileName, 'public');

        $payload = [
            'file_path' => $path,
            'file_type' => $file->getClientOriginalExtension(),
            'file_size' => round($file->getSize() / 1024),
            'wajib' => !str_contains(strtolower($request->nama_dokumen), 'opsional'),
            'status_verifikasi' => 'pending',
            'catatan_verifikasi' => null,
        ];

        if (Schema::hasColumn('berkas_syarats', 'file_data')) {
            $payload['file_data'] = base64_encode($rawContent);
        }

        // Update or create berkas
        BerkasSyarat::updateOrCreate(
            [
                'pengajuan_id' => $pengajuan->id,
                'nama_dokumen' => $request->nama_dokumen,
            ],
            $payload
        );

        return back()->with('success', 'Dokumen ' . $request->nama_dokumen . ' berhasil diunggah!');
    }

    public function lihatBerkas(BerkasSyarat $berkas): Response|StreamedResponse
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isReviewer()) {
            $profil = $user->profilMahasiswa;
            if (!$profil || $berkas->pengajuan->profil_id !== $profil->id) {
                abort(403, 'Akses tidak sah ke berkas ini.');
            }
        }

        $ext = strtolower((string) $berkas->file_type);
        $mime = match ($ext) {
            'pdf' => 'application/pdf',
            'png' => 'image/png',
            'jpg', 'jpeg' => 'image/jpeg',
            default => 'application/octet-stream',
        };

        if (!empty($berkas->file_data)) {
            return response(base64_decode($berkas->file_data), 200, [
                'Content-Type' => $mime,
                'Content-Disposition' => 'inline; filename="' . basename($berkas->file_path) . '"',
            ]);
        }

        if (Storage::disk('public')->exists($berkas->file_path)) {
            return Storage::disk('public')->response($berkas->file_path);
        }

        abort(404, 'File berkas tidak ditemukan di server.');
    }

    public function submitFinal(PengajuanBeasiswa $pengajuan): RedirectResponse
    {
        $this->authorizeAccess($pengajuan);

        if ($pengajuan->status_tahap !== 'draft') {
            return back()->with('error', 'Pengajuan ini sudah dikirim atau sedang dalam proses seleksi.');
        }

        $jumlahWajib = $pengajuan->berkas()->where('wajib', true)->count();
        if ($jumlahWajib < 4) {
            return back()->with('error', 'Lengkapi 4 berkas wajib (KHS, KK, Slip Gaji/SKTM, dan KTM/KTP) terlebih dahulu sebelum mengirim pengajuan.');
        }

        $pengajuan->update([
            'status_tahap' => 'submitted',
            'tgl_pengajuan' => now(),
        ]);

        return redirect()->route('mahasiswa.dashboard')->with('success', 'Pengajuanmu sudah dikirim! Tunggu tim memverifikasi berkasmu ya.');
    }

    public function cetakPengajuan(PengajuanBeasiswa $pengajuan): View
    {
        $this->authorizeAccess($pengajuan);
        $pengajuan->load(['profil.user', 'beasiswa.kriteria', 'berkas', 'penilaianSaw.kriteria']);

        return view('mahasiswa.cetak', compact('pengajuan'));
    }

    private function authorizeAccess(PengajuanBeasiswa $pengajuan): void
    {
        $profil = Auth::user()->profilMahasiswa;
        if ($pengajuan->profil_id !== $profil->id) {
            abort(403, 'Akses tidak sah ke berkas pengajuan ini.');
        }
    }
}
