@extends('layouts.app')

@section('title', 'Portal Mahasiswa')

@section('content')
<!-- Header Profil Mahasiswa -->
<div data-motion="hero-item" class="ws-panel p-5 sm:p-6 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="flex items-center gap-4">
        <div class="size-12 rounded-xl bg-linear-to-tr from-[#F13F07] to-[#FF7448] text-white flex items-center justify-center font-extrabold text-lg shrink-0">
            {{ substr($user->name, 0, 1) }}
        </div>
        <div>
            <h1 class="text-lg sm:text-xl font-extrabold text-[#0F151D]">{{ $profil->nama_lengkap }}</h1>
            <p class="text-xs text-[#5B6573] mt-0.5">
                NIM <span class="font-mono font-semibold text-[#0F151D]">{{ $profil->nim }}</span> · {{ $profil->prodi }} ({{ $profil->fakultas }}) · Semester {{ $profil->semester }}
            </p>
        </div>
    </div>

    <a href="{{ route('mahasiswa.profil') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2 ws-btn bg-[#FAF7F5] border border-[#0F151D]/10 hover:bg-[#E4EDFF] text-[#0F151D] text-xs font-bold shrink-0">
        <svg class="size-3.5" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg>
        <span>Edit Profil &amp; IPK</span>
    </a>
</div>

