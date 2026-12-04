@extends('layouts.app')

@section('title', 'Perangkingan SPK SAW')

@section('content')
<div data-motion="hero-item" class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-[#0F151D]">
            <em>Ranking</em> Seleksi <span class="text-[#FF7448]">SAW</span>
        </h1>
        <p class="text-xs text-[#5B6573] mt-1">Skor dihitung otomatis dari bobot <em>benefit</em> dan <em>cost</em> tiap beasiswa buat kandidat yang memenuhi syarat IPK.</p>
    </div>

    @if($beasiswaDipilih)
        <form action="{{ route('reviewer.hitung.saw', $beasiswaDipilih->id) }}" method="POST">
            @csrf
            <button type="submit" class="ws-btn-primary px-5 py-2.5 text-xs font-bold inline-flex items-center gap-2 cursor-pointer">
                <svg class="size-4" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M8 16H3v5"/></svg>
                <span>Hitung Ulang Skor SAW</span>
            </button>
        </form>
    @endif
</div>

<!-- Pemilih Beasiswa & Filter Kandidat -->
@if($beasiswas->isNotEmpty())
<div data-motion="reveal" class="ws-panel p-5 mb-6">
    <form action="{{ route('reviewer.dashboard') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
        <div class="lg:col-span-2">
            <label for="filter-beasiswa" class="block text-xs font-bold text-[#0F151D] mb-1">Program Beasiswa</label>
            <select id="filter-beasiswa" name="beasiswa_id" onchange="this.form.submit()" class="ws-input px-3 py-2 text-xs font-bold">
                @foreach($beasiswas as $b)
                    <option value="{{ $b->id }}" {{ $beasiswaDipilih && $beasiswaDipilih->id === $b->id ? 'selected' : '' }}>
                        {{ $b->nama_program }} ({{ $b->pengajuan_count }} pelamar · Min IPK {{ number_format($b->ipk_minimal, 2) }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="filter-kelayakan" class="block text-xs font-bold text-[#0F151D] mb-1">Kelayakan IPK</label>
            <select id="filter-kelayakan" name="kelayakan" class="ws-input px-3 py-2 text-xs font-semibold">
                <option value="semua" {{ $kelayakan === 'semua' ? 'selected' : '' }}>Semua Pelamar</option>
                <option value="memenuhi" {{ $kelayakan === 'memenuhi' ? 'selected' : '' }}>Memenuhi Syarat IPK</option>
                <option value="tidak_memenuhi" {{ $kelayakan === 'tidak_memenuhi' ? 'selected' : '' }}>IPK Belum Memenuhi</option>
            </select>
        </div>

        <div>
            <label for="filter-tahap" class="block text-xs font-bold text-[#0F151D] mb-1">Tahap Berkas</label>
            <select id="filter-tahap" name="status_tahap" class="ws-input px-3 py-2 text-xs font-semibold">
                <option value="semua" {{ $statusTahap === 'semua' ? 'selected' : '' }}>Semua Tahap</option>
                <option value="verifikasi_berkas" {{ $statusTahap === 'verifikasi_berkas' ? 'selected' : '' }}>Berkas Valid</option>
                <option value="seleksi_saw" {{ $statusTahap === 'seleksi_saw' ? 'selected' : '' }}>Seleksi SAW</option>
                <option value="submitted" {{ $statusTahap === 'submitted' ? 'selected' : '' }}>Nunggu Verifikasi</option>
                <option value="diterima" {{ $statusTahap === 'diterima' ? 'selected' : '' }}>Diterima</option>
                <option value="ditolak" {{ $statusTahap === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>

        <div class="flex items-end gap-2">
            <div class="flex-1">
                <label for="filter-prodi" class="block text-xs font-bold text-[#0F151D] mb-1">Program Studi</label>
                <select id="filter-prodi" name="prodi" class="ws-input px-3 py-2 text-xs font-semibold">
                    <option value="semua" {{ $prodi === 'semua' ? 'selected' : '' }}>Semua Prodi</option>
                    @foreach($prodiOptions as $prodiOpt)
                        <option value="{{ $prodiOpt }}" {{ $prodi === $prodiOpt ? 'selected' : '' }}>{{ $prodiOpt }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="px-4 py-2 ws-btn bg-[#0F151D] hover:bg-[#FF7448] text-white text-xs font-bold cursor-pointer shrink-0">
                <em>Filter</em>
            </button>
        </div>
    </form>

    @if($beasiswaDipilih)
    <div class="mt-4 pt-3.5 border-t border-[#0F151D]/8 grid grid-cols-2 lg:grid-cols-4 gap-2.5 text-xs">
        <div class="px-3 py-2 rounded-lg bg-[#FAF7F5] border border-[#0F151D]/6 flex items-center justify-between">
            <span class="text-[#5B6573] font-medium">Total Pelamar</span>
            <span class="font-mono font-extrabold text-[#0F151D] tabular-nums">{{ $stats['total'] }}</span>
        </div>
        <div class="px-3 py-2 rounded-lg bg-[#E5F3EE]/60 border border-[#237C65]/15 flex items-center justify-between">
            <span class="text-[#237C65] font-semibold">Siap SAW &amp; Valid</span>
            <span class="font-mono font-extrabold text-[#237C65] tabular-nums">{{ $stats['siap_saw'] }}</span>
        </div>
        <div class="px-3 py-2 rounded-lg bg-[#E4EDFF]/70 border border-[#526991]/15 flex items-center justify-between">
            <span class="text-[#243C61] font-semibold">Belum Verifikasi</span>
            <span class="font-mono font-extrabold text-[#243C61] tabular-nums">{{ $stats['belum_verifikasi'] }}</span>
        </div>
        <div class="px-3 py-2 rounded-lg bg-[#FFEAE3]/75 border border-[#FF7448]/25 flex items-center justify-between">
            <span class="text-[#B83209] font-semibold">IPK &lt; {{ number_format($beasiswaDipilih->ipk_minimal, 2) }}</span>
            <span class="font-mono font-extrabold text-[#B83209] tabular-nums">{{ $stats['tidak_memenuhi_ipk'] }}</span>
        </div>
    </div>
    @endif
</div>
@endif

<!-- Bobot Kriteria SAW -->
@if($beasiswaDipilih && $beasiswaDipilih->kriteria->isNotEmpty())
<div data-motion="reveal" class="ws-panel p-5 mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4 pb-3 border-b border-[#0F151D]/8">
        <div>
            <h2 class="text-sm font-extrabold text-[#0F151D]">Bobot Kriteria: {{ $beasiswaDipilih->nama_program }}</h2>
        </div>
        <span class="px-3 py-1 rounded-md bg-[#E4EDFF] text-[#243C61] text-xs font-mono font-bold tabular-nums self-start sm:self-auto">
            Kuota: {{ $beasiswaDipilih->kuota }} orang
        </span>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
        @foreach($beasiswaDipilih->kriteria as $crit)
            <div class="p-3.5 rounded-xl bg-[#FAF7F5] border border-[#0F151D]/8">
                <div class="flex justify-between items-center mb-1.5">
                    <span class="font-mono text-[11px] font-bold text-[#5B6573]">{{ $crit->kode_kriteria }}</span>
                    <span class="text-[10px] font-bold uppercase italic {{ $crit->sifat === 'benefit' ? 'text-[#237C65]' : 'text-[#B83209]' }}">
                        {{ $crit->sifat }}
                    </span>
                </div>
                <h3 class="text-xs font-bold text-[#0F151D] mb-0.5">{{ $crit->nama_kriteria }}</h3>
                <p class="text-xl font-extrabold text-[#0F151D] font-mono tabular-nums">{{ (float) $crit->bobot }}%</p>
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
<div data-motion="reveal" class="ws-panel p-5 mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4 pb-3 border-b border-[#0F151D]/8">
        <div>
            <h2 class="text-base font-extrabold text-[#0F151D]">Penilaian Skor Prestasi Pelamar (C4 · {{ $c4Weight }}%)</h2>
            <p class="text-xs text-[#5B6573] mt-0.5">Nilai ini cuma bisa diisi Admin/<em>Reviewer</em>. Pilih <em>preset</em> rubrik atau ketik angkanya (0–100).</p>
        </div>
        <span class="text-xs font-mono font-bold text-[#5B6573] self-start sm:self-auto">
            {{ $pelamarList->count() }} pelamar
        </span>
    </div>

    <div class="divide-y divide-[#0F151D]/6">
        @foreach($pelamarList as $pelamar)
            @php
                $sertifikat = $pelamar->berkas->first(fn($b) => str_contains(strtolower($b->nama_dokumen), 'prestasi'));
                $isEligibleIpk = (float) $pelamar->profil->ipk >= $ipkMinimal;
            @endphp
            <div class="py-3.5 first:pt-0 last:pb-0 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-bold text-sm text-[#0F151D]">{{ $pelamar->profil->nama_lengkap }}</span>
                        <span class="text-xs font-mono text-[#5B6573]">{{ $pelamar->profil->nim }} · {{ $pelamar->profil->prodi }} · IPK {{ number_format($pelamar->profil->ipk, 2) }}</span>
                        @if(!$isEligibleIpk)
                            <span class="px-2 py-0.5 rounded-md bg-[#FFEAE3] text-[#B83209] text-[10px] font-bold">IPK &lt; {{ number_format($ipkMinimal, 2) }}</span>
                        @endif
                        @if($sertifikat)
                            <a href="{{ route('berkas.lihat', $sertifikat->id) }}" target="_blank" class="text-xs font-bold text-[#237C65] hover:underline">
                                Lihat Sertifikat &rarr;
                            </a>
                        @else
                            <span class="text-[11px] text-[#5B6573]">Belum <em>upload</em> sertifikat</span>
                        @endif
                    </div>
                    <p class="text-[11px] text-[#5B6573] mt-0.5">
                        Rubrik: 0 (Kosong) · 30 (Fakultas) · 50 (Universitas) · 70 (Regional) · 85 (Nasional) · 100 (Internasional)
                    </p>
                </div>

                <form action="{{ route('reviewer.skor.prestasi', $pelamar->id) }}" method="POST" class="flex flex-wrap items-center gap-2">
                    @csrf
                    @method('PATCH')
                    <select aria-label="Preset tingkat prestasi" onchange="if(this.value !== '') document.getElementById('rev-skor-{{ $pelamar->id }}').value = this.value" class="ws-input !w-auto px-3 py-1.5 text-xs font-semibold">
                        <option value=""><em>Preset</em> rubrik...</option>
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
                    <button type="submit" class="px-3.5 py-1.5 ws-btn bg-[#0F151D] hover:bg-[#FF7448] text-white text-xs font-bold cursor-pointer">
                        Simpan
                    </button>
                </form>
            </div>
        @endforeach
    </div>
</div>
@endif

<!-- Tabel Peringkat Kandidat SAW -->
<div data-motion="reveal" class="ws-panel overflow-hidden mb-8">
    <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-[#0F151D]/8">
        <div>
            <h2 class="text-base font-extrabold text-[#0F151D]"><em>Ranking</em> Kandidat Beasiswa</h2>
            <p class="text-xs text-[#5B6573] mt-0.5">Urutan peringkat dihitung dari total skor SAW (Vi) tertinggi.</p>
        </div>
        <button type="button" onclick="window.print()" class="px-3.5 py-2 ws-btn bg-[#FAF7F5] border border-[#0F151D]/12 hover:bg-[#E4EDFF] text-[#0F151D] text-xs font-bold inline-flex items-center gap-2 cursor-pointer self-start sm:self-auto">
            <svg class="size-3.5" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/></svg>
            <span><em>Print</em> / Simpan PDF</span>
        </button>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[760px]">
            <thead>
                <tr class="bg-[#FAF7F5] text-[11px] font-mono uppercase tracking-wider text-[#5B6573] border-b border-[#0F151D]/8">
                    <th class="px-4 py-3 text-center"><em>Rank</em></th>
                    <th class="px-4 py-3">Mahasiswa</th>
                    <th class="px-4 py-3 text-center">C1 · IPK</th>
                    <th class="px-4 py-3 text-center">C2 · Gaji Ortu</th>
                    <th class="px-4 py-3 text-center">C3 · Tanggungan</th>
                    <th class="px-4 py-3 text-center">C4 · Prestasi</th>
                    <th class="px-4 py-3 text-right bg-[#E4EDFF] text-[#243C61]">Skor SAW (Vi)</th>
                    <th class="px-4 py-3 text-center bg-[#E4EDFF] text-[#243C61]">Rekomendasi</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-[#0F151D]/6">
                @forelse($ranking as $idx => $r)
                    @php
                        $isWinner = ($idx + 1) <= ($beasiswaDipilih->kuota ?? 0);
                        $rowEligibleIpk = $beasiswaDipilih ? ((float) $r->profil->ipk >= (float) $beasiswaDipilih->ipk_minimal) : true;
                    @endphp
                    <tr class="transition hover:bg-[#FAF7F5]/60">
                        <td class="px-4 py-3.5 text-center">
                            @if($idx === 0)
                                <span class="size-7 rounded-lg bg-[#FF7448] text-white font-mono font-extrabold text-xs inline-flex items-center justify-center">01</span>
                            @elseif($idx === 1)
                                <span class="size-7 rounded-lg bg-[#0F151D] text-white font-mono font-extrabold text-xs inline-flex items-center justify-center">02</span>
                            @elseif($idx === 2)
                                <span class="size-7 rounded-lg bg-[#D3E1FF] text-[#243C61] font-mono font-extrabold text-xs inline-flex items-center justify-center">03</span>
                            @else
                                <span class="font-mono font-bold text-[#5B6573] tabular-nums">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="font-bold text-[#0F151D] block">{{ $r->profil->nama_lengkap }}</span>
                            <span class="text-xs font-mono text-[#5B6573] block">{{ $r->profil->nim }} · {{ $r->profil->prodi }}</span>
                            @if(!$rowEligibleIpk)
                                <span class="inline-block mt-1 text-[10px] font-bold px-2 py-0.5 rounded-md bg-[#FFEAE3] text-[#B83209]">
                                    IPK &lt; Min {{ number_format($beasiswaDipilih->ipk_minimal, 2) }}
                                </span>
                            @elseif(in_array($r->status_tahap, ['draft', 'submitted'], true))
                                <span class="inline-block mt-1 text-[10px] font-semibold text-[#5B6573]">
                                    Berkas belum diverifikasi Admin
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-center font-mono text-xs font-semibold tabular-nums">
                            {{ number_format($r->profil->ipk, 2) }}
                        </td>
                        <td class="px-4 py-3.5 text-center font-mono text-xs text-[#5B6573] tabular-nums">
                            Rp {{ number_format($r->profil->penghasilan_ortu, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3.5 text-center font-mono text-xs tabular-nums">
                            {{ $r->profil->jumlah_tanggungan }}
                        </td>
                        <td class="px-4 py-3.5 text-center font-mono text-xs tabular-nums">
                            {{ $r->profil->skor_prestasi }}
                        </td>
                        <td class="px-4 py-3.5 text-right font-mono font-extrabold text-sm text-[#243C61] tabular-nums bg-[#E4EDFF]/45">
                            {{ number_format($r->total_skor_saw, 4) }}
                        </td>
                        <td class="px-4 py-3.5 text-center bg-[#E4EDFF]/45">
                            @if($r->status_tahap === 'diterima')
                                <span class="inline-flex items-center gap-1 text-xs font-bold text-[#237C65]">
                                    <svg class="size-3.5" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                    Diterima
                                </span>
                            @elseif($r->status_tahap === 'ditolak')
                                <span class="text-xs font-bold text-[#B83209]">Ditolak</span>
                            @else
                                <span class="inline-flex items-center gap-1 text-xs font-bold {{ $isWinner ? 'text-[#237C65]' : 'text-[#5B6573]' }}">
                                    @if($isWinner)
                                        <svg class="size-3.5" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                                    @endif
                                    {{ $isWinner ? 'Masuk Kuota' : 'Cadangan' }}
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="p-10 text-center text-xs text-[#5B6573]">
                            Belum ada data <em>ranking</em> SAW buat program ini.<br>
                            Klik tombol <strong>"Hitung Ulang Skor SAW"</strong> di kanan atas buat mulai hitung.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
