<?php

namespace App\Http\Controllers;

use App\Models\Beasiswa;
use App\Models\KriteriaPenilaian;
use App\Models\PengajuanBeasiswa;
use App\Models\PenilaianSaw;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReviewerController extends Controller
{
    private function ensureKriteriaExists(Beasiswa $beasiswa): void
    {
        if ($beasiswa->kriteria->isNotEmpty()) {
            return;
        }

        $kategori = strtolower((string) $beasiswa->kategori);
        if (str_contains($kategori, 'ekonomi')) {
            $defaults = [
                ['kode' => 'C1', 'nama' => 'IPK', 'bobot' => 20.00, 'sifat' => 'benefit'],
                ['kode' => 'C2', 'nama' => 'Penghasilan Orang Tua', 'bobot' => 45.00, 'sifat' => 'cost'],
                ['kode' => 'C3', 'nama' => 'Jumlah Tanggungan', 'bobot' => 25.00, 'sifat' => 'benefit'],
                ['kode' => 'C4', 'nama' => 'Skor Prestasi', 'bobot' => 10.00, 'sifat' => 'benefit'],
            ];
        } elseif (str_contains($kategori, 'eksternal')) {
            $defaults = [
                ['kode' => 'C1', 'nama' => 'IPK', 'bobot' => 35.00, 'sifat' => 'benefit'],
                ['kode' => 'C2', 'nama' => 'Penghasilan Orang Tua', 'bobot' => 20.00, 'sifat' => 'cost'],
                ['kode' => 'C3', 'nama' => 'Jumlah Tanggungan', 'bobot' => 15.00, 'sifat' => 'benefit'],
                ['kode' => 'C4', 'nama' => 'Skor Prestasi', 'bobot' => 30.00, 'sifat' => 'benefit'],
            ];
        } else {
            $defaults = [
                ['kode' => 'C1', 'nama' => 'IPK', 'bobot' => 40.00, 'sifat' => 'benefit'],
                ['kode' => 'C2', 'nama' => 'Penghasilan Orang Tua', 'bobot' => 30.00, 'sifat' => 'cost'],
                ['kode' => 'C3', 'nama' => 'Jumlah Tanggungan', 'bobot' => 20.00, 'sifat' => 'benefit'],
                ['kode' => 'C4', 'nama' => 'Skor Prestasi', 'bobot' => 10.00, 'sifat' => 'benefit'],
            ];
        }

        foreach ($defaults as $item) {
            KriteriaPenilaian::create([
                'beasiswa_id' => $beasiswa->id,
                'kode_kriteria' => $item['kode'],
                'nama_kriteria' => $item['nama'],
                'bobot' => $item['bobot'],
                'sifat' => $item['sifat'],
            ]);
        }

        $beasiswa->load('kriteria');
    }

    public function dashboard(Request $request): View
    {
        $beasiswas = Beasiswa::with('kriteria')
            ->withCount('pengajuan')
            ->orderByRaw("CASE WHEN status = 'buka' THEN 0 ELSE 1 END")
            ->orderBy('id')
            ->get();

        $selectedId = $request->integer('beasiswa_id');
        $beasiswaDipilih = $selectedId
            ? ($beasiswas->firstWhere('id', $selectedId) ?? $beasiswas->first())
            : $beasiswas->first();

        $kelayakan = $request->input('kelayakan', 'semua');
        $statusTahap = $request->input('status_tahap', 'semua');
        $prodi = $request->input('prodi', 'semua');

        $ranking = collect();
        $pelamarList = collect();
        $prodiOptions = collect();
        $sawNeedsRecalculation = false;
        $sawStaleReason = null;
        $stats = [
            'total' => 0,
            'siap_saw' => 0,
            'belum_verifikasi' => 0,
            'tidak_memenuhi_ipk' => 0,
        ];

        if ($beasiswaDipilih) {
            $this->ensureKriteriaExists($beasiswaDipilih);

            $allPelamar = PengajuanBeasiswa::with(['profil.user', 'berkas', 'penilaianSaw.kriteria'])
                ->where('beasiswa_id', $beasiswaDipilih->id)
                ->latest()
                ->get();

            $ipkMin = (float) $beasiswaDipilih->ipk_minimal;

            $stats = [
                'total' => $allPelamar->count(),
                'siap_saw' => $allPelamar->filter(fn ($p) => $p->profil && (float) $p->profil->ipk >= $ipkMin && in_array($p->status_tahap, ['verifikasi_berkas', 'seleksi_saw', 'diterima'], true))->count(),
                'belum_verifikasi' => $allPelamar->filter(fn ($p) => $p->profil && (float) $p->profil->ipk >= $ipkMin && in_array($p->status_tahap, ['draft', 'submitted'], true))->count(),
                'tidak_memenuhi_ipk' => $allPelamar->filter(fn ($p) => $p->profil && (float) $p->profil->ipk < $ipkMin)->count(),
            ];

            $prodiOptions = $allPelamar->pluck('profil.prodi')->filter()->unique()->sort()->values();

            $applyFilters = function ($collection) use ($kelayakan, $statusTahap, $prodi, $ipkMin) {
                return $collection->filter(function ($p) use ($kelayakan, $statusTahap, $prodi, $ipkMin) {
                    if (!$p->profil) {
                        return false;
                    }
                    $isEligible = (float) $p->profil->ipk >= $ipkMin;
                    if ($kelayakan === 'memenuhi' && !$isEligible) {
                        return false;
                    }
                    if ($kelayakan === 'tidak_memenuhi' && $isEligible) {
                        return false;
                    }
                    if ($statusTahap !== 'semua' && $p->status_tahap !== $statusTahap) {
                        return false;
                    }
                    if ($prodi !== 'semua' && $p->profil->prodi !== $prodi) {
                        return false;
                    }
                    return true;
                })->values();
            };

            $pelamarList = $applyFilters($allPelamar);
            $ranking = $applyFilters(
                $allPelamar->whereNotNull('total_skor_saw')->sortByDesc('total_skor_saw')->values()
            );

            // Deteksi apakah skor SAW sudah basi (ada perubahan bobot, data pelamar, atau kandidat eligible baru)
            $rankedAll = $allPelamar->whereNotNull('total_skor_saw');
            if ($rankedAll->isNotEmpty()) {
                $lastSawAt = $rankedAll
                    ->flatMap(fn ($p) => $p->penilaianSaw)
                    ->max('updated_at');

                $hasUnrankedEligible = $allPelamar->contains(function ($p) use ($ipkMin) {
                    return $p->profil
                        && (float) $p->profil->ipk >= $ipkMin
                        && in_array($p->status_tahap, ['submitted', 'verifikasi_berkas', 'seleksi_saw', 'diterima'], true)
                        && $p->total_skor_saw === null;
                });

                if ($hasUnrankedEligible) {
                    $sawNeedsRecalculation = true;
                    $sawStaleReason = 'Ada pelamar baru yang memenuhi syarat IPK tetapi belum masuk perhitungan SAW.';
                } elseif ($lastSawAt) {
                    $latestKriteriaAt = $beasiswaDipilih->kriteria->max('updated_at');
                    $latestProfilAt = $allPelamar->map(fn ($p) => $p->profil?->updated_at)->filter()->max();

                    if ($latestKriteriaAt && $latestKriteriaAt->gt($lastSawAt)) {
                        $sawNeedsRecalculation = true;
                        $sawStaleReason = 'Bobot atau sifat kriteria SAW baru saja diperbarui setelah perhitungan terakhir.';
                    } elseif ($beasiswaDipilih->updated_at && $beasiswaDipilih->updated_at->gt($lastSawAt)) {
                        $sawNeedsRecalculation = true;
                        $sawStaleReason = 'Pengaturan program (seperti syarat IPK minimal atau kuota) berubah setelah perhitungan terakhir.';
                    } elseif ($latestProfilAt && $latestProfilAt->gt($lastSawAt)) {
                        $sawNeedsRecalculation = true;
                        $sawStaleReason = 'Data akademik, ekonomi, atau skor prestasi pelamar diperbarui setelah perhitungan terakhir.';
                    }
                }
            }
        }

        return view('reviewer.dashboard', compact(
            'beasiswas',
            'beasiswaDipilih',
            'ranking',
            'pelamarList',
            'prodiOptions',
            'stats',
            'kelayakan',
            'statusTahap',
            'prodi',
            'sawNeedsRecalculation',
            'sawStaleReason'
        ));
    }

    /**
     * Penetapan Skor Prestasi oleh Admin / Reviewer (Anti-Pemalsuan)
     */
    public function updateSkorPrestasi(Request $request, PengajuanBeasiswa $pengajuan): RedirectResponse
    {
        $validated = $request->validate([
            'skor_prestasi' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $pengajuan->profil->update([
            'skor_prestasi' => $validated['skor_prestasi'],
        ]);

        return back()->with(
            'success',
            'Skor prestasi ' . $pengajuan->profil->nama_lengkap . ' berhasil ditetapkan menjadi ' . (int) $validated['skor_prestasi'] . '. Klik "Hitung Ulang Skor SAW" untuk memperbarui peringkat.'
        );
    }

    /**
     * Algoritma Perangkingan Simple Additive Weighting (SAW)
     */
    public function hitungSaw(Beasiswa $beasiswa): RedirectResponse
    {
        $beasiswa->load('kriteria');
        $this->ensureKriteriaExists($beasiswa);
        $kriterias = $beasiswa->kriteria;

        // Ambil kandidat aktif dan pisahkan berdasarkan syarat IPK minimal beasiswa
        $kandidats = PengajuanBeasiswa::with('profil')
            ->where('beasiswa_id', $beasiswa->id)
            ->whereIn('status_tahap', ['submitted', 'verifikasi_berkas', 'seleksi_saw', 'diterima'])
            ->get();

        $ipkMin = (float) $beasiswa->ipk_minimal;
        $pelamars = $kandidats->filter(fn ($p) => $p->profil && (float) $p->profil->ipk >= $ipkMin)->values();
        $tidakEligible = $kandidats->reject(fn ($p) => $p->profil && (float) $p->profil->ipk >= $ipkMin)->values();

        // Bersihkan skor SAW lama milik kandidat yang tidak memenuhi IPK minimal (kecuali yang sudah terlanjur berstatus diterima)
        foreach ($tidakEligible as $gagal) {
            if ($gagal->status_tahap !== 'diterima') {
                PenilaianSaw::where('pengajuan_id', $gagal->id)->delete();
                $gagal->update([
                    'total_skor_saw' => null,
                    'peringkat' => null,
                ]);
            }
        }

        if ($pelamars->isEmpty()) {
            return redirect()
                ->route('reviewer.dashboard', ['beasiswa_id' => $beasiswa->id])
                ->with('error', 'Belum ada pelamar yang memenuhi syarat IPK minimal (' . number_format($ipkMin, 2) . ') untuk dihitung SAW.');
        }

        // 1. Siapkan Nilai Asli (Matriks Keputusan X)
        $matrixX = [];
        foreach ($pelamars as $pelamar) {
            $profil = $pelamar->profil;
            $matrixX[$pelamar->id] = [
                'C1' => (float) ($profil->ipk ?? 0),
                'C2' => (float) ($profil->penghasilan_ortu ?? 0),
                'C3' => (float) ($profil->jumlah_tanggungan ?? 0),
                'C4' => (float) ($profil->skor_prestasi ?? 0),
            ];
        }

        // 2. Cari Nilai Max dan Min Positif per Kriteria (agar nilai 0 pada cost tidak mendistorsi rasio kandidat lain)
        $maxValues = [];
        $minValues = [];
        foreach ($kriterias as $k) {
            $kode = $k->kode_kriteria;
            $columnValues = array_column($matrixX, $kode);
            $positiveValues = array_filter($columnValues, fn ($val) => $val > 0);
            $maxValues[$kode] = !empty($columnValues) ? max($columnValues) : 1;
            $minValues[$kode] = !empty($positiveValues) ? min($positiveValues) : 1;
        }

        // 3. Normalisasi Matriks R dan Hitung Preferensi V
        foreach ($pelamars as $pelamar) {
            $totalSkor = 0;

            foreach ($kriterias as $k) {
                $kode = $k->kode_kriteria;
                $x_ij = $matrixX[$pelamar->id][$kode];
                $bobotPersen = $k->bobot / 100; // e.g. 40% -> 0.40

                // Normalisasi SAW: Benefit = x_ij / max, Cost = min_positif / x_ij (nilai <= 0 dianggap optimal = 1)
                if ($k->sifat === 'cost') {
                    $r_ij = $x_ij > 0 ? ($minValues[$kode] / $x_ij) : 1.0;
                } else {
                    $r_ij = $maxValues[$kode] > 0 ? ($x_ij / $maxValues[$kode]) : 0.0;
                }

                $nilaiTerbobot = $bobotPersen * $r_ij;
                $totalSkor += $nilaiTerbobot;

                // Simpan detail per kriteria (sentuh updated_at agar penanda stale SAW akurat)
                $penilaian = PenilaianSaw::updateOrCreate(
                    [
                        'pengajuan_id' => $pelamar->id,
                        'kriteria_id' => $k->id,
                    ],
                    [
                        'nilai_asli' => $x_ij,
                        'nilai_normalisasi' => $r_ij,
                        'nilai_terbobot' => $nilaiTerbobot,
                    ]
                );
                $penilaian->touch();
            }

            // Hanya naikkan status dari verifikasi_berkas -> seleksi_saw; pelamar submitted tetap menunggu verifikasi Admin
            $nextStatus = $pelamar->status_tahap === 'verifikasi_berkas'
                ? 'seleksi_saw'
                : $pelamar->status_tahap;

            $pelamar->update([
                'total_skor_saw' => $totalSkor,
                'status_tahap' => $nextStatus,
            ]);
        }

        // 4. Urutkan dan Berikan Peringkat
        $sortedPelamars = PengajuanBeasiswa::where('beasiswa_id', $beasiswa->id)
            ->whereNotNull('total_skor_saw')
            ->orderBy('total_skor_saw', 'desc')
            ->get();

        $rank = 1;
        foreach ($sortedPelamars as $item) {
            $item->update(['peringkat' => $rank++]);
        }

        $msg = 'Perhitungan algoritma SAW berhasil! ' . $pelamars->count() . ' kandidat eligible telah dirangking secara objektif.';
        if ($tidakEligible->isNotEmpty()) {
            $msg .= ' (' . $tidakEligible->count() . ' pelamar dengan IPK di bawah ' . number_format($ipkMin, 2) . ' dilewati).';
        }

        return redirect()
            ->route('reviewer.dashboard', ['beasiswa_id' => $beasiswa->id])
            ->with('success', $msg);
    }

    /**
     * Ekspor Rekap Ranking SAW ke CSV (UTF-8 BOM untuk Excel)
     */
    public function exportCsv(Beasiswa $beasiswa): StreamedResponse
    {
        $ranking = PengajuanBeasiswa::with('profil')
            ->where('beasiswa_id', $beasiswa->id)
            ->whereNotNull('total_skor_saw')
            ->orderByDesc('total_skor_saw')
            ->orderBy('id')
            ->get();

        $statusLabels = [
            'draft' => 'Draft',
            'submitted' => 'Submitted',
            'verifikasi_berkas' => 'Verifikasi Berkas',
            'seleksi_saw' => 'Seleksi SAW',
            'diterima' => 'Diterima',
            'ditolak' => 'Ditolak',
        ];

        $slug = Str::slug($beasiswa->nama_program);
        $filename = 'rekap-saw-' . ($slug !== '' ? $slug : 'beasiswa-' . $beasiswa->id) . '-' . now()->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($ranking, $beasiswa, $statusLabels) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM agar rapi saat dibuka di Microsoft Excel Indonesia
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Peringkat',
                'Nomor Pendaftaran',
                'NIM',
                'Nama Lengkap',
                'Fakultas',
                'Prodi',
                'IPK',
                'Penghasilan Ortu',
                'Jumlah Tanggungan',
                'Skor Prestasi',
                'Skor SAW (Vi)',
                'Status Tahap',
                'Rekomendasi',
            ]);

            foreach ($ranking as $idx => $item) {
                $rank = $idx + 1;
                $profil = $item->profil;

                if ($item->status_tahap === 'diterima') {
                    $rekomendasi = 'Diterima';
                } elseif ($item->status_tahap === 'ditolak') {
                    $rekomendasi = 'Ditolak';
                } else {
                    $rekomendasi = ($rank <= (int) $beasiswa->kuota) ? 'Masuk Kuota' : 'Cadangan';
                }

                fputcsv($handle, [
                    $rank,
                    $this->sanitizeCsvCell((string) $item->nomor_pendaftaran),
                    $this->sanitizeCsvCell((string) ($profil->nim ?? '-')),
                    $this->sanitizeCsvCell((string) ($profil->nama_lengkap ?? '-')),
                    $this->sanitizeCsvCell((string) ($profil->fakultas ?? '-')),
                    $this->sanitizeCsvCell((string) ($profil->prodi ?? '-')),
                    $profil ? number_format((float) $profil->ipk, 2, '.', '') : '0.00',
                    $profil ? (int) round((float) $profil->penghasilan_ortu) : 0,
                    $profil ? (int) $profil->jumlah_tanggungan : 0,
                    $profil ? (int) round((float) $profil->skor_prestasi) : 0,
                    number_format((float) $item->total_skor_saw, 4, '.', ''),
                    $statusLabels[$item->status_tahap] ?? $item->status_tahap,
                    $rekomendasi,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function sanitizeCsvCell(string $value): string
    {
        if ($value !== '' && $value !== '-' && in_array($value[0], ['=', '+', '-', '@'], true)) {
            return "'" . $value;
        }

        return $value;
    }
}