<!-- 3 Kartu Ringkasan -->
<div data-motion="stagger-grid" class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <div data-motion-card class="ws-card p-5 flex flex-col justify-between">
        <div>
            <span class="text-xs font-semibold text-[#5B6573] block mb-1.5">Status Pengajuan</span>
            @if($pengajuanAktif)
                @php
                    $statusLabels = [
                        'draft' => ['label' => 'Draft (Belum Dikirim)', 'color' => 'text-[#0F151D]', 'step' => 'Tahap 1 dari 5'],
                        'submitted' => ['label' => 'Sudah Dikirim', 'color' => 'text-[#243C61]', 'step' => 'Tahap 2 dari 5'],
                        'verifikasi_berkas' => ['label' => 'Berkas Valid', 'color' => 'text-[#FF7448]', 'step' => 'Tahap 3 dari 5'],
                        'seleksi_saw' => ['label' => 'Seleksi SAW', 'color' => 'text-[#526991]', 'step' => 'Tahap 4 dari 5'],
                        'diterima' => ['label' => 'Lolos Beasiswa', 'color' => 'text-[#237C65]', 'step' => 'Selesai'],
                        'ditolak' => ['label' => 'Belum Lolos', 'color' => 'text-[#B83209]', 'step' => 'Selesai'],
                    ];
                    $st = $statusLabels[$pengajuanAktif->status_tahap] ?? ['label' => 'Diproses', 'color' => 'text-[#0F151D]', 'step' => '-'];
                @endphp
                <h2 class="text-lg font-extrabold {{ $st['color'] }}">{{ $st['label'] }}</h2>
                <p class="text-[11px] font-mono text-[#5B6573] mt-0.5">{{ $st['step'] }}</p>
                <p class="text-xs font-semibold text-[#0F151D] mt-2 truncate">{{ $pengajuanAktif->beasiswa->nama_program }}</p>
            @else
                <h2 class="text-base font-bold text-[#5B6573]">Belum Ada Pengajuan</h2>
                <p class="text-xs text-[#5B6573] mt-1">Pilih beasiswa di katalog buat mulai daftar.</p>
            @endif
        </div>
        @if($pengajuanAktif)
            <div class="mt-4 pt-3 border-t border-[#0F151D]/8 flex justify-between items-center text-xs gap-2">
                <div>
                    <span class="text-[#5B6573] block text-[11px]">No. Daftar</span>
                    <span class="font-mono font-bold text-[#0F151D]">{{ $pengajuanAktif->nomor_pendaftaran }}</span>
                </div>
                <a href="{{ route('mahasiswa.cetak', $pengajuanAktif->id) }}" class="px-3 py-1.5 ws-btn bg-[#FAF7F5] border border-[#0F151D]/10 hover:bg-[#E4EDFF] text-[#0F151D] text-[11px] font-bold shrink-0">
                    Cetak Kartu
                </a>
            </div>
        @endif
    </div>

    <div data-motion-card class="ws-card p-5 flex flex-col justify-between">
        <div>
            <span class="text-xs font-semibold text-[#5B6573] block mb-1.5">Berkas yang Udah Di-<em>upload</em></span>
            @if($pengajuanAktif)
                @php
                    $totalBerkas = $pengajuanAktif->berkas->count();
                    $targetBerkas = 4;
                    $percent = min(100, round(($totalBerkas / $targetBerkas) * 100));
                @endphp
                <h2 class="text-2xl font-extrabold text-[#0F151D] tabular-nums">{{ $totalBerkas }} <span class="text-xs font-medium text-[#5B6573]">/ {{ $targetBerkas }} wajib</span></h2>
                <div class="w-full bg-[#F1EBE9] rounded-full h-2 mt-2.5 overflow-hidden">
                    <div data-motion="progress-fill" data-width="{{ $percent }}%" class="bg-linear-to-r from-[#F13F07] to-[#FF7448] h-2 rounded-full" style="width: {{ $percent }}%"></div>
                </div>
                <p class="text-xs text-[#5B6573] mt-2">
                    {{ $totalBerkas >= $targetBerkas ? 'Semua berkas wajib udah lengkap.' : 'Masih kurang ' . ($targetBerkas - $totalBerkas) . ' berkas wajib.' }}
                </p>
            @else
                <h2 class="text-2xl font-extrabold text-[#5B6573]">—</h2>
                <p class="text-xs text-[#5B6573] mt-1">Ajukan beasiswa dulu buat <em>upload</em> berkas.</p>
            @endif
        </div>
        @if($pengajuanAktif)
            <div class="mt-4 pt-3 border-t border-[#0F151D]/8">
                <a href="{{ route('mahasiswa.berkas', $pengajuanAktif->id) }}" class="text-xs font-bold text-[#FF7448] hover:underline inline-flex items-center gap-1">
                    <span>Kelola &amp; <em>Upload</em> Berkas</span>
                    <svg class="size-3" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
            </div>
        @endif
    </div>

    <div data-motion-card class="rounded-[14px] p-5 bg-[#E4EDFF]/65 border border-[#526991]/18 flex flex-col justify-between">
        <div>
            <span class="text-xs font-semibold text-[#526991] block mb-1.5">Cocok Buat IPK Kamu</span>
            <h2 class="text-2xl font-extrabold text-[#0F151D] tabular-nums">{{ $rekomendasi->count() }} Beasiswa</h2>
            <p class="text-xs text-[#243C61] mt-1">Masuk syarat IPK kamu sekarang (<span class="font-mono font-bold">{{ number_format($profil->ipk, 2) }}</span>)</p>
        </div>
        <div class="mt-4 pt-3 border-t border-[#526991]/15">
            <a href="{{ route('landing') }}#daftar-beasiswa" class="text-xs font-bold text-[#243C61] hover:underline inline-flex items-center gap-1">
                <span>Lihat Pilihan Beasiswa</span>
                <svg class="size-3" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
            </a>
        </div>
    </div>
</div>

