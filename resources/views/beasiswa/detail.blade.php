@extends('layouts.app')

@section('title', $beasiswa->nama_program)

@section('content')
<div class="max-w-5xl mx-auto my-4">
    @php
        $isOpenProgram = $beasiswa->status === 'buka' && now()->toDateString() <= $beasiswa->tgl_tutup->toDateString();
    @endphp

    <div data-motion="hero-item" class="mb-6">
        <a href="{{ route('landing') }}" data-transition-label="KATALOG BEASISWA" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#3C1950] hover:underline mb-4">
            <svg class="size-3.5" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
            <span>Kembali ke Katalog Beasiswa</span>
        </a>

        <!-- Bold Obsidian Editorial Program Banner -->
        <div class="rounded-[20px] bg-[#3C1950] text-[#FCFBF7] border-[1.5px] border-[#3C1950] p-6 sm:p-8 shadow-[5px_5px_0_#FFEB55]">
            <div class="flex flex-wrap items-center gap-2 mb-3.5">
                @if($isOpenProgram)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-[#FFEB55] text-[#3C1950] text-xs font-extrabold whitespace-nowrap">
                        <span class="size-1.5 rounded-full bg-[#3C1950]"></span>
                        Lagi Buka
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-[#FDECE9] text-[#D9381E] text-xs font-extrabold whitespace-nowrap">
                        <span class="size-1.5 rounded-full bg-[#D9381E]"></span>
                        Sudah Tutup
                    </span>
                @endif
                <span class="px-3 py-1 rounded-lg bg-[#220D30] border border-[#FFEB55]/30 text-[#FFEB55] text-xs font-bold whitespace-nowrap">
                    {{ $beasiswa->kategori }}
                </span>
            </div>

            <h1 class="font-display text-2xl sm:text-4xl font-bold text-[#FCFBF7] leading-tight">{{ $beasiswa->nama_program }}</h1>
            <p class="text-sm text-[#FCFBF7]/80 mt-2">Penyelenggara: <strong class="text-[#FFEB55]">{{ $beasiswa->penyelenggara }}</strong></p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Details -->
        <div class="lg:col-span-2 space-y-5">
            <div data-motion="hero-item" class="ws-panel p-6">
                <h2 class="font-display text-base font-bold text-[#3C1950] mb-2.5">Tentang Program Ini</h2>
                <p class="text-sm text-[#5B5366] leading-relaxed">{{ $beasiswa->deskripsi }}</p>
            </div>

            <div data-motion="reveal" class="ws-panel p-6">
                <h2 class="font-display text-base font-bold text-[#3C1950] mb-2.5">Syarat &amp; Berkas yang Perlu Disiapkan</h2>
                <div class="text-sm text-[#5B5366] whitespace-pre-line leading-relaxed bg-[#FCFBF7] p-4 rounded-xl border border-[#3C1950]/12">{{ $beasiswa->persyaratan }}</div>
            </div>

            @if($beasiswa->kriteria->isNotEmpty())
                <div data-motion="reveal" class="ws-panel p-6">
                    <h2 class="font-display text-base font-bold text-[#3C1950] mb-1">Bobot Penilaian SAW</h2>
                    <p class="text-xs text-[#5B5366] mb-4">Keterangan: <em>benefit</em> berarti nilai makin tinggi makin bagus, sedangkan <em>cost</em> makin kecil makin diprioritaskan.</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($beasiswa->kriteria as $c)
                            <div class="p-4 rounded-xl bg-[#F2EBF7]/75 border border-[#3C1950]/15 flex justify-between items-center gap-3">
                                <div>
                                    <span class="text-[11px] font-mono font-bold block {{ $c->sifat === 'cost' ? 'text-[#D9381E]' : 'text-[#3C1950]/70' }}">{{ $c->kode_kriteria }} · <em>{{ $c->sifat }}</em></span>
                                    <span class="font-bold text-sm text-[#16121C]">{{ $c->nama_kriteria }}</span>
                                </div>
                                <span class="font-mono font-extrabold text-sm text-[#3C1950] bg-[#FFEB55] px-3 py-1 rounded-lg border border-[#3C1950] tabular-nums whitespace-nowrap">
                                    {{ (float) $c->bobot }}%
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar CTA Card -->
        <div class="lg:col-span-1">
            <div data-motion="hero-item" class="ws-panel p-6 sticky top-24">
                <h3 class="font-display text-base font-bold text-[#3C1950] mb-4 pb-3 border-b border-[#3C1950]/12">Ringkasan Pendaftaran</h3>

                <div class="space-y-3 text-sm mb-6">
                    <div class="flex justify-between items-center">
                        <span class="text-[#5B5366]"><em>Deadline</em></span>
                        <span class="font-bold text-[#16121C] font-mono tabular-nums">{{ $beasiswa->tgl_tutup->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-[#5B5366]">Kuota</span>
                        <span class="font-bold text-[#16121C] tabular-nums">{{ $beasiswa->kuota }} Mahasiswa</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-[#5B5366]">Minimal IPK</span>
                        <span class="font-extrabold text-[#3C1950] bg-[#FFEB55] border border-[#3C1950]/30 px-2 py-0.5 rounded-md font-mono tabular-nums">{{ number_format($beasiswa->ipk_minimal, 2) }}</span>
                    </div>
                </div>

                @auth
                    @if(auth()->user()->isMahasiswa())
                        @php
                            $mhsProfil = auth()->user()->profilMahasiswa;
                            $sudahDaftar = $mhsProfil
                                ? $mhsProfil->pengajuan()->where('beasiswa_id', $beasiswa->id)->first()
                                : null;
                            $ipkCukup = $mhsProfil && (float) $mhsProfil->ipk >= (float) $beasiswa->ipk_minimal;
                        @endphp

                        @if($sudahDaftar)
                            <div class="space-y-2.5">
                                <div class="p-3.5 rounded-xl bg-[#E5F3EE] border border-[#1B7A5E]/20 text-xs text-[#1B7A5E] font-semibold text-center">
                                    Kamu sudah terdaftar (<span class="font-mono">{{ $sudahDaftar->nomor_pendaftaran }}</span>)
                                </div>
                                <a href="{{ route('mahasiswa.berkas', $sudahDaftar->id) }}" class="ws-btn-obsidian block text-center w-full py-2.5 font-bold text-xs">
                                    Lihat <em>Status</em> &amp; Berkas
                                </a>
                            </div>
                        @elseif(!$isOpenProgram)
                            <div class="p-3.5 rounded-xl bg-[#F2EBF7] border border-[#3C1950]/12 text-xs text-[#5B5366] text-center font-semibold">
                                Pendaftaran program ini sudah ditutup.
                            </div>
                        @elseif(!$ipkCukup)
                            <div class="space-y-2.5">
                                <div class="p-3.5 rounded-xl bg-[#FDECE9] border border-[#D9381E]/25 text-xs text-[#9B2210] leading-relaxed">
                                    <strong>IPK belum cukup:</strong> IPK kamu (<span class="font-mono font-bold">{{ number_format((float) ($mhsProfil->ipk ?? 0), 2) }}</span>) masih di bawah batas minimal <strong class="font-mono">{{ number_format((float) $beasiswa->ipk_minimal, 2) }}</strong>.
                                </div>
                                <a href="{{ route('mahasiswa.profil') }}" class="ws-btn block text-center w-full py-2.5 bg-[#F2EBF7] border border-[#3C1950]/18 hover:bg-[#FFEB55] text-[#3C1950] font-bold text-xs">
                                    <em>Update</em> Data IPK di Profil
                                </a>
                            </div>
                        @else
                            <form action="{{ route('mahasiswa.ajukan', $beasiswa->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="ws-btn-primary w-full py-3 font-extrabold text-sm cursor-pointer">
                                    Ajukan Beasiswa Ini
                                </button>
                            </form>
                        @endif
                    @else
                        @php
                            $roleLabel = auth()->user()->role;
                        @endphp
                        <div class="p-3.5 rounded-xl bg-[#F2EBF7] border border-[#3C1950]/12 text-xs text-[#5B5366] text-center leading-relaxed">
                            Kamu lagi <em>login</em> pakai <em>role</em> <strong class="text-[#3C1950]">@if($roleLabel === 'reviewer')<em>Reviewer</em>@else{{ ucfirst($roleLabel) }}@endif</strong>. Pendaftaran cuma buat akun Mahasiswa ya.
                        </div>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="ws-btn-primary block text-center w-full py-3 font-extrabold text-sm">
                        Masuk buat Daftar
                    </a>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
