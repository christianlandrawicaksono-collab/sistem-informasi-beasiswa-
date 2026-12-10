@extends('layouts.app')

@section('title', 'Portal Mahasiswa')

@section('content')
<!-- Header Profil Mahasiswa (Obsidian Editorial Bar) -->
<div data-motion="hero-item" class="rounded-[18px] bg-[#3C1950] text-[#FCFBF7] border-[1.5px] border-[#3C1950] p-5 sm:p-6 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-[5px_5px_0_#FFEB55]">
    <div class="flex items-center gap-4 min-w-0">
        <div class="size-12 rounded-xl bg-[#FFEB55] text-[#3C1950] flex items-center justify-center font-display font-extrabold text-xl shrink-0">
            {{ substr($user->name, 0, 1) }}
        </div>
        <div class="min-w-0">
            <h1 class="font-display text-lg sm:text-xl font-bold text-[#FCFBF7] truncate">{{ $profil->nama_lengkap }}</h1>
            <p class="text-xs text-[#FCFBF7]/80 mt-0.5">
                NIM <span class="font-mono font-bold text-[#FFEB55]">{{ $profil->nim }}</span> · {{ $profil->prodi }} ({{ $profil->fakultas }}) · Semester {{ $profil->semester }}
            </p>
        </div>
    </div>

    <a href="{{ route('mahasiswa.profil') }}" class="ws-btn-primary inline-flex items-center justify-center gap-2 px-4 py-2 text-xs font-extrabold shrink-0 whitespace-nowrap">
        <svg class="size-3.5" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg>
        <span>Edit Profil &amp; IPK</span>
    </a>
</div>