<!-- Progress Pengajuan -->
@if($pengajuanAktif)
<div data-motion="reveal" class="ws-panel p-5 sm:p-6 mb-6">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-sm font-extrabold text-[#0F151D]"><em>Progress</em> Pendaftaran</h2>
        <span class="text-xs font-mono text-[#5B6573]">{{ $pengajuanAktif->nomor_pendaftaran }}</span>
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
            <div class="p-3.5 rounded-xl border {{ $isCurrent ? 'bg-[#FFF9F6] border-[#FF7448]/40' : ($isCompleted ? 'bg-[#E5F3EE]/50 border-[#237C65]/25' : 'bg-[#FAF7F5] border-[#0F151D]/6') }}">
                <div class="flex items-center justify-between mb-1.5">
                    <span class="font-mono text-[11px] font-bold {{ $isCurrent ? 'text-[#FF7448]' : ($isCompleted ? 'text-[#237C65]' : 'text-[#5B6573]') }}">
                        {{ $steps[$sKey]['num'] }}
                    </span>
                    @if($isCompleted)
                        <span class="size-4 rounded-full bg-[#237C65] text-white inline-flex items-center justify-center">
                            <svg class="size-2.5" width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                        </span>
                    @elseif($isCurrent)
                        <span class="size-2 rounded-full bg-[#FF7448]"></span>
                    @endif
                </div>
                <h3 class="text-xs font-bold text-[#0F151D]">{{ $steps[$sKey]['title'] }}</h3>
                <p class="text-[11px] text-[#5B6573] mt-0.5">{{ $steps[$sKey]['desc'] }}</p>
            </div>
        @endforeach
    </div>
</div>
@endif

<!-- Transparansi Hasil Seleksi SAW -->
@if($pengajuanAktif && ($pengajuanAktif->total_skor_saw !== null || in_array($pengajuanAktif->status_tahap, ['seleksi_saw', 'diterima', 'ditolak'], true)))
<div data-motion="reveal" class="ws-panel p-5 sm:p-6 mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4 pb-3 border-b border-[#0F151D]/8">
        <div>
            <h2 class="text-base font-extrabold text-[#0F151D]">Hasil Seleksi &amp; Rincian Skor SAW</h2>
            <p class="text-xs text-[#5B6573] mt-0.5">Nilai dihitung otomatis dari bobot kriteria program ini.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @if($pengajuanAktif->peringkat)
                <span class="px-3 py-1 rounded-lg bg-[#0F151D] text-white text-xs font-mono font-bold tabular-nums">
                    <em>Rank</em> #{{ str_pad((string) $pengajuanAktif->peringkat, 2, '0', STR_PAD_LEFT) }}
                </span>
            @endif
            @if($pengajuanAktif->total_skor_saw !== null)
                <span class="px-3 py-1 rounded-lg bg-[#D3E1FF] text-[#243C61] text-xs font-mono font-extrabold tabular-nums">
                    Skor: {{ number_format($pengajuanAktif->total_skor_saw, 4) }}
                </span>
            @endif
            <a href="{{ route('mahasiswa.cetak', $pengajuanAktif->id) }}" class="px-3.5 py-1.5 ws-btn bg-[#FAF7F5] border border-[#0F151D]/10 hover:bg-[#E4EDFF] text-[#0F151D] text-xs font-bold">
                <em>Print</em> Hasil
            </a>
        </div>
    </div>

    @if($pengajuanAktif->catatan_admin)
        <div class="mb-4 p-3.5 rounded-xl bg-[#FFF9F6] border border-[#FF7448]/25 text-xs">
            <strong class="text-[#B83209]">Catatan panitia:</strong>
            <span class="text-[#0F151D]">{{ $pengajuanAktif->catatan_admin }}</span>
        </div>
    @endif

    @if($pengajuanAktif->penilaianSaw->isNotEmpty())
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
            @foreach($pengajuanAktif->penilaianSaw as $sawItem)
                <div class="p-3.5 rounded-xl bg-[#FAF7F5] border border-[#0F151D]/8">
                    <div class="flex items-center justify-between mb-1">
                        <span class="font-mono text-[11px] font-bold text-[#5B6573]">{{ $sawItem->kriteria->kode_kriteria ?? 'K' }}</span>
                        <span class="text-[11px] font-mono font-bold text-[#526991]">{{ (float) ($sawItem->kriteria->bobot ?? 0) }}%</span>
                    </div>
                    <h3 class="text-xs font-bold text-[#0F151D] truncate">{{ $sawItem->kriteria->nama_kriteria ?? '-' }}</h3>
                    <p class="text-base font-extrabold text-[#243C61] font-mono tabular-nums mt-1">{{ number_format((float) $sawItem->nilai_terbobot, 4) }}</p>
                    <p class="text-[11px] text-[#5B6573] font-mono mt-0.5">r = {{ number_format((float) $sawItem->nilai_normalisasi, 3) }}</p>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endif

<!-- Tabel Kelengkapan Berkas -->
<div data-motion="reveal" class="ws-panel overflow-hidden mb-6">
    <div class="p-5 sm:p-6 border-b border-[#0F151D]/8 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-base font-extrabold text-[#0F151D]">Berkas Persyaratan</h2>
            <p class="text-xs text-[#5B6573] mt-0.5">Cek status validasi dan catatan revisi per dokumen.</p>
        </div>
        @if($pengajuanAktif)
            <a href="{{ route('mahasiswa.berkas', $pengajuanAktif->id) }}" class="ws-btn-primary px-4 py-2 text-xs font-bold text-center">
                Kelola &amp; <em>Upload</em> Berkas
            </a>
        @endif
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#FAF7F5] text-[11px] font-mono uppercase tracking-wider text-[#5B6573] border-b border-[#0F151D]/8">
                <tr>
                    <th class="px-5 py-3">Dokumen</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#0F151D]/6">
                @if($pengajuanAktif && $pengajuanAktif->berkas->isNotEmpty())
                    @foreach($pengajuanAktif->berkas as $doc)
                        <tr class="hover:bg-[#FAF7F5]/60 transition">
                            <td class="px-5 py-3.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-semibold text-[#0F151D]">{{ $doc->nama_dokumen }}</span>
                                    <x-file-badge :type="$doc->file_type" />
                                    @if(!$doc->wajib)
                                        <span class="text-[11px] text-[#5B6573]">(opsional)</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-3.5">
                                @php
                                    $bBadges = [
                                        'pending' => ['label' => 'Nunggu dicek', 'dot' => 'bg-[#5B6573]', 'text' => 'text-[#5B6573]'],
                                        'valid' => ['label' => 'Valid', 'dot' => 'bg-[#237C65]', 'text' => 'text-[#237C65]'],
                                        'perlu_revisi' => ['label' => 'Perlu revisi', 'dot' => 'bg-[#FF7448]', 'text' => 'text-[#B83209]'],
                                        'ditolak' => ['label' => 'Ditolak', 'dot' => 'bg-[#F13F07]', 'text' => 'text-[#B83209]'],
                                    ];
                                    $bSt = $bBadges[$doc->status_verifikasi] ?? ['label' => '-', 'dot' => 'bg-[#5B6573]', 'text' => 'text-[#5B6573]'];
                                @endphp
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold {{ $bSt['text'] }}">
                                    <span class="size-1.5 rounded-full {{ $bSt['dot'] }}"></span>
                                    {{ $bSt['label'] }}
                                </span>
                                @if($doc->catatan_verifikasi)
                                    <p class="text-xs text-[#B83209] mt-0.5">Catatan: {{ $doc->catatan_verifikasi }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right">
                                <a href="{{ route('berkas.lihat', $doc->id) }}" target="_blank" class="text-xs font-bold text-[#243C61] hover:text-[#FF7448] transition">
                                    Lihat <em>file</em> &rarr;
                                </a>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="3" class="px-5 py-8 text-center text-xs text-[#5B6573]">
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
    <div class="p-5 sm:p-6 border-b border-[#0F151D]/8">
        <h2 class="text-base font-extrabold text-[#0F151D]">Riwayat Pengajuan Beasiswa Kamu</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#FAF7F5] text-[11px] font-mono uppercase tracking-wider text-[#5B6573] border-b border-[#0F151D]/8">
                <tr>
                    <th class="px-5 py-3">No. Daftar</th>
                    <th class="px-5 py-3">Program</th>
                    <th class="px-5 py-3">Tahap</th>
                    <th class="px-5 py-3 text-right">Skor SAW</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#0F151D]/6">
                @foreach($semuaPengajuan as $item)
                    <tr class="hover:bg-[#FAF7F5]/60 transition">
                        <td class="px-5 py-3 font-mono text-xs font-bold text-[#0F151D]">{{ $item->nomor_pendaftaran }}</td>
                        <td class="px-5 py-3 font-semibold text-[#0F151D]">{{ $item->beasiswa->nama_program }}</td>
                        <td class="px-5 py-3 text-xs font-semibold text-[#243C61]">
                            {{ str_replace('_', ' ', $item->status_tahap) }}
                        </td>
                        <td class="px-5 py-3 text-right font-mono font-bold text-[#243C61] tabular-nums">
                            {{ $item->total_skor_saw !== null ? number_format($item->total_skor_saw, 4) : '—' }}
                        </td>
                        <td class="px-5 py-3 text-right space-x-3">
                            <a href="{{ route('mahasiswa.berkas', $item->id) }}" class="text-xs font-bold text-[#FF7448] hover:underline">Berkas</a>
                            <a href="{{ route('mahasiswa.cetak', $item->id) }}" class="text-xs font-bold text-[#243C61] hover:underline"><em>Print</em></a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection
