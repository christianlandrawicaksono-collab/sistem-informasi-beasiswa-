<?php

namespace App\Http\Controllers;

use App\Models\Beasiswa;
use App\Models\BerkasSyarat;
use App\Models\KriteriaPenilaian;
use App\Models\PengajuanBeasiswa;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(Request $request): View
    {
        $totalPelamar = PengajuanBeasiswa::count();
        $perluVerifikasi = BerkasSyarat::where('status_verifikasi', 'pending')->count();
        $terverifikasi = PengajuanBeasiswa::whereIn('status_tahap', ['verifikasi_berkas', 'seleksi_saw', 'diterima'])->count();
        $totalKuota = Beasiswa::where('status', 'buka')->sum('kuota');

        $search = trim((string) $request->input('search', ''));
        $beasiswaId = $request->input('beasiswa_id', '');
        $statusTahap = $request->input('status_tahap', 'semua');
        $kelayakan = $request->input('kelayakan', 'semua');

        $query = PengajuanBeasiswa::with(['profil.user', 'beasiswa', 'berkas']);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nomor_pendaftaran', 'like', "%{$search}%")
                    ->orWhereHas('profil', function ($pq) use ($search) {
                        $pq->where('nama_lengkap', 'like', "%{$search}%")
                            ->orWhere('nim', 'like', "%{$search}%")
                            ->orWhere('prodi', 'like', "%{$search}%");
                    });
            });
        }

        if ($beasiswaId !== '' && $beasiswaId !== 'semua') {
            $query->where('beasiswa_id', (int) $beasiswaId);
        }

        if ($statusTahap !== 'semua') {
            $query->where('status_tahap', $statusTahap);
        }

        if ($kelayakan === 'memenuhi') {
            $query->whereHas('profil', function ($pq) {
                $pq->whereRaw('profil_mahasiswas.ipk >= (SELECT ipk_minimal FROM beasiswas WHERE beasiswas.id = pengajuan_beasiswas.beasiswa_id)');
            });
        } elseif ($kelayakan === 'tidak_memenuhi') {
            $query->whereHas('profil', function ($pq) {
                $pq->whereRaw('profil_mahasiswas.ipk < (SELECT ipk_minimal FROM beasiswas WHERE beasiswas.id = pengajuan_beasiswas.beasiswa_id)');
            });
        }

        $pelamars = $query->latest()->paginate(10)->withQueryString();
        $beasiswas = Beasiswa::withCount([
            'pengajuan',
            'pengajuan as diterima_count' => fn ($q) => $q->where('status_tahap', 'diterima'),
        ])->get();
        $selectedBeasiswa = ($beasiswaId !== '' && $beasiswaId !== 'semua')
            ? $beasiswas->firstWhere('id', (int) $beasiswaId)
            : null;
        $tidakMemenuhiCount = PengajuanBeasiswa::whereHas('profil', function ($pq) {
            $pq->whereRaw('profil_mahasiswas.ipk < (SELECT ipk_minimal FROM beasiswas WHERE beasiswas.id = pengajuan_beasiswas.beasiswa_id)');
        })->count();

        return view('admin.dashboard', compact(
            'totalPelamar',
            'perluVerifikasi',
            'terverifikasi',
            'totalKuota',
            'pelamars',
            'beasiswas',
            'selectedBeasiswa',
            'search',
            'beasiswaId',
            'statusTahap',
            'kelayakan',
            'tidakMemenuhiCount'
        ));
    }

    public function beasiswaIndex(): View
    {
        $beasiswas = Beasiswa::with('kriteria')
            ->withCount([
                'pengajuan',
                'pengajuan as diterima_count' => fn ($q) => $q->where('status_tahap', 'diterima'),
            ])
            ->latest()
            ->paginate(10);

        return view('admin.beasiswa.index', compact('beasiswas'));
    }

    public function beasiswaCreate(): View
    {
        return view('admin.beasiswa.create');
    }

    public function beasiswaStore(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_program' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string'],
            'penyelenggara' => ['required', 'string'],
            'kuota' => ['required', 'integer', 'min:1'],
            'tgl_buka' => ['required', 'date'],
            'tgl_tutup' => ['required', 'date', 'after_or_equal:tgl_buka'],
            'ipk_minimal' => ['required', 'numeric', 'min:0', 'max:4'],
            'deskripsi' => ['nullable', 'string'],
            'persyaratan' => ['nullable', 'string'],
        ]);

        $beasiswa = Beasiswa::create($validated);
        $this->seedDefaultKriteriaIfEmpty($beasiswa);

        return redirect()->route('admin.beasiswa.index')->with('success', 'Program beasiswa berhasil ditambahkan!');
    }

    public function beasiswaEdit(Beasiswa $beasiswa): View
    {
        $beasiswa->load('kriteria');
        $this->seedDefaultKriteriaIfEmpty($beasiswa);

        return view('admin.beasiswa.edit', compact('beasiswa'));
    }

    public function beasiswaUpdate(Request $request, Beasiswa $beasiswa): RedirectResponse
    {
        $validated = $request->validate([
            'nama_program' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:100'],
            'penyelenggara' => ['required', 'string', 'max:255'],
            'kuota' => ['required', 'integer', 'min:1'],
            'tgl_buka' => ['required', 'date'],
            'tgl_tutup' => ['required', 'date', 'after_or_equal:tgl_buka'],
            'ipk_minimal' => ['required', 'numeric', 'min:0', 'max:4'],
            'status' => ['required', 'in:buka,tutup'],
            'deskripsi' => ['nullable', 'string'],
            'persyaratan' => ['nullable', 'string'],
            'kriteria' => ['required', 'array', 'min:1'],
            'kriteria.*.bobot' => ['required', 'numeric', 'min:0', 'max:100'],
            'kriteria.*.sifat' => ['required', 'in:benefit,cost'],
        ]);

        $totalBobot = collect($validated['kriteria'])->sum(fn ($item) => (float) $item['bobot']);
        if (abs($totalBobot - 100) > 0.01) {
            return back()
                ->withInput()
                ->withErrors(['kriteria' => 'Total bobot kriteria SAW harus tepat 100% (saat ini: ' . rtrim(rtrim(number_format($totalBobot, 2), '0'), '.') . '%).']);
        }

        $beasiswa->update([
            'nama_program' => $validated['nama_program'],
            'kategori' => $validated['kategori'],
            'penyelenggara' => $validated['penyelenggara'],
            'kuota' => $validated['kuota'],
            'tgl_buka' => $validated['tgl_buka'],
            'tgl_tutup' => $validated['tgl_tutup'],
            'ipk_minimal' => $validated['ipk_minimal'],
            'status' => $validated['status'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'persyaratan' => $validated['persyaratan'] ?? null,
        ]);

        foreach ($validated['kriteria'] as $kriteriaId => $data) {
            KriteriaPenilaian::where('id', (int) $kriteriaId)
                ->where('beasiswa_id', $beasiswa->id)
                ->update([
                    'bobot' => (float) $data['bobot'],
                    'sifat' => $data['sifat'],
                ]);
        }

        return redirect()->route('admin.beasiswa.index')->with('success', 'Program "' . $beasiswa->nama_program . '" dan bobot kriteria SAW berhasil diperbarui!');
    }

    public function beasiswaDestroy(Beasiswa $beasiswa): RedirectResponse
    {
        if ($beasiswa->pengajuan()->exists()) {
            return redirect()->route('admin.beasiswa.index')->with(
                'error',
                'Program "' . $beasiswa->nama_program . '" tidak dapat dihapus karena sudah memiliki pelamar terdaftar. Silakan ubah status program menjadi tutup saja agar arsip pelamar tetap aman.'
            );
        }

        $namaProgram = $beasiswa->nama_program;
        $beasiswa->kriteria()->delete();
        $beasiswa->delete();

        return redirect()->route('admin.beasiswa.index')->with(
            'success',
            'Program "' . $namaProgram . '" beserta kriteria penilaiannya berhasil dihapus.'
        );
    }

    public function approveKuota(Beasiswa $beasiswa): RedirectResponse
    {
        $sudahDiterima = $beasiswa->pengajuan()
            ->where('status_tahap', 'diterima')
            ->count();

        $sisaKuota = max(0, (int) $beasiswa->kuota - $sudahDiterima);

        if ($sisaKuota <= 0) {
            return back()->with(
                'error',
                'Kuota program "' . $beasiswa->nama_program . '" sudah penuh (' . $sudahDiterima . '/' . $beasiswa->kuota . ' penerima sudah berstatus diterima).'
            );
        }

        $ipkMinimal = (float) $beasiswa->ipk_minimal;

        $kandidat = $beasiswa->pengajuan()
            ->with('profil')
            ->whereNotNull('total_skor_saw')
            ->whereIn('status_tahap', ['seleksi_saw', 'verifikasi_berkas'])
            ->whereHas('profil', function ($query) use ($ipkMinimal) {
                $query->where('ipk', '>=', $ipkMinimal);
            })
            ->orderByDesc('total_skor_saw')
            ->orderBy('id')
            ->take($sisaKuota)
            ->get()
            ->filter(fn (PengajuanBeasiswa $pengajuan) => (float) ($pengajuan->profil->ipk ?? 0) >= $ipkMinimal);

        if ($kandidat->isEmpty()) {
            return back()->with(
                'error',
                'Belum ada kandidat yang memenuhi syarat IPK minimal (' . number_format($ipkMinimal, 2) . '), sudah memiliki skor SAW, dan berstatus Verifikasi Berkas atau Seleksi SAW untuk program "' . $beasiswa->nama_program . '".'
            );
        }

        $catatanDefault = 'Ditetapkan diterima secara kolektif berdasarkan peringkat teratas SAW sesuai kuota program.';

        foreach ($kandidat as $pengajuan) {
            $pengajuan->update([
                'status_tahap' => 'diterima',
                'catatan_admin' => filled($pengajuan->catatan_admin) ? $pengajuan->catatan_admin : $catatanDefault,
            ]);
        }

        return back()->with(
            'success',
            $kandidat->count() . ' pelamar teratas pada program "' . $beasiswa->nama_program . '" berhasil ditetapkan diterima sesuai kuota.'
        );
    }

    public function tolakSisaKandidat(Beasiswa $beasiswa): RedirectResponse
    {
        $sisaKandidat = $beasiswa->pengajuan()
            ->whereIn('status_tahap', ['seleksi_saw', 'verifikasi_berkas'])
            ->get();

        if ($sisaKandidat->isEmpty()) {
            return back()->with(
                'error',
                'Tidak ada sisa kandidat pada tahap Verifikasi Berkas atau Seleksi SAW untuk ditolak pada program "' . $beasiswa->nama_program . '".'
            );
        }

        $catatanDefault = 'Mohon maaf, kuota penerima untuk program ini sudah terpenuhi berdasarkan hasil pemeringkatan seleksi.';

        foreach ($sisaKandidat as $pengajuan) {
            $pengajuan->update([
                'status_tahap' => 'ditolak',
                'catatan_admin' => filled($pengajuan->catatan_admin) ? $pengajuan->catatan_admin : $catatanDefault,
            ]);
        }

        return back()->with(
            'success',
            $sisaKandidat->count() . ' sisa kandidat pada program "' . $beasiswa->nama_program . '" berhasil ditetapkan tidak lolos karena kuota telah terpenuhi.'
        );
    }

    public function updateDataSaw(Request $request, PengajuanBeasiswa $pengajuan): RedirectResponse
    {
        $validated = $request->validate([
            'ipk' => ['required', 'numeric', 'min:0', 'max:4'],
            'penghasilan_ortu' => ['required', 'numeric', 'min:0'],
            'jumlah_tanggungan' => ['required', 'integer', 'min:0', 'max:20'],
        ]);

        $pengajuan->profil->update($validated);

        return back()->with('success', 'Data akademik & ekonomi pelamar berhasil diverifikasi/dikoreksi sesuai berkas!');
    }

    private function seedDefaultKriteriaIfEmpty(Beasiswa $beasiswa): void
    {
        if ($beasiswa->kriteria()->exists()) {
            $beasiswa->load('kriteria');
            return;
        }

        $kategori = strtolower((string) $beasiswa->kategori);
        if (str_contains($kategori, 'ekonomi')) {
            $defaultKriteria = [
                ['kode' => 'C1', 'nama' => 'IPK', 'bobot' => 20.00, 'sifat' => 'benefit'],
                ['kode' => 'C2', 'nama' => 'Penghasilan Orang Tua', 'bobot' => 45.00, 'sifat' => 'cost'],
                ['kode' => 'C3', 'nama' => 'Jumlah Tanggungan', 'bobot' => 25.00, 'sifat' => 'benefit'],
                ['kode' => 'C4', 'nama' => 'Skor Prestasi', 'bobot' => 10.00, 'sifat' => 'benefit'],
            ];
        } elseif (str_contains($kategori, 'eksternal')) {
            $defaultKriteria = [
                ['kode' => 'C1', 'nama' => 'IPK', 'bobot' => 35.00, 'sifat' => 'benefit'],
                ['kode' => 'C2', 'nama' => 'Penghasilan Orang Tua', 'bobot' => 20.00, 'sifat' => 'cost'],
                ['kode' => 'C3', 'nama' => 'Jumlah Tanggungan', 'bobot' => 15.00, 'sifat' => 'benefit'],
                ['kode' => 'C4', 'nama' => 'Skor Prestasi', 'bobot' => 30.00, 'sifat' => 'benefit'],
            ];
        } else {
            $defaultKriteria = [
                ['kode' => 'C1', 'nama' => 'IPK', 'bobot' => 40.00, 'sifat' => 'benefit'],
                ['kode' => 'C2', 'nama' => 'Penghasilan Orang Tua', 'bobot' => 30.00, 'sifat' => 'cost'],
                ['kode' => 'C3', 'nama' => 'Jumlah Tanggungan', 'bobot' => 20.00, 'sifat' => 'benefit'],
                ['kode' => 'C4', 'nama' => 'Skor Prestasi', 'bobot' => 10.00, 'sifat' => 'benefit'],
            ];
        }

        foreach ($defaultKriteria as $k) {
            KriteriaPenilaian::create([
                'beasiswa_id' => $beasiswa->id,
                'kode_kriteria' => $k['kode'],
                'nama_kriteria' => $k['nama'],
                'bobot' => $k['bobot'],
                'sifat' => $k['sifat'],
            ]);
        }

        $beasiswa->load('kriteria');
    }

    public function verifikasiBerkas(PengajuanBeasiswa $pengajuan): View
    {
        $pengajuan->load(['profil.user', 'beasiswa.kriteria', 'berkas']);
        return view('admin.verifikasi', compact('pengajuan'));
    }

    public function updateStatusBerkas(Request $request, BerkasSyarat $berkas): RedirectResponse
    {
        $request->validate([
            'status_verifikasi' => ['required', 'in:valid,perlu_revisi,ditolak'],
            'catatan_verifikasi' => ['nullable', 'string'],
        ]);

        $berkas->update([
            'status_verifikasi' => $request->status_verifikasi,
            'catatan_verifikasi' => $request->catatan_verifikasi,
        ]);

        // Naikkan status ke 'verifikasi_berkas' hanya jika masih draft/submitted dan seluruh 4 berkas wajib sudah valid
        $pengajuan = $berkas->pengajuan;
        $semuaWajib = $pengajuan->berkas()->where('wajib', true)->get();
        $semuaValid = $semuaWajib->count() >= 4 && $semuaWajib->every(fn ($b) => $b->status_verifikasi === 'valid');

        if ($semuaValid && in_array($pengajuan->status_tahap, ['draft', 'submitted'], true)) {
            $pengajuan->update(['status_tahap' => 'verifikasi_berkas']);
        }

        return back()->with('success', 'Status berkas ' . $berkas->nama_dokumen . ' berhasil diperbarui!');
    }

    public function validasiSemuaBerkas(PengajuanBeasiswa $pengajuan): RedirectResponse
    {
        if ($pengajuan->berkas()->doesntExist()) {
            return back()->with('error', 'Pelamar belum mengunggah berkas apa pun untuk divalidasi.');
        }

        $pengajuan->berkas()->update([
            'status_verifikasi' => 'valid',
            'catatan_verifikasi' => null,
        ]);

        $jumlahWajib = $pengajuan->berkas()->where('wajib', true)->count();
        if ($jumlahWajib >= 4 && in_array($pengajuan->status_tahap, ['draft', 'submitted'], true)) {
            $pengajuan->update(['status_tahap' => 'verifikasi_berkas']);
        }

        return back()->with('success', 'Seluruh berkas yang diunggah pelamar berhasil ditandai valid.');
    }

    public function tetapkanStatus(Request $request, PengajuanBeasiswa $pengajuan): RedirectResponse
    {
        $request->validate([
            'status_tahap' => ['required', 'in:diterima,ditolak,seleksi_saw'],
            'catatan_admin' => ['nullable', 'string'],
        ]);

        $pengajuan->load(['profil', 'beasiswa']);
        $ipk = (float) ($pengajuan->profil->ipk ?? 0);
        $ipkMin = (float) ($pengajuan->beasiswa->ipk_minimal ?? 0);

        if ($request->status_tahap === 'diterima' && $ipk < $ipkMin) {
            return back()->with(
                'error',
                'Tidak dapat menetapkan DITERIMA: IPK mahasiswa (' . number_format($ipk, 2) . ') di bawah syarat minimal program (' . number_format($ipkMin, 2) . ').'
            );
        }

        if ($request->status_tahap === 'diterima' && $pengajuan->status_tahap !== 'diterima') {
            $sudahDiterima = $pengajuan->beasiswa->pengajuan()
                ->where('status_tahap', 'diterima')
                ->count();

            if ($sudahDiterima >= (int) $pengajuan->beasiswa->kuota) {
                return back()->with(
                    'error',
                    'Tidak dapat menetapkan DITERIMA: kuota program "' . $pengajuan->beasiswa->nama_program . '" sudah penuh (' . $sudahDiterima . '/' . $pengajuan->beasiswa->kuota . ').'
                );
            }
        }

        $pengajuan->update([
            'status_tahap' => $request->status_tahap,
            'catatan_admin' => $request->catatan_admin,
        ]);

        return back()->with('success', 'Status kelulusan pelamar berhasil diperbarui menjadi: ' . strtoupper($request->status_tahap));
    }
}