<!-- 3 Kartu Ringkasan -->
<div data-motion="stagger-grid" class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div data-motion-card class="ws-card p-5 flex flex-col justify-between">
        <div>
            <span class="text-xs font-semibold text-[#5B5366] block mb-1.5">Status Pengajuan</span>
            @if($pengajuanAktif)
                @php
                    $statusLabels = [
                        'draft' => ['label' => 'Draft (Belum Dikirim)', 'color' => 'text-[#16121C]', 'step' => 'Tahap 1 dari 5'],
                        'submitted' => ['label' => 'Sudah Dikirim', 'color' => 'text-[#3C1950]', 'step' => 'Tahap 2 dari 5'],
                        'verifikasi_berkas' => ['label' => 'Berkas Valid', 'color' => 'text-[#51256B]', 'step' => 'Tahap 3 dari 5'],
                        'seleksi_saw' => ['label' => 'Seleksi SAW', 'color' => 'text-[#3C1950]', 'step' => 'Tahap 4 dari 5'],
                        'diterima' => ['label' => 'Lolos Beasiswa', 'color' => 'text-[#1B7A5E]', 'step' => 'Selesai'],
                        'ditolak' => ['label' => 'Belum Lolos', 'color' => 'text-[#D9381E]', 'step' => 'Selesai'],
                    ];
                    $st = $statusLabels[$pengajuanAktif->status_tahap] ?? ['label' => 'Diproses', 'color' => 'text-[#16121C]', 'step' => '-'];
                @endphp
                <h2 class="text-lg font-extrabold {{ $st['color'] }}">{{ $st['label'] }}</h2>
                <p class="text-[11px] font-mono text-[#5B5366] mt-0.5">{{ $st['step'] }}</p>
                <p class="text-xs font-bold text-[#16121C] mt-2 truncate">{{ $pengajuanAktif->beasiswa->nama_program }}</p>
            @else
                <h2 class="text-base font-bold text-[#5B5366]">Belum Ada Pengajuan</h2>
                <p class="text-xs text-[#5B5366] mt-1">Pilih beasiswa di katalog buat mulai daftar.</p>
            @endif
        </div>
        @if($pengajuanAktif)
            <div class="mt-4 pt-3 border-t border-[#3C1950]/10 flex justify-between items-center text-xs gap-2">
                <div>
                    <span class="text-[#5B5366] block text-[11px]">No. Daftar</span>
                    <span class="font-mono font-bold text-[#3C1950]">{{ $pengajuanAktif->nomor_pendaftaran }}</span>
                </div>
                <a href="{{ route('mahasiswa.cetak', $pengajuanAktif->id) }}" class="px-3 py-1.5 ws-btn bg-[#F2EBF7] border border-[#3C1950]/15 hover:bg-[#FFEB55] text-[#3C1950] text-[11px] font-extrabold shrink-0 whitespace-nowrap">
                    Cetak Kartu
                </a>
            </div>
        @endif
    </div>

    <div data-motion-card class="ws-card p-5 flex flex-col justify-between">
        <div>
            <span class="text-xs font-semibold text-[#5B5366] block mb-1.5">Berkas yang Udah Di-<em>upload</em></span>
            @if($pengajuanAktif)
                @php
                    $totalBerkas = $pengajuanAktif->berkas->count();
                    $targetBerkas = 4;
                    $percent = min(100, round(($totalBerkas / $targetBerkas) * 100));
                @endphp
                <h2 class="text-2xl font-extrabold text-[#3C1950] tabular-nums">{{ $totalBerkas }} <span class="text-xs font-medium text-[#5B5366]">/ {{ $targetBerkas }} wajib</span></h2>
                <div class="w-full bg-[#F2EBF7] rounded-full h-2.5 mt-2.5 overflow-hidden border border-[#3C1950]/10">
                    <div data-motion="progress-fill" data-width="{{ $percent }}%" class="bg-linear-to-r from-[#3C1950] to-[#FFEB55] h-2.5 rounded-full" style="width: {{ $percent }}%"></div>
                </div>
                <p class="text-xs text-[#5B5366] mt-2">
                    {{ $totalBerkas >= $targetBerkas ? 'Semua berkas wajib udah lengkap.' : 'Masih kurang ' . ($targetBerkas - $totalBerkas) . ' berkas wajib.' }}
                </p>
            @else
                <h2 class="text-2xl font-extrabold text-[#5B5366]">—</h2>
                <p class="text-xs text-[#5B5366] mt-1">Ajukan beasiswa dulu buat <em>upload</em> berkas.</p>
            @endif
        </div>
        @if($pengajuanAktif)
            <div class="mt-4 pt-3 border-t border-[#3C1950]/10">
                <a href="{{ route('mahasiswa.berkas', $pengajuanAktif->id) }}" class="text-xs font-extrabold text-[#3C1950] hover:underline inline-flex items-center gap-1">
                    <span>Kelola &amp; <em>Upload</em> Berkas</span>
                    <svg class="size-3" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
            </div>
        @endif
    </div>

    <div data-motion-card class="swiss-card-sunburst p-5 flex flex-col justify-between">
        <div>
            <span class="text-xs font-bold text-[#3C1950]/80 block mb-1.5">Cocok Buat IPK Kamu</span>
            <h2 class="font-display text-2xl font-bold text-[#3C1950] tabular-nums">{{ $rekomendasi->count() }} Beasiswa</h2>
            <p class="text-xs text-[#3C1950]/85 mt-1">Masuk syarat IPK kamu sekarang (<span class="font-mono font-extrabold">{{ number_format($profil->ipk, 2) }}</span>)</p>
        </div>
        <div class="mt-4 pt-3 border-t border-[#3C1950]/20">
            <a href="{{ route('landing') }}#daftar-beasiswa" class="text-xs font-extrabold text-[#3C1950] hover:underline inline-flex items-center gap-1">
                <span>Lihat Pilihan Beasiswa</span>
                <svg class="size-3" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
            </a>
        </div>
    </div>
</div>

