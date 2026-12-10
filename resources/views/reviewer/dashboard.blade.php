@extends('layouts.app')

@section('title', 'Perangkingan SPK SAW')

@section('content')
<div data-motion="hero-item" class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 print:mb-4">
    <div>
        <p class="hidden print:block text-xs font-bold text-[#3C1950] mb-0.5">Universitas Katolik Soegijapranata — SCOLA</p>
        <h1 class="font-display text-2xl sm:text-3xl font-bold text-[#3C1950]">
            <em>Ranking</em> Seleksi <span class="px-2 py-0.5 rounded-lg bg-[#FFEB55] text-[#3C1950] border border-[#3C1950]/25">SAW</span>
        </h1>
        <p class="text-xs text-[#5B5366] mt-1.5">Skor dihitung otomatis dari bobot <em>benefit</em> dan <em>cost</em> tiap beasiswa buat kandidat yang memenuhi syarat IPK.</p>
        @if($beasiswaDipilih)
            <p class="hidden print:block text-xs text-[#5B5366] mt-1.5 font-mono">
                Program: {{ $beasiswaDipilih->nama_program }} · Kuota {{ $beasiswaDipilih->kuota }} orang · Min IPK {{ number_format($beasiswaDipilih->ipk_minimal, 2) }} · Dicetak {{ now()->format('d M Y, H:i') }} WIB
            </p>
        @endif
    </div>

    @if($beasiswaDipilih)
        <form action="{{ route('reviewer.hitung.saw', $beasiswaDipilih->id) }}" method="POST" class="print:hidden w-full sm:w-auto">
            @csrf
            <button type="submit" class="ws-btn-primary w-full sm:w-auto justify-center px-5 py-2.5 text-xs font-extrabold inline-flex items-center gap-2 cursor-pointer whitespace-nowrap">
                <svg class="size-4 shrink-0" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M8 16H3v5"/></svg>
                <span>Hitung Ulang Skor SAW</span>
            </button>
        </form>
    @endif
</div>

@if(!empty($sawNeedsRecalculation) && $beasiswaDipilih)
<div data-motion="hero-item" class="mb-6 p-4 rounded-[14px] bg-[#FFEAE3] border border-[#FF7448]/35 flex flex-col sm:flex-row sm:items-center justify-between gap-3 print:hidden">
    <div class="min-w-0">
        <p class="text-xs font-extrabold text-[#B83209]">Skor SAW Perlu Dihitung Ulang</p>
        <p class="text-xs text-[#B83209]/90 mt-0.5">{{ $sawStaleReason }}</p>
    </div>
    <form action="{{ route('reviewer.hitung.saw', $beasiswaDipilih->id) }}" method="POST" class="shrink-0">
        @csrf
        <button type="submit" class="px-3.5 py-2 ws-btn bg-[#B83209] hover:bg-[#0F151D] text-white text-xs font-bold cursor-pointer whitespace-nowrap">
            Hitung Ulang Sekarang
        </button>
    </form>
</div>
@endif

