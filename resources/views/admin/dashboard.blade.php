@extends('layouts.app')

@section('title', 'Dashboard Admin Kemahasiswaan')

@section('content')
<div data-motion="hero-item" class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-extrabold text-[#0F151D]"><em>Dashboard</em> Kemahasiswaan</h1>
        <p class="text-xs text-[#5B6573] mt-1">Atur program beasiswa, cek kelengkapan berkas pelamar, dan pantau antrean seleksi.</p>
    </div>

    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.beasiswa.index') }}" class="px-4 py-2 ws-btn bg-white border border-[#0F151D]/12 text-[#0F151D] text-xs font-bold hover:bg-[#FAF7F5]">
            Kelola Beasiswa
        </a>
        <a href="{{ route('admin.beasiswa.create') }}" class="ws-btn-primary px-4 py-2 text-xs font-bold inline-flex items-center gap-1.5">
            <svg class="size-3.5" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><line x1="12" x2="12" y1="5" y2="19"/><line x1="5" x2="19" y1="12" y2="12"/></svg>
            <span>Tambah Program</span>
        </a>
        <a href="{{ route('reviewer.dashboard') }}" class="px-4 py-2 ws-btn bg-[#0F151D] hover:bg-[#1B232E] text-white text-xs font-bold">
            Buka Panel <em>Reviewer</em> SAW
        </a>
    </div>
</div>

<!-- 4 Ringkasan Statistik -->
<div data-motion="stagger-grid" class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 mb-6">
    <div data-motion-card class="ws-card p-4 sm:p-5">
        <span class="text-xs font-semibold text-[#5B6573] block mb-1.5">Total Pelamar</span>
        <p class="text-2xl font-extrabold text-[#0F151D] tabular-nums">{{ $totalPelamar }}</p>
        <span class="text-[11px] text-[#237C65] font-medium mt-0.5 inline-block">Data terbaru</span>
    </div>

    <div data-motion-card class="rounded-[14px] p-4 sm:p-5 bg-[#FFEAE3]/65 border border-[#FF7448]/25">
        <span class="text-xs font-semibold text-[#B83209] block mb-1.5">Perlu Dicek</span>
        <p class="text-2xl font-extrabold text-[#F13F07] tabular-nums">{{ $perluVerifikasi }}</p>
        <span class="text-[11px] text-[#B83209] font-medium mt-0.5 block">Berkas masih <em>pending</em></span>
    </div>

    <div data-motion-card class="ws-card p-4 sm:p-5">
        <span class="text-xs font-semibold text-[#5B6573] block mb-1.5">Sudah Terverifikasi</span>
        <p class="text-2xl font-extrabold text-[#237C65] tabular-nums">{{ $terverifikasi }}</p>
        <span class="text-[11px] text-[#5B6573] mt-0.5 block">Siap masuk <em>ranking</em> SAW</span>
    </div>

    <div data-motion-card class="rounded-[14px] p-4 sm:p-5 bg-[#E4EDFF]/70 border border-[#526991]/18">
        <span class="text-xs font-semibold text-[#526991] block mb-1.5">Total Kuota</span>
        <p class="text-2xl font-extrabold text-[#243C61] tabular-nums">{{ $totalKuota }}</p>
        <span class="text-[11px] text-[#243C61] mt-0.5 block">Kursi tersedia</span>
    </div>
</div>

<!-- Antrean Pelamar Panel -->
<div data-motion="reveal" class="ws-panel overflow-hidden mb-8">
    <div class="p-5 border-b border-[#0F151D]/8 space-y-3.5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-extrabold text-[#0F151D]">Antrean Pelamar Beasiswa</h2>
                <p class="text-xs text-[#5B6573] mt-0.5"><em>Filter</em> berdasarkan beasiswa, tahap, atau status IPK biar verifikasi lebih fokus.</p>
            </div>
            @if(($tidakMemenuhiCount ?? 0) > 0)
                <a href="{{ route('admin.dashboard', ['kelayakan' => 'tidak_memenuhi']) }}" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-[#FFEAE3] text-[#B83209] text-xs font-bold hover:opacity-90 transition self-start sm:self-auto">
                    <span>{{ $tidakMemenuhiCount }} pelamar IPK di bawah syarat</span>
                </a>
            @endif
        </div>

        <form action="{{ route('admin.dashboard') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5 items-center">
            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama, NIM, atau no. daftar..."
                class="ws-input px-3 py-2 text-xs font-medium">

            <select name="beasiswa_id" aria-label="Filter program beasiswa" class="ws-input px-3 py-2 text-xs font-semibold">
                <option value="">Semua Program Beasiswa</option>
                @foreach($beasiswas as $b)
                    <option value="{{ $b->id }}" {{ (string) ($beasiswaId ?? '') === (string) $b->id ? 'selected' : '' }}>
                        {{ $b->nama_program }} ({{ $b->pengajuan_count }})
                    </option>
                @endforeach
            </select>

            <select name="status_tahap" aria-label="Filter tahap pendaftaran" class="ws-input px-3 py-2 text-xs font-semibold">
                <option value="semua" {{ ($statusTahap ?? 'semua') === 'semua' ? 'selected' : '' }}>Semua Tahap</option>
                <option value="draft" {{ ($statusTahap ?? '') === 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="submitted" {{ ($statusTahap ?? '') === 'submitted' ? 'selected' : '' }}>Sudah Dikirim</option>
                <option value="verifikasi_berkas" {{ ($statusTahap ?? '') === 'verifikasi_berkas' ? 'selected' : '' }}>Berkas Valid</option>
                <option value="seleksi_saw" {{ ($statusTahap ?? '') === 'seleksi_saw' ? 'selected' : '' }}>Seleksi SAW</option>
                <option value="diterima" {{ ($statusTahap ?? '') === 'diterima' ? 'selected' : '' }}>Diterima</option>
                <option value="ditolak" {{ ($statusTahap ?? '') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>

            <select name="kelayakan" aria-label="Filter kelayakan IPK" class="ws-input px-3 py-2 text-xs font-semibold">
                <option value="semua" {{ ($kelayakan ?? 'semua') === 'semua' ? 'selected' : '' }}>Semua Kelayakan IPK</option>
                <option value="memenuhi" {{ ($kelayakan ?? '') === 'memenuhi' ? 'selected' : '' }}>Memenuhi Syarat IPK</option>
                <option value="tidak_memenuhi" {{ ($kelayakan ?? '') === 'tidak_memenuhi' ? 'selected' : '' }}>IPK Belum Memenuhi</option>
            </select>

            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 px-4 py-2 ws-btn bg-[#0F151D] hover:bg-[#FF7448] text-white text-xs font-bold cursor-pointer">
                    Terapkan
                </button>
                @if(($search ?? '') !== '' || ($beasiswaId ?? '') !== '' || ($statusTahap ?? 'semua') !== 'semua' || ($kelayakan ?? 'semua') !== 'semua')
                    <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 ws-btn bg-[#FAF7F5] border border-[#0F151D]/12 hover:bg-[#E4EDFF] text-[#0F151D] text-xs font-bold">
                        <em>Reset</em>
                    </a>
                @endif
            </div>
        </form>

        @if(!empty($selectedBeasiswa))
            <div class="pt-3 border-t border-[#0F151D]/8 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <p class="text-xs text-[#5B6573]">
                    Program terpilih: <span class="font-bold text-[#0F151D]">{{ $selectedBeasiswa->nama_program }}</span>
                    · Terisi <span class="font-mono font-bold text-[#0F151D] tabular-nums">{{ $selectedBeasiswa->diterima_count ?? 0 }}/{{ $selectedBeasiswa->kuota }}</span> kursi
                    · Min. IPK <span class="font-mono font-bold text-[#0F151D] tabular-nums">{{ number_format($selectedBeasiswa->ipk_minimal, 2) }}</span>
                </p>
                <div class="flex flex-wrap items-center gap-2">
                    <form action="{{ route('admin.beasiswa.approve-kuota', $selectedBeasiswa->id) }}" method="POST"
                        onsubmit="return confirm('Tetapkan pelamar teratas sesuai kuota ({{ $selectedBeasiswa->kuota }} kursi) untuk {{ addslashes($selectedBeasiswa->nama_program) }}?');">
                        @csrf
                        <button type="submit" class="px-3.5 py-2 ws-btn bg-[#237C65] hover:bg-[#1B6350] text-white text-xs font-bold cursor-pointer">
                            Tetapkan <em>Top</em> Kuota
                        </button>
                    </form>
                    <form action="{{ route('admin.beasiswa.tolak-sisa', $selectedBeasiswa->id) }}" method="POST"
                        onsubmit="return confirm('Tetapkan semua sisa kandidat di tahap verifikasi/SAW pada {{ addslashes($selectedBeasiswa->nama_program) }} menjadi tidak lolos?');">
                        @csrf
                        <button type="submit" class="px-3.5 py-2 ws-btn bg-white border border-[#F13F07]/25 hover:bg-[#FFEAE3] text-[#B83209] text-xs font-bold cursor-pointer">
                            Tolak Sisa
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#FAF7F5] text-[11px] font-mono uppercase tracking-wider text-[#5B6573] border-b border-[#0F151D]/8">
                <tr>
                    <th class="px-5 py-3">No. Daftar</th>
                    <th class="px-5 py-3">Mahasiswa</th>
                    <th class="px-5 py-3">Program</th>
                    <th class="px-5 py-3">Berkas &amp; Tahap</th>
                    <th class="px-5 py-3 text-right">Skor SAW</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#0F151D]/6">
                @forelse($pelamars as $p)
                    @php
                        $isEligibleIpk = (float) $p->profil->ipk >= (float) $p->beasiswa->ipk_minimal;
                        $totalBerkas = $p->berkas->count();
                        $validBerkas = $p->berkas->where('status_verifikasi', 'valid')->count();
                        $stDot = [
                            'draft' => ['dot' => 'bg-[#5B6573]', 'text' => 'text-[#5B6573]'],
                            'submitted' => ['dot' => 'bg-[#243C61]', 'text' => 'text-[#243C61]'],
                            'verifikasi_berkas' => ['dot' => 'bg-[#FF7448]', 'text' => 'text-[#B83209]'],
                            'seleksi_saw' => ['dot' => 'bg-[#526991]', 'text' => 'text-[#243C61]'],
                            'diterima' => ['dot' => 'bg-[#237C65]', 'text' => 'text-[#237C65]'],
                            'ditolak' => ['dot' => 'bg-[#F13F07]', 'text' => 'text-[#B83209]'],
                        ][$p->status_tahap] ?? ['dot' => 'bg-[#5B6573]', 'text' => 'text-[#5B6573]'];
                    @endphp
                    <tr class="hover:bg-[#FAF7F5]/60 transition">
                        <td class="px-5 py-3.5 font-mono text-xs font-bold text-[#0F151D]">
                            {{ $p->nomor_pendaftaran }}
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="font-bold text-[#0F151D] block">{{ $p->profil->nama_lengkap }}</span>
                            <span class="text-xs text-[#5B6573] font-mono block">
                                {{ $p->profil->nim }} · {{ $p->profil->prodi }} · IPK {{ number_format($p->profil->ipk, 2) }}
                            </span>
                            @if(!$isEligibleIpk)
                                <span class="inline-block mt-1 text-[10px] font-bold px-2 py-0.5 rounded-md bg-[#FFEAE3] text-[#B83209]">
                                    IPK &lt; Min. {{ number_format($p->beasiswa->ipk_minimal, 2) }}
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-xs font-semibold text-[#0F151D]">
                            {{ $p->beasiswa->nama_program }}
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase {{ $stDot['text'] }}">
                                <span class="size-1.5 rounded-full {{ $stDot['dot'] }}"></span>
                                {{ str_replace('_', ' ', $p->status_tahap) }}
                            </span>
                            <span class="block text-[11px] text-[#5B6573] mt-0.5 font-mono">
                                {{ $validBerkas }}/{{ $totalBerkas }} berkas valid
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right font-mono font-bold text-[#0F151D] tabular-nums">
                            {{ $p->total_skor_saw ? number_format($p->total_skor_saw, 4) : '—' }}
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <a href="{{ route('admin.verifikasi', $p->id) }}" class="inline-block px-3.5 py-1.5 ws-btn bg-[#0F151D] hover:bg-[#FF7448] text-white text-xs font-bold">
                                Cek Berkas
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-10 text-center text-xs text-[#5B6573]">
                            Belum ada data pelamar yang cocok sama <em>filter</em> ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($pelamars->hasPages())
        <div class="p-4 border-t border-[#0F151D]/8">
            {{ $pelamars->links() }}
        </div>
    @endif
</div>
@endsection