<!-- Progress Pengajuan -->
@if($pengajuanAktif)
<div data-motion="reveal" class="ws-panel p-5 sm:p-6 mb-6">
    <div class="flex items-center justify-between mb-4">
        <h2 class="font-display text-sm font-bold text-[#3C1950]"><em>Progress</em> Pendaftaran</h2>
        <span class="text-xs font-mono font-bold text-[#5B5366]">{{ $pengajuanAktif->nomor_pendaftaran }}</span>
    </div>

    @php
        $steps = [
            'draft' => ['num' => '01', 'title' => 'Draft', 'desc' => 'Isi & upload berkas'],
            'submitted' => ['num' => '02', 'title' => 'Terkirim', 'desc' => 'Masuk antrean Admin'],
            'verifikasi_berkas' => ['num' => '03', 'title' => 'Verifikasi', 'desc' => 'Cek keaslian berkas'],
            'seleksi_saw' => ['num' => '04', 'title' => 'Seleksi SAW', 'desc' => 'Hitung skor & ranking'],
            'pengumuman' => ['num' => '05', 'title' => 'Hasil Akhir', 'desc' => 'Pengumuman resmi'],
        ];
        $order = ['draft', 'submitted', 'verifikasi_berkas', 'seleksi_saw', 'pengumuman'];
        $currentIdx = array_search($pengajuanAktif->status_tahap, $order);
        if ($pengajuanAktif->status_tahap === 'diterima' || $pengajuanAktif->status_tahap === 'ditolak') {
            $currentIdx = 4;
        }
    @endphp

    <div class="grid grid-cols-2 sm:grid-cols-5 gap-2.5">
        @foreach($order as $idx => $sKey)
            @php
                $isCompleted = $idx < $currentIdx;
                $isCurrent = $idx === $currentIdx;
            @endphp
            <div class="p-3.5 rounded-xl border-[1.5px] {{ $isCurrent ? 'bg-[#3C1950] border-[#3C1950] text-[#FCFBF7] shadow-[3px_3px_0_#FFEB55]' : ($isCompleted ? 'bg-[#E5F3EE]/60 border-[#1B7A5E]/30' : 'bg-[#FCFBF7] border-[#3C1950]/10') }}">
                <div class="flex items-center justify-between mb-1.5">
                    <span class="font-mono text-[11px] font-extrabold {{ $isCurrent ? 'text-[#FFEB55]' : ($isCompleted ? 'text-[#1B7A5E]' : 'text-[#5B5366]') }}">
                        {{ $steps[$sKey]['num'] }}
                    </span>
                    @if($isCompleted)
                        <span class="size-4 rounded-full bg-[#1B7A5E] text-white inline-flex items-center justify-center">
                            <svg class="size-2.5" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                        </span>
                    @elseif($isCurrent)
                        <span class="size-2 rounded-full bg-[#FFEB55]"></span>
                    @endif
                </div>
                <h3 class="text-xs font-bold {{ $isCurrent ? 'text-[#FCFBF7]' : 'text-[#16121C]' }}">{{ $steps[$sKey]['title'] }}</h3>
                <p class="text-[11px] mt-0.5 {{ $isCurrent ? 'text-[#FCFBF7]/75' : 'text-[#5B5366]' }}">{{ $steps[$sKey]['desc'] }}</p>
            </div>
        @endforeach
    </div>
</div>
@endif