<!-- Pemilih Beasiswa & Filter Kandidat -->
@if($beasiswas->isNotEmpty())
<div data-motion="reveal" class="ws-panel p-4 sm:p-5 mb-6 print:hidden">
    <form action="{{ route('reviewer.dashboard') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
        <div class="lg:col-span-2 min-w-0">
            <label for="filter-beasiswa" class="block text-xs font-bold text-[#3C1950] mb-1">Program Beasiswa</label>
            <select id="filter-beasiswa" name="beasiswa_id" onchange="this.form.submit()" class="ws-input px-3 py-2 text-xs font-bold">
                @foreach($beasiswas as $b)
                    <option value="{{ $b->id }}" {{ $beasiswaDipilih && $beasiswaDipilih->id === $b->id ? 'selected' : '' }}>
                        {{ $b->status === 'tutup' ? '[Tutup] ' : '' }}{{ $b->nama_program }} ({{ $b->pengajuan_count }} pelamar · Min IPK {{ number_format($b->ipk_minimal, 2) }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="filter-kelayakan" class="block text-xs font-bold text-[#3C1950] mb-1">Kelayakan IPK</label>
            <select id="filter-kelayakan" name="kelayakan" class="ws-input px-3 py-2 text-xs font-semibold">
                <option value="semua" {{ $kelayakan === 'semua' ? 'selected' : '' }}>Semua Pelamar</option>
                <option value="memenuhi" {{ $kelayakan === 'memenuhi' ? 'selected' : '' }}>Memenuhi Syarat IPK</option>
                <option value="tidak_memenuhi" {{ $kelayakan === 'tidak_memenuhi' ? 'selected' : '' }}>IPK Belum Memenuhi</option>
            </select>
        </div>

        <div>
            <label for="filter-tahap" class="block text-xs font-bold text-[#3C1950] mb-1">Tahap Berkas</label>
            <select id="filter-tahap" name="status_tahap" class="ws-input px-3 py-2 text-xs font-semibold">
                <option value="semua" {{ $statusTahap === 'semua' ? 'selected' : '' }}>Semua Tahap</option>
                <option value="verifikasi_berkas" {{ $statusTahap === 'verifikasi_berkas' ? 'selected' : '' }}>Berkas Valid</option>
                <option value="seleksi_saw" {{ $statusTahap === 'seleksi_saw' ? 'selected' : '' }}>Seleksi SAW</option>
                <option value="submitted" {{ $statusTahap === 'submitted' ? 'selected' : '' }}>Nunggu Verifikasi</option>
                <option value="diterima" {{ $statusTahap === 'diterima' ? 'selected' : '' }}>Diterima</option>
                <option value="ditolak" {{ $statusTahap === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>

        <div class="flex items-end gap-2 min-w-0">
            <div class="flex-1 min-w-0">
                <label for="filter-prodi" class="block text-xs font-bold text-[#3C1950] mb-1">Program Studi</label>
                <select id="filter-prodi" name="prodi" class="ws-input px-3 py-2 text-xs font-semibold">
                    <option value="semua" {{ $prodi === 'semua' ? 'selected' : '' }}>Semua Prodi</option>
                    @foreach($prodiOptions as $prodiOpt)
                        <option value="{{ $prodiOpt }}" {{ $prodi === $prodiOpt ? 'selected' : '' }}>{{ $prodiOpt }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="ws-btn-obsidian px-4 py-2 text-xs font-extrabold cursor-pointer shrink-0 whitespace-nowrap">
                <em>Filter</em>
            </button>
        </div>
    </form>

    @if($beasiswaDipilih)
    <div class="mt-4 pt-3.5 border-t border-[#3C1950]/10 grid grid-cols-2 lg:grid-cols-4 gap-2 sm:gap-2.5 text-[11px] sm:text-xs">
        <div class="px-2.5 sm:px-3 py-2 rounded-lg bg-[#FCFBF7] border border-[#3C1950]/12 flex items-center justify-between gap-2">
            <span class="text-[#5B5366] font-semibold">Total Pelamar</span>
            <span class="font-mono font-extrabold text-[#3C1950] tabular-nums whitespace-nowrap">{{ $stats['total'] }}</span>
        </div>
        <div class="px-2.5 sm:px-3 py-2 rounded-lg bg-[#E5F3EE] border border-[#1B7A5E]/20 flex items-center justify-between gap-2">
            <span class="text-[#1B7A5E] font-bold">Siap SAW &amp; Valid</span>
            <span class="font-mono font-extrabold text-[#1B7A5E] tabular-nums whitespace-nowrap">{{ $stats['siap_saw'] }}</span>
        </div>
        <div class="px-2.5 sm:px-3 py-2 rounded-lg bg-[#F2EBF7] border border-[#3C1950]/16 flex items-center justify-between gap-2">
            <span class="text-[#3C1950] font-bold">Belum Verifikasi</span>
            <span class="font-mono font-extrabold text-[#3C1950] tabular-nums whitespace-nowrap">{{ $stats['belum_verifikasi'] }}</span>
        </div>
        <div class="px-2.5 sm:px-3 py-2 rounded-lg bg-[#FDECE9] border border-[#D9381E]/25 flex items-center justify-between gap-2">
            <span class="text-[#D9381E] font-bold whitespace-nowrap">IPK &lt; {{ number_format($beasiswaDipilih->ipk_minimal, 2) }}</span>
            <span class="font-mono font-extrabold text-[#D9381E] tabular-nums whitespace-nowrap">{{ $stats['tidak_memenuhi_ipk'] }}</span>
        </div>
    </div>
    @endif
</div>
@endif

<!-- Bobot Kriteria SAW -->
@if($beasiswaDipilih && $beasiswaDipilih->kriteria->isNotEmpty())
<div data-motion="reveal" class="ws-panel p-4 sm:p-5 mb-6 print:p-4 print:mb-4 print:border-[#3C1950]/25">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4 pb-3 border-b border-[#3C1950]/12">
        <div class="min-w-0">
            <h2 class="font-display text-sm font-bold text-[#3C1950]">Bobot Kriteria: {{ $beasiswaDipilih->nama_program }}</h2>
        </div>
        <div class="flex flex-wrap items-center gap-2 self-start sm:self-auto">
            @if($beasiswaDipilih->status === 'tutup')
                <span class="px-2.5 py-1 rounded-md bg-[#FDECE9] text-[#D9381E] border border-[#D9381E]/20 text-xs font-bold whitespace-nowrap">
                    Program Tutup
                </span>
            @endif
            <span class="px-3 py-1 rounded-md bg-[#FFEB55] text-[#3C1950] border border-[#3C1950]/30 text-xs font-mono font-extrabold tabular-nums whitespace-nowrap">
                Kuota: {{ $beasiswaDipilih->kuota }} orang
            </span>
        </div>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 print:grid-cols-4 gap-2.5 sm:gap-3">
        @foreach($beasiswaDipilih->kriteria as $crit)
            <div class="p-3.5 rounded-xl bg-[#FCFBF7] border border-[#3C1950]/14">
                <div class="flex justify-between items-center mb-1.5">
                    <span class="font-mono text-[11px] font-bold text-[#5B5366]">{{ $crit->kode_kriteria }}</span>
                    <span class="text-[10px] font-bold uppercase italic {{ $crit->sifat === 'benefit' ? 'text-[#1B7A5E]' : 'text-[#D9381E]' }}">
                        {{ $crit->sifat }}
                    </span>
                </div>
                <h3 class="text-xs font-bold text-[#16121C] mb-0.5">{{ $crit->nama_kriteria }}</h3>
                <p class="text-xl font-extrabold text-[#3C1950] font-mono tabular-nums">{{ (float) $crit->bobot }}%</p>
            </div>
        @endforeach
    </div>
</div>
@endif

<!-- Penilaian Skor Prestasi Pelamar (Preset + Angka 0-100) -->
@if($beasiswaDipilih && isset($pelamarList) && $pelamarList->isNotEmpty())
@php
    $c4Crit = $beasiswaDipilih->kriteria->firstWhere('kode_kriteria', 'C4');
    $c4Weight = $c4Crit ? (int) $c4Crit->bobot : 10;
    $ipkMinimal = (float) $beasiswaDipilih->ipk_minimal;
@endphp
<div data-motion="reveal" class="ws-panel p-4 sm:p-5 mb-6 print:hidden">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4 pb-3 border-b border-[#3C1950]/12">
        <div>
            <h2 class="font-display text-base font-bold text-[#3C1950]">Penilaian Skor Prestasi Pelamar (C4 · {{ $c4Weight }}%)</h2>
            <p class="text-xs text-[#5B5366] mt-0.5">Nilai ini cuma bisa diisi Admin/<em>Reviewer</em>. Pilih <em>preset</em> rubrik atau ketik angkanya (0–100).</p>
        </div>
        <span class="text-xs font-mono font-bold text-[#3C1950] bg-[#F2EBF7] px-2.5 py-1 rounded-md self-start sm:self-auto whitespace-nowrap">
            {{ $pelamarList->count() }} pelamar
        </span>
    </div>

    <div class="divide-y divide-[#3C1950]/10">
        @foreach($pelamarList as $pelamar)
            @php
                $sertifikat = $pelamar->berkas->first(fn($b) => str_contains(strtolower($b->nama_dokumen), 'prestasi'));
                $isEligibleIpk = (float) $pelamar->profil->ipk >= $ipkMinimal;
            @endphp
            <div class="py-3.5 first:pt-0 last:pb-0 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-bold text-sm text-[#16121C]">{{ $pelamar->profil->nama_lengkap }}</span>
                        <span class="text-xs font-mono text-[#5B5366]">{{ $pelamar->profil->nim }} · {{ $pelamar->profil->prodi }} · IPK {{ number_format($pelamar->profil->ipk, 2) }}</span>
                        @if(!$isEligibleIpk)
                            <span class="px-2 py-0.5 rounded-md bg-[#FDECE9] text-[#D9381E] text-[10px] font-bold whitespace-nowrap">IPK &lt; {{ number_format($ipkMinimal, 2) }}</span>
                        @endif
                        @if($sertifikat)
                            <a href="{{ route('berkas.lihat', $sertifikat->id) }}" target="_blank" class="text-xs font-bold text-[#1B7A5E] hover:underline whitespace-nowrap">
                                Lihat Sertifikat &rarr;
                            </a>
                        @else
                            <span class="text-[11px] text-[#5B5366] whitespace-nowrap">Belum <em>upload</em> sertifikat</span>
                        @endif
                    </div>
                    <p class="text-[11px] text-[#5B5366] mt-0.5">
                        Rubrik: 0 (Kosong) · 30 (Fakultas) · 50 (Universitas) · 70 (Regional) · 85 (Nasional) · 100 (Internasional)
                    </p>
                </div>

                <form action="{{ route('reviewer.skor.prestasi', $pelamar->id) }}" method="POST" class="flex flex-wrap items-center gap-2 shrink-0">
                    @csrf
                    @method('PATCH')
                    <select aria-label="Preset tingkat prestasi" onchange="if(this.value !== '') document.getElementById('rev-skor-{{ $pelamar->id }}').value = this.value" class="ws-input !w-auto max-w-full px-3 py-1.5 text-xs font-semibold">
                        <option value="">Preset rubrik...</option>
                        <option value="0">0 · Kosong</option>
                        <option value="30">30 · Fakultas</option>
                        <option value="50">50 · Universitas</option>
                        <option value="70">70 · Regional</option>
                        <option value="85">85 · Nasional</option>
                        <option value="100">100 · Internasional</option>
                    </select>
                    <input id="rev-skor-{{ $pelamar->id }}" type="number" name="skor_prestasi" min="0" max="100" step="1" required
                        value="{{ (int) $pelamar->profil->skor_prestasi }}"
                        aria-label="Nilai skor prestasi 0 sampai 100"
                        class="ws-input !w-18 px-2.5 py-1.5 text-xs font-mono font-bold text-center">
                    <button type="submit" class="ws-btn-obsidian px-3.5 py-1.5 text-xs font-extrabold cursor-pointer whitespace-nowrap">
                        Simpan
                    </button>
                </form>
            </div>
        @endforeach
    </div>
</div>
@endif

<!-- Tabel Peringkat Kandidat SAW -->
<div data-motion="reveal" class="ws-panel overflow-hidden mb-8 print:mb-0 print:border-[#3C1950]/25 print:overflow-visible">
    <div class="p-4 sm:p-5 bg-[#3C1950] text-[#FCFBF7] flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#3C1950] print:bg-white print:text-[#16121C] print:border-[#3C1950]/20 print:p-4">
        <div>
            <h2 class="font-display text-base font-bold text-[#FFEB55] print:text-[#3C1950]"><em>Ranking</em> Kandidat Beasiswa</h2>
            <p class="text-xs text-[#FCFBF7]/75 print:text-[#5B5366] mt-0.5">Urutan peringkat dihitung dari total skor SAW (Vi) tertinggi.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2 self-start sm:self-auto print:hidden">
            @if($beasiswaDipilih)
                <a href="{{ route('reviewer.export.csv', $beasiswaDipilih->id) }}" data-no-transition class="ws-btn-primary px-3.5 py-2 text-xs font-extrabold inline-flex items-center gap-2 whitespace-nowrap">
                    <svg class="size-3.5 shrink-0" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>
                    <span><em>Export</em> Excel (CSV)</span>
                </a>
            @endif
            <button type="button" onclick="window.print()" class="px-3.5 py-2 ws-btn bg-[#220D30] border border-[#FFEB55]/35 hover:bg-[#FFEB55] hover:text-[#3C1950] text-[#FCFBF7] text-xs font-bold inline-flex items-center gap-2 cursor-pointer whitespace-nowrap">
                <svg class="size-3.5 shrink-0" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/></svg>
                <span><em>Print</em> / Simpan PDF</span>
            </button>
        </div>
    </div>

    <div class="overflow-x-auto print:overflow-visible">
        <table class="w-full text-left border-collapse min-w-[760px] print:min-w-0">
            <thead>
                <tr class="bg-[#F2EBF7] text-[11px] font-mono uppercase tracking-wider text-[#3C1950] border-b border-[#3C1950]/12 print:text-[10px]">
                    <th class="px-4 py-3 text-center whitespace-nowrap print:px-2 print:py-2"><em>Rank</em></th>
                    <th class="px-4 py-3 whitespace-nowrap print:px-2 print:py-2">Mahasiswa</th>
                    <th class="px-4 py-3 text-center whitespace-nowrap print:px-2 print:py-2">C1 · IPK</th>
                    <th class="px-4 py-3 text-center whitespace-nowrap print:px-2 print:py-2">C2 · Gaji Ortu</th>
                    <th class="px-4 py-3 text-center whitespace-nowrap print:px-2 print:py-2">C3 · Tanggungan</th>
                    <th class="px-4 py-3 text-center whitespace-nowrap print:px-2 print:py-2">C4 · Prestasi</th>
                    <th class="px-4 py-3 text-right bg-[#FFFBE0] text-[#3C1950] whitespace-nowrap print:px-2 print:py-2">Skor SAW (Vi)</th>
                    <th class="px-4 py-3 text-center bg-[#FFFBE0] text-[#3C1950] whitespace-nowrap print:px-2 print:py-2">Rekomendasi</th>
                </tr>
            </thead>
            <tbody data-motion="table-stagger" class="text-sm divide-y divide-[#3C1950]/8 print:text-xs">
                @forelse($ranking as $idx => $r)
                    @php
                        $isWinner = ($idx + 1) <= ($beasiswaDipilih->kuota ?? 0);
                        $rowEligibleIpk = $beasiswaDipilih ? ((float) $r->profil->ipk >= (float) $beasiswaDipilih->ipk_minimal) : true;
                    @endphp
                    <tr class="transition hover:bg-[#FCFBF7]">
                        <td class="px-4 py-3.5 text-center print:px-2 print:py-2">
                            @if($idx === 0)
                                <span class="size-7 rounded-lg bg-[#FFEB55] text-[#3C1950] border border-[#3C1950] font-mono font-extrabold text-xs inline-flex items-center justify-center">01</span>
                            @elseif($idx === 1)
                                <span class="size-7 rounded-lg bg-[#3C1950] text-[#FFEB55] font-mono font-extrabold text-xs inline-flex items-center justify-center">02</span>
                            @elseif($idx === 2)
                                <span class="size-7 rounded-lg bg-[#F2EBF7] text-[#3C1950] border border-[#3C1950]/20 font-mono font-extrabold text-xs inline-flex items-center justify-center">03</span>
                            @else
                                <span class="font-mono font-bold text-[#5B5366] tabular-nums">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 print:px-2 print:py-2">
                            <span class="font-bold text-[#16121C] block">{{ $r->profil->nama_lengkap }}</span>
                            <span class="text-xs font-mono text-[#5B5366] block">{{ $r->profil->nim }} · {{ $r->profil->prodi }}</span>
                            @if(!$rowEligibleIpk)
                                <span class="inline-block mt-1 text-[10px] font-bold px-2 py-0.5 rounded-md bg-[#FDECE9] text-[#D9381E] whitespace-nowrap">
                                    IPK &lt; Min {{ number_format($beasiswaDipilih->ipk_minimal, 2) }}
                                </span>
                            @elseif(in_array($r->status_tahap, ['draft', 'submitted'], true))
                                <span class="inline-block mt-1 text-[10px] font-semibold text-[#5B5366]">
                                    Berkas belum diverifikasi Admin
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-center font-mono text-xs font-semibold tabular-nums whitespace-nowrap print:px-2 print:py-2">
                            {{ number_format($r->profil->ipk, 2) }}
                        </td>
                        <td class="px-4 py-3.5 text-center font-mono text-xs text-[#5B5366] tabular-nums whitespace-nowrap print:px-2 print:py-2">
                            Rp {{ number_format($r->profil->penghasilan_ortu, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3.5 text-center font-mono text-xs tabular-nums whitespace-nowrap print:px-2 print:py-2">
                            {{ $r->profil->jumlah_tanggungan }}
                        </td>
                        <td class="px-4 py-3.5 text-center font-mono text-xs tabular-nums whitespace-nowrap print:px-2 print:py-2">
                            {{ $r->profil->skor_prestasi }}
                        </td>
                        <td class="px-4 py-3.5 text-right font-mono font-extrabold text-sm text-[#3C1950] tabular-nums bg-[#FFFBE0]/65 whitespace-nowrap print:px-2 print:py-2 print:text-xs">
                            {{ number_format($r->total_skor_saw, 4) }}
                        </td>
                        <td class="px-4 py-3.5 text-center bg-[#FFFBE0]/65 whitespace-nowrap print:px-2 print:py-2">
                            @if($r->status_tahap === 'diterima')
                                <span class="inline-flex items-center gap-1 text-xs font-bold text-[#1B7A5E] whitespace-nowrap">
                                    <svg class="size-3.5 shrink-0" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                    Diterima
                                </span>
                            @elseif($r->status_tahap === 'ditolak')
                                <span class="text-xs font-bold text-[#D9381E] whitespace-nowrap">Ditolak</span>
                            @else
                                <span class="inline-flex items-center gap-1 text-xs font-bold whitespace-nowrap {{ $isWinner ? 'text-[#1B7A5E]' : 'text-[#5B5366]' }}">
                                    @if($isWinner)
                                        <svg class="size-3.5 shrink-0" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                    @endif
                                    {{ $isWinner ? 'Masuk Kuota' : 'Cadangan' }}
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="p-10 text-center text-xs text-[#5B5366]">
                            Belum ada data <em>ranking</em> SAW buat program ini.<br>
                            Klik tombol <strong>"Hitung Ulang Skor SAW"</strong> di kanan atas buat mulai hitung.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Rincian Matriks Normalisasi SAW (R_ij & Nilai Terbobot) -->
@if($beasiswaDipilih && $ranking->isNotEmpty())
@php
    $kriteriaOrdered = $beasiswaDipilih->kriteria->sortBy('kode_kriteria')->values();
@endphp
<details data-motion="reveal" class="ws-panel overflow-hidden mb-8 print:mb-0 print:mt-4 print:border-[#0F151D]/20 group">
    <summary class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 cursor-pointer select-none list-none hover:bg-[#FAF7F5]/70 transition">
        <div>
            <h2 class="text-base font-extrabold text-[#0F151D]">Matriks Normalisasi SAW (R<sub>ij</sub>) &amp; Nilai Terbobot</h2>
            <p class="text-xs text-[#5B6573] mt-0.5">
                Rumus: <em>Benefit</em> = X / max(X) · <em>Cost</em> = min(X) / X · Skor Akhir V<sub>i</sub> = &Sigma;(W<sub>j</sub> &times; R<sub>ij</sub>)
            </p>
        </div>
        <span class="inline-flex items-center gap-1.5 text-xs font-bold text-[#243C61] px-3 py-1.5 rounded-lg bg-[#E4EDFF] self-start sm:self-auto whitespace-nowrap print:hidden">
            <span class="group-open:hidden">Buka Matriks R<sub>ij</sub></span>
            <span class="hidden group-open:inline">Tutup Matriks R<sub>ij</sub></span>
        </span>
    </summary>

    <div class="overflow-x-auto border-t border-[#0F151D]/8 print:overflow-visible">
        <table class="w-full text-left border-collapse min-w-[760px] print:min-w-0">
            <thead>
                <tr class="bg-[#FAF7F5] text-[11px] font-mono uppercase tracking-wider text-[#5B6573] border-b border-[#0F151D]/8 print:text-[10px]">
                    <th class="px-4 py-3 text-center whitespace-nowrap"><em>Rank</em></th>
                    <th class="px-4 py-3 whitespace-nowrap">Mahasiswa</th>
                    @foreach($kriteriaOrdered as $crit)
                        <th class="px-4 py-3 text-center whitespace-nowrap">
                            {{ $crit->kode_kriteria }} ({{ (float) $crit->bobot }}%)
                        </th>
                    @endforeach
                    <th class="px-4 py-3 text-right bg-[#E4EDFF] text-[#243C61] whitespace-nowrap">Total V<sub>i</sub></th>
                </tr>
            </thead>
            <tbody class="text-xs divide-y divide-[#0F151D]/6">
                @foreach($ranking as $idx => $r)
                    @php
                        $sawByKode = $r->penilaianSaw->keyBy(fn ($item) => $item->kriteria->kode_kriteria ?? '');
                    @endphp
                    <tr class="hover:bg-[#FAF7F5]/60 transition">
                        <td class="px-4 py-3 text-center font-mono font-bold text-[#5B6573] tabular-nums">
                            {{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="font-bold text-[#0F151D] block">{{ $r->profil->nama_lengkap }}</span>
                            <span class="text-[11px] font-mono text-[#5B6573]">{{ $r->profil->nim }}</span>
                        </td>
                        @foreach($kriteriaOrdered as $crit)
                            @php $detail = $sawByKode->get($crit->kode_kriteria); @endphp
                            <td class="px-4 py-3 text-center font-mono tabular-nums whitespace-nowrap">
                                @if($detail)
                                    <span class="font-bold text-[#0F151D] block">R = {{ number_format($detail->nilai_normalisasi, 4) }}</span>
                                    <span class="text-[10px] text-[#5B6573] block">W&times;R = {{ number_format($detail->nilai_terbobot, 4) }}</span>
                                @else
                                    <span class="text-[#5B6573]">—</span>
                                @endif
                            </td>
                        @endforeach
                        <td class="px-4 py-3 text-right font-mono font-extrabold text-[#243C61] bg-[#E4EDFF]/45 tabular-nums whitespace-nowrap">
                            {{ number_format($r->total_skor_saw, 4) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</details>
@endif
@endsection
