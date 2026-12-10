@extends('layouts.app')

@section('title', $beasiswa->nama_program)

@section('content')
<div class="max-w-5xl mx-auto my-4">
    <div data-motion="hero-item" class="mb-8">
        <a href="{{ route('landing') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#5B6573] hover:text-[#FF7448] transition mb-4">
            <svg class="size-3.5" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
            <span>Kembali ke Katalog Beasiswa</span>
        </a>

        @php
            $isOpenProgram = $beasiswa->status === 'buka' && now()->toDateString() <= $beasiswa->tgl_tutup->toDateString();
        @endphp
        <div class="flex flex-wrap items-center gap-2 mb-3">
            @if($isOpenProgram)
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#E5F3EE] text-[#237C65] text-xs font-semibold whitespace-nowrap">
                    <span class="size-1.5 rounded-full bg-[#237C65]"></span>
                    Lagi Buka
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#FFEAE3] text-[#B83209] text-xs font-semibold whitespace-nowrap">
                    <span class="size-1.5 rounded-full bg-[#B83209]"></span>
                    Sudah Tutup
                </span>
            @endif
            <span class="px-3 py-1 rounded-full bg-[#F1EBE9] text-[#0F151D] text-xs font-semibold whitespace-nowrap">
                {{ $beasiswa->kategori }}
            </span>
        </div>

        <h1 class="text-3xl sm:text-4xl font-extrabold text-[#0F151D] leading-tight">{{ $beasiswa->nama_program }}</h1>
        <p class="text-sm text-[#5B6573] mt-2">Penyelenggara: <strong class="text-[#0F151D]">{{ $beasiswa->penyelenggara }}</strong></p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Details -->
        <div class="lg:col-span-2 space-y-5">
            <div data-motion="hero-item" class="ws-panel p-6">
                <h2 class="text-base font-extrabold text-[#0F151D] mb-2.5">Tentang Program Ini</h2>
                <p class="text-sm text-[#5B6573] leading-relaxed">{{ $beasiswa->deskripsi }}</p>
            </div>

            <div data-motion="reveal" class="ws-panel p-6">
                <h2 class="text-base font-extrabold text-[#0F151D] mb-2.5">Syarat &amp; Berkas yang Perlu Disiapkan</h2>
                <div class="text-sm text-[#5B6573] whitespace-pre-line leading-relaxed bg-[#FAF7F5] p-4 rounded-xl border border-[#0F151D]/6">{{ $beasiswa->persyaratan }}</div>
            </div>

            @if($beasiswa->kriteria->isNotEmpty())
                <div data-motion="reveal" class="ws-panel p-6">
                    <h2 class="text-base font-extrabold text-[#0F151D] mb-1">Bobot Penilaian SAW</h2>
                    <p class="text-xs text-[#5B6573] mb-4">Keterangan: <em>benefit</em> berarti nilai makin tinggi makin bagus, sedangkan <em>cost</em> makin kecil makin diprioritaskan.</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($beasiswa->kriteria as $c)
                            <div class="p-4 rounded-xl bg-[#E4EDFF]/55 border border-[#526991]/15 flex justify-between items-center">
                                <div>
                                    <span class="text-[11px] font-mono text-[#526991] block">{{ $c->kode_kriteria }} · <em>{{ $c->sifat }}</em></span>
                                    <span class="font-bold text-sm text-[#0F151D]">{{ $c->nama_kriteria }}</span>
                                </div>
                                <span class="font-mono font-extrabold text-sm text-[#243C61] bg-white px-3 py-1 rounded-lg border border-[#526991]/15 tabular-nums">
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
                <h3 class="text-base font-extrabold text-[#0F151D] mb-4 pb-3 border-b border-[#0F151D]/8">Ringkasan Pendaftaran</h3>

                <div class="space-y-3 text-sm mb-6">
                    <div class="flex justify-between items-center">
                        <span class="text-[#5B6573]"><em>Deadline</em></span>
                        <span class="font-bold text-[#0F151D] font-mono tabular-nums">{{ $beasiswa->tgl_tutup->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-[#5B6573]">Kuota</span>
                        <span class="font-bold text-[#0F151D] tabular-nums">{{ $beasiswa->kuota }} Mahasiswa</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-[#5B6573]">Minimal IPK</span>
                        <span class="font-bold text-[#FF7448] font-mono tabular-nums">{{ number_format($beasiswa->ipk_minimal, 2) }}</span>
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
                                <div class="p-3.5 rounded-xl bg-[#E5F3EE] border border-[#237C65]/15 text-xs text-[#237C65] font-semibold text-center">
                                    Kamu sudah terdaftar (<span class="font-mono">{{ $sudahDaftar->nomor_pendaftaran }}</span>)
                                </div>
                                <a href="{{ route('mahasiswa.berkas', $sudahDaftar->id) }}" class="ws-btn block text-center w-full py-2.5 bg-[#0F151D] hover:bg-[#FF7448] text-white font-bold text-xs">
                                    Lihat <em>Status</em> &amp; Berkas
                                </a>
                            </div>
                        @elseif(!$isOpenProgram)
                            <div class="p-3.5 rounded-xl bg-[#FAF7F5] border border-[#0F151D]/8 text-xs text-[#5B6573] text-center font-semibold">
                                Pendaftaran program ini sudah ditutup.
                            </div>
                        @elseif(!$ipkCukup)
                            <div class="space-y-2.5">
                                <div class="p-3.5 rounded-xl bg-[#FFEAE3] border border-[#FF7448]/20 text-xs text-[#B83209] leading-relaxed">
                                    <strong>IPK belum cukup:</strong> IPK kamu (<span class="font-mono font-bold">{{ number_format((float) ($mhsProfil->ipk ?? 0), 2) }}</span>) masih di bawah batas minimal <strong class="font-mono">{{ number_format((float) $beasiswa->ipk_minimal, 2) }}</strong>.
                                </div>
                                <a href="{{ route('mahasiswa.profil') }}" class="ws-btn block text-center w-full py-2.5 bg-[#FAF7F5] border border-[#0F151D]/12 hover:bg-[#E4EDFF] text-[#0F151D] font-bold text-xs">
                                    <em>Update</em> Data IPK di Profil
                                </a>
                            </div>
                        @else
                            <form action="{{ route('mahasiswa.ajukan', $beasiswa->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="ws-btn-primary w-full py-3 font-bold text-sm cursor-pointer">
                                    Ajukan Beasiswa Ini
                                </button>
                            </form>
                        @endif
                    @else
                        @php
                            $roleLabel = auth()->user()->role;
                        @endphp
                        <div class="p-3.5 rounded-xl bg-[#FAF7F5] border border-[#0F151D]/8 text-xs text-[#5B6573] text-center leading-relaxed">
                            Kamu lagi <em>login</em> pakai <em>role</em> <strong class="text-[#0F151D]">@if($roleLabel === 'reviewer')<em>Reviewer</em>@else{{ ucfirst($roleLabel) }}@endif</strong>. Pendaftaran cuma buat akun Mahasiswa ya.
                        </div>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="ws-btn-primary block text-center w-full py-3 font-bold text-sm">
                        Masuk buat Daftar
                    </a>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