<!-- Transparansi Hasil Seleksi SAW -->
@if($pengajuanAktif && ($pengajuanAktif->total_skor_saw !== null || in_array($pengajuanAktif->status_tahap, ['seleksi_saw', 'diterima', 'ditolak'], true)))
<div data-motion="reveal" class="ws-panel p-5 sm:p-6 mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4 pb-3 border-b border-[#3C1950]/12">
        <div>
            <h2 class="font-display text-base font-bold text-[#3C1950]">Hasil Seleksi &amp; Rincian Skor SAW</h2>
            <p class="text-xs text-[#5B5366] mt-0.5">Nilai dihitung otomatis dari bobot kriteria program ini.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @if($pengajuanAktif->peringkat)
                <span class="px-3 py-1 rounded-lg bg-[#3C1950] text-[#FFEB55] text-xs font-mono font-extrabold tabular-nums whitespace-nowrap">
                    <em>Rank</em> #{{ str_pad((string) $pengajuanAktif->peringkat, 2, '0', STR_PAD_LEFT) }}
                </span>
            @endif
            @if($pengajuanAktif->total_skor_saw !== null)
                <span class="px-3 py-1 rounded-lg bg-[#FFEB55] text-[#3C1950] border border-[#3C1950]/30 text-xs font-mono font-extrabold tabular-nums whitespace-nowrap">
                    Skor: {{ number_format($pengajuanAktif->total_skor_saw, 4) }}
                </span>
            @endif
            <a href="{{ route('mahasiswa.cetak', $pengajuanAktif->id) }}" class="px-3.5 py-1.5 ws-btn bg-[#F2EBF7] border border-[#3C1950]/18 hover:bg-[#3C1950] hover:text-[#FFEB55] text-[#3C1950] text-xs font-bold whitespace-nowrap">
                <em>Print</em> Hasil
            </a>
        </div>
    </div>

    @if($pengajuanAktif->catatan_admin)
        <div class="mb-4 p-3.5 rounded-xl bg-[#FFFBE0] border border-[#3C1950]/20 text-xs">
            <strong class="text-[#3C1950]">Catatan panitia:</strong>
            <span class="text-[#16121C]">{{ $pengajuanAktif->catatan_admin }}</span>
        </div>
    @endif

    @if($pengajuanAktif->penilaianSaw->isNotEmpty())
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
            @foreach($pengajuanAktif->penilaianSaw as $sawItem)
                <div class="p-3.5 rounded-xl bg-[#FCFBF7] border border-[#3C1950]/14">
                    <div class="flex items-center justify-between mb-1">
                        <span class="font-mono text-[11px] font-bold text-[#5B5366]">{{ $sawItem->kriteria->kode_kriteria ?? 'K' }}</span>
                        <span class="text-[11px] font-mono font-extrabold text-[#3C1950] bg-[#FFEB55] px-1.5 py-0.5 rounded">{{ (float) ($sawItem->kriteria->bobot ?? 0) }}%</span>
                    </div>
                    <h3 class="text-xs font-bold text-[#16121C] truncate">{{ $sawItem->kriteria->nama_kriteria ?? '-' }}</h3>
                    <p class="text-base font-extrabold text-[#3C1950] font-mono tabular-nums mt-1">{{ number_format((float) $sawItem->nilai_terbobot, 4) }}</p>
                    <p class="text-[11px] text-[#5B5366] font-mono mt-0.5">r = {{ number_format((float) $sawItem->nilai_normalisasi, 3) }}</p>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endif

<!-- Tabel Kelengkapan Berkas -->
<div data-motion="reveal" class="ws-panel overflow-hidden mb-6">
    <div class="p-5 sm:p-6 border-b border-[#3C1950]/12 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="font-display text-base font-bold text-[#3C1950]">Berkas Persyaratan</h2>
            <p class="text-xs text-[#5B5366] mt-0.5">Cek status validasi dan catatan revisi per dokumen.</p>
        </div>
        @if($pengajuanAktif)
            <a href="{{ route('mahasiswa.berkas', $pengajuanAktif->id) }}" class="ws-btn-primary px-4 py-2 text-xs font-extrabold text-center whitespace-nowrap">
                Kelola &amp; <em>Upload</em> Berkas
            </a>
        @endif
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#F2EBF7] text-[11px] font-mono uppercase tracking-wider text-[#3C1950] border-b border-[#3C1950]/12">
                <tr>
                    <th class="px-5 py-3">Dokumen</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#3C1950]/8">
                @if($pengajuanAktif && $pengajuanAktif->berkas->isNotEmpty())
                    @foreach($pengajuanAktif->berkas as $doc)
                        <tr class="hover:bg-[#FCFBF7] transition">
                            <td class="px-5 py-3.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-semibold text-[#16121C]">{{ $doc->nama_dokumen }}</span>
                                    <x-file-badge :type="$doc->file_type" />
                                    @if(!$doc->wajib)
                                        <span class="text-[11px] text-[#5B5366]">(opsional)</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-3.5">
                                @php
                                    $bBadges = [
                                        'pending' => ['label' => 'Nunggu dicek', 'dot' => 'bg-[#5B5366]', 'text' => 'text-[#5B5366]'],
                                        'valid' => ['label' => 'Valid', 'dot' => 'bg-[#1B7A5E]', 'text' => 'text-[#1B7A5E]'],
                                        'perlu_revisi' => ['label' => 'Perlu revisi', 'dot' => 'bg-[#D9381E]', 'text' => 'text-[#D9381E]'],
                                        'ditolak' => ['label' => 'Ditolak', 'dot' => 'bg-[#D9381E]', 'text' => 'text-[#D9381E]'],
                                    ];
                                    $bSt = $bBadges[$doc->status_verifikasi] ?? ['label' => '-', 'dot' => 'bg-[#5B5366]', 'text' => 'text-[#5B5366]'];
                                @endphp
                                <span class="inline-flex items-center gap-1.5 text-xs font-bold whitespace-nowrap {{ $bSt['text'] }}">
                                    <span class="size-1.5 rounded-full {{ $bSt['dot'] }}"></span>
                                    {{ $bSt['label'] }}
                                </span>
                                @if($doc->catatan_verifikasi)
                                    <p class="text-xs text-[#D9381E] mt-0.5">Catatan: {{ $doc->catatan_verifikasi }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <a href="{{ route('berkas.lihat', $doc->id) }}" target="_blank" class="text-xs font-extrabold text-[#3C1950] hover:underline">
                                    Lihat <em>file</em> &rarr;
                                </a>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="3" class="px-5 py-8 text-center text-xs text-[#5B5366]">
                            Belum ada berkas yang di-<em>upload</em> nih.
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

<!-- Riwayat Semua Pengajuan -->
@if($semuaPengajuan->isNotEmpty())
<div data-motion="reveal" class="ws-panel overflow-hidden mb-8">
    <div class="p-5 sm:p-6 border-b border-[#3C1950]/12">
        <h2 class="font-display text-base font-bold text-[#3C1950]">Riwayat Pengajuan Beasiswa Kamu</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#F2EBF7] text-[11px] font-mono uppercase tracking-wider text-[#3C1950] border-b border-[#3C1950]/12">
                <tr>
                    <th class="px-5 py-3 whitespace-nowrap">No. Daftar</th>
                    <th class="px-5 py-3 whitespace-nowrap">Program</th>
                    <th class="px-5 py-3 whitespace-nowrap">Tahap</th>
                    <th class="px-5 py-3 text-right whitespace-nowrap">Skor SAW</th>
                    <th class="px-5 py-3 text-right whitespace-nowrap">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#3C1950]/8">
                @foreach($semuaPengajuan as $item)
                    <tr class="hover:bg-[#FCFBF7] transition">
                        <td class="px-5 py-3 font-mono text-xs font-bold text-[#3C1950] whitespace-nowrap">{{ $item->nomor_pendaftaran }}</td>
                        <td class="px-5 py-3 font-semibold text-[#16121C]">{{ $item->beasiswa->nama_program }}</td>
                        <td class="px-5 py-3 text-xs font-bold text-[#3C1950] whitespace-nowrap">
                            {{ str_replace('_', ' ', $item->status_tahap) }}
                        </td>
                        <td class="px-5 py-3 text-right font-mono font-bold text-[#3C1950] tabular-nums whitespace-nowrap">
                            {{ $item->total_skor_saw !== null ? number_format($item->total_skor_saw, 4) : '—' }}
                        </td>
                        <td class="px-5 py-3 text-right space-x-3 whitespace-nowrap">
                            <a href="{{ route('mahasiswa.berkas', $item->id) }}" class="text-xs font-extrabold text-[#3C1950] hover:underline">Berkas</a>
                            <a href="{{ route('mahasiswa.cetak', $item->id) }}" class="text-xs font-bold text-[#5B5366] hover:text-[#3C1950] hover:underline"><em>Print</em></a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
