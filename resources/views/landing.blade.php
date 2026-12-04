@extends('layouts.app')

@section('title', 'Portal Beasiswa UNIKA')

@section('content')
<!-- 1. Editorial Hero Section (Nomu-inspired warmth) -->
<section class="pt-6 sm:pt-10 pb-12 text-center relative">
    <div class="max-w-3xl mx-auto">
        <div data-motion="hero-item" class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#F1EBE9] border border-[#0F151D]/8 text-xs font-medium text-[#0F151D] mb-5">
            <span class="size-2 rounded-full bg-[#FF7448]"></span>
            <span>Beasiswa Mahasiswa UNIKA Soegijapranata</span>
        </div>

        <h1 data-motion="hero-item" class="text-4xl sm:text-5xl font-extrabold text-[#0F151D] leading-[1.08] tracking-[-0.03em] text-balance mb-4">
            Cari &amp; daftar beasiswa kampus, <span class="text-[#FF7448]">gak perlu ribet.</span>
        </h1>

        <p data-motion="hero-item" class="text-base text-[#5B6573] max-w-2xl mx-auto leading-relaxed mb-8">
            Semua info beasiswa kampus maupun mitra kumpul di satu tempat. Tinggal <em>upload</em> berkas, pantau <em>progress</em> verifikasi, sampai cek hasil seleksi SAW langsung dari <em>dashboard</em>.
        </p>

        <!-- Prompt-Style Search Pill (Nomu signature) -->
        <form data-motion="hero-item" action="{{ route('landing') }}" method="GET" class="max-w-2xl mx-auto bg-white p-2 rounded-[26px] sm:rounded-full border border-[#0F151D]/10 shadow-[0_16px_40px_-24px_rgba(15,21,29,0.28)] flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
            <div class="flex-1 relative flex items-center">
                <svg class="size-4.5 text-[#5B6573] absolute left-4 pointer-events-none" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="m21 21-4.3-4.3"/>
                </svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama beasiswa atau penyelenggara..." aria-label="Cari beasiswa" class="w-full pl-11 pr-4 py-2.5 rounded-full bg-transparent text-sm text-[#0F151D] placeholder:text-[#5B6573]/70 focus:outline-none">
            </div>

            <div class="sm:border-l sm:border-[#0F151D]/10 sm:pl-2">
                <select name="kategori" aria-label="Filter kategori beasiswa" class="w-full sm:w-auto px-3 py-2.5 rounded-full bg-[#F7F5EE] sm:bg-transparent text-xs font-semibold text-[#0F151D] focus:outline-none cursor-pointer">
                    <option value="">Semua Kategori</option>
                    <option value="Prestasi Akademik" {{ request('kategori') == 'Prestasi Akademik' ? 'selected' : '' }}>Prestasi Akademik</option>
                    <option value="Bantuan Ekonomi" {{ request('kategori') == 'Bantuan Ekonomi' ? 'selected' : '' }}>Bantuan Ekonomi</option>
                    <option value="Eksternal" {{ request('kategori') == 'Eksternal' ? 'selected' : '' }}>Beasiswa Eksternal</option>
                </select>
            </div>

            <button type="submit" data-motion="pill-press" class="nomu-cta-btn px-6 py-2.5 rounded-full text-xs font-bold cursor-pointer shrink-0">
                Cari
            </button>
        </form>

        <!-- Quick Category Chips -->
        <div data-motion="hero-item" class="mt-4 flex flex-wrap items-center justify-center gap-2 text-xs">
            <span class="text-[#5B6573] mr-1">Kategori populer:</span>
            <a href="{{ route('landing', ['kategori' => 'Prestasi Akademik']) }}" class="px-3 py-1 rounded-full bg-white border border-[#0F151D]/8 text-[#0F151D] hover:border-[#FF7448]/50 transition font-medium">Prestasi Akademik</a>
            <a href="{{ route('landing', ['kategori' => 'Bantuan Ekonomi']) }}" class="px-3 py-1 rounded-full bg-white border border-[#0F151D]/8 text-[#0F151D] hover:border-[#FF7448]/50 transition font-medium">Bantuan Ekonomi</a>
            <a href="{{ route('landing', ['kategori' => 'Eksternal']) }}" class="px-3 py-1 rounded-full bg-white border border-[#0F151D]/8 text-[#0F151D] hover:border-[#FF7448]/50 transition font-medium">Mitra Eksternal</a>
        </div>
    </div>
</section>

<!-- 2. Program Beasiswa yang Sedang Buka -->
<section id="daftar-beasiswa" class="mb-16">
    <div data-motion="reveal" class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-7">
        <div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0F151D]">Program yang Sedang Dibuka</h2>
            <p class="text-sm text-[#5B6573] mt-1">Pilih program yang paling cocok sama IPK dan kebutuhanmu.</p>
        </div>
        <div class="flex items-center gap-2">
            @if(request()->filled('search') || request()->filled('kategori'))
                <a href="{{ route('landing') }}" class="px-3.5 py-1.5 rounded-full bg-[#FFEAE3] text-[#B83209] text-xs font-semibold hover:brightness-95 transition">
                    <em>Reset Filter</em>
                </a>
            @endif
            <span class="px-3.5 py-1.5 rounded-full bg-[#E4EDFF] text-[#243C61] text-xs font-mono font-medium tabular-nums">
                {{ $beasiswas->count() }} Program Aktif
            </span>
        </div>
    </div>

    @if($beasiswas->isEmpty())
        <div class="ws-panel p-12 text-center">
            <h3 class="text-base font-bold text-[#0F151D]">Belum ada beasiswa yang cocok</h3>
            <p class="text-sm text-[#5B6573] mt-1">Coba ganti kata kunci atau pilih kategori lain ya.</p>
            <a href="{{ route('landing') }}" class="inline-block mt-5 px-5 py-2 rounded-full bg-[#0F151D] text-white text-xs font-semibold">Lihat Semua Program</a>
        </div>
    @else
        <div data-motion="stagger-grid" class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($beasiswas as $b)
                <article data-motion-card data-motion="card-hover" class="nomu-card nomu-card-interactive p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <span class="px-3 py-1 rounded-full bg-[#F1EBE9] text-[#0F151D] text-[11px] font-semibold">
                                {{ $b->kategori }}
                            </span>
                            <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-[#237C65]">
                                <span class="size-1.5 rounded-full bg-[#237C65]"></span>
                                Buka
                            </span>
                        </div>

                        <h3 class="text-lg font-extrabold text-[#0F151D] leading-snug mb-1.5">
                            {{ $b->nama_program }}
                        </h3>
                        <p class="text-xs font-medium text-[#5B6573] mb-3">
                            {{ $b->penyelenggara }}
                        </p>

                        <p class="text-sm text-[#5B6573] line-clamp-2 leading-relaxed mb-6">
                            {{ $b->deskripsi }}
                        </p>
                    </div>

                    <div>
                        <div class="grid grid-cols-3 gap-2 p-3 rounded-xl bg-[#FFF9F6] border border-[#0F151D]/6 mb-5 text-center">
                            <div>
                                <span class="block text-[10px] font-semibold text-[#5B6573]"><em>Deadline</em></span>
                                <span class="text-xs font-bold text-[#0F151D] font-mono tabular-nums">{{ $b->tgl_tutup->format('d M y') }}</span>
                            </div>
                            <div class="border-x border-[#0F151D]/8">
                                <span class="block text-[10px] font-semibold text-[#5B6573]">Kuota</span>
                                <span class="text-xs font-bold text-[#0F151D] tabular-nums">{{ $b->kuota }} Kursi</span>
                            </div>
                            <div>
                                <span class="block text-[10px] font-semibold text-[#5B6573]">Min. IPK</span>
                                <span class="text-xs font-bold text-[#FF7448] font-mono tabular-nums">{{ number_format($b->ipk_minimal, 2) }}</span>
                            </div>
                        </div>

                        <a href="{{ route('beasiswa.detail', $b->id) }}" data-motion="pill-press" class="w-full py-2.5 rounded-full bg-[#0F151D] hover:bg-[#FF7448] text-white text-xs font-bold flex items-center justify-center gap-2 transition-colors">
                            <span>Cek Syarat &amp; Daftar</span>
                            <svg class="size-3.5" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>

<!-- 3. Cara Kerja Singkat (4 Tahap) -->
<section id="alur-seleksi" data-motion="reveal" class="mb-16">
    <div class="nomu-panel p-4 sm:p-5">
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5" role="tablist" aria-label="Tahapan Pendaftaran SCOLA">
            @php
                $journeySteps = [
                    ['num' => '01', 'title' => 'Pilih Beasiswa', 'desc' => 'Cek syarat IPK minimal, kuota, dan batas waktu tiap program sebelum klik ajukan.'],
                    ['num' => '02', 'title' => 'Lengkapi Profil', 'desc' => 'Isi data akademik serta kondisi ekonomi keluarga untuk perhitungan seleksi SAW.'],
                    ['num' => '03', 'title' => 'Upload Berkas', 'desc' => 'Siapkan KHS, KTM, KK, dan Slip Gaji format PDF/JPG/PNG (maks. 3 MB) lalu submit.'],
                    ['num' => '04', 'title' => 'Cek Hasil SAW', 'desc' => 'Setelah berkas valid, tim akan menghitung ranking SAW dan hasilnya langsung muncul di dashboardmu.'],
                ];
            @endphp

            @foreach($journeySteps as $idx => $step)
                <button type="button"
                    data-journey-step="{{ $step['num'] }}"
                    data-active="{{ $idx === 0 ? 'true' : 'false' }}"
                    class="group text-left p-3.5 rounded-2xl transition cursor-pointer border border-transparent
                           data-[active=true]:bg-[#FFF9F6] data-[active=true]:border-[#FF7448]/25 data-[active=true]:shadow-xs
                           hover:bg-[#FFF9F6]/60">
                    <span class="font-mono text-xs font-bold block mb-1 text-[#5B6573] group-data-[active=true]:text-[#FF7448]">{{ $step['num'] }}</span>
                    <span class="text-xs sm:text-sm font-bold text-[#0F151D] block leading-snug">{{ $step['title'] }}</span>
                    <span class="block h-[2px] mt-2 rounded-full bg-transparent group-data-[active=true]:bg-linear-to-r group-data-[active=true]:from-[#F13F07] group-data-[active=true]:to-[#FF7448]"></span>
                </button>
            @endforeach
        </div>

        <div class="mt-3 p-5 rounded-2xl bg-[#FFF9F6] border border-[#0F151D]/6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            @foreach($journeySteps as $idx => $step)
                <div data-journey-panel="{{ $step['num'] }}" class="{{ $idx === 0 ? '' : 'hidden' }} flex-1">
                    <h3 class="text-base font-bold text-[#0F151D] mb-1">{{ $step['num'] }} · {{ $step['title'] }}</h3>
                    <p class="text-sm text-[#5B6573]">{{ $step['desc'] }}</p>
                </div>
            @endforeach
            <div class="shrink-0">
                @auth
                    <a href="{{ auth()->user()->isMahasiswa() ? route('mahasiswa.dashboard') : route('admin.dashboard') }}" data-motion="pill-press" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#0F151D] text-white text-xs font-semibold hover:bg-[#1B232E] transition">
                        <span>Buka <em>Dashboard</em></span>
                        <svg class="size-3.5" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
                @else
                    <a href="{{ route('register') }}" data-motion="pill-press" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full nomu-cta-btn text-xs font-semibold">
                        <span>Daftar Akun Baru</span>
                        <svg class="size-3.5" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
                @endauth
            </div>
        </div>
    </div>
</section>

<!-- 4. FAQ & Info Kemahasiswaan (Menggantikan tabel perbandingan AI) -->
<section data-motion="reveal" class="mb-8">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="ws-panel p-6 md:col-span-2">
            <h2 class="text-lg font-extrabold text-[#0F151D] mb-4">Yang Sering Ditanyain Mahasiswa</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div class="p-4 rounded-xl bg-[#FAF7F5] border border-[#0F151D]/6">
                    <h3 class="font-bold text-[#0F151D] text-xs mb-1.5">Format berkas apa aja yang diterima?</h3>
                    <p class="text-xs text-[#5B6573] leading-relaxed">Bisa pakai <em>file</em> <strong>PDF</strong>, <strong>JPG</strong>, atau <strong>PNG</strong> (maksimal 3 MB per dokumen). Jadi foto KHS atau <em>scan</em> PDF sama-sama aman.</p>
                </div>
                <div class="p-4 rounded-xl bg-[#FAF7F5] border border-[#0F151D]/6">
                    <h3 class="font-bold text-[#0F151D] text-xs mb-1.5">Skor prestasi di profil kok gak bisa diisi?</h3>
                    <p class="text-xs text-[#5B6573] leading-relaxed">Sengaja dikunci biar adil. Kamu cukup <em>upload</em> sertifikat prestasi, nanti tim <em>reviewer</em> yang kasih nilai sesuai rubrik.</p>
                </div>
                <div class="p-4 rounded-xl bg-[#FAF7F5] border border-[#0F151D]/6">
                    <h3 class="font-bold text-[#0F151D] text-xs mb-1.5">Boleh daftar lebih dari satu beasiswa?</h3>
                    <p class="text-xs text-[#5B6573] leading-relaxed">Boleh banget, selama IPK kamu memenuhi syarat minimal programnya dan masa pendaftarannya masih buka.</p>
                </div>
                <div class="p-4 rounded-xl bg-[#FAF7F5] border border-[#0F151D]/6">
                    <h3 class="font-bold text-[#0F151D] text-xs mb-1.5">Gimana cara tahu kalau berkas ditolak?</h3>
                    <p class="text-xs text-[#5B6573] leading-relaxed">Status per dokumen dan catatan revisi dari Admin langsung tampil di <em>dashboard</em>, jadi kamu bisa <em>upload</em> ulang tanpa nunggu lama.</p>
                </div>
            </div>
        </div>

        <div class="rounded-2xl p-6 bg-[#E4EDFF] border border-[#526991]/15 flex flex-col justify-between">
            <div>
                <h2 class="text-base font-extrabold text-[#0F151D] mb-2">Butuh Bantuan Teknis?</h2>
                <p class="text-xs text-[#243C61] leading-relaxed mb-4">
                    Kalau data IPK atau NIM kamu masih beda sama SIAKAD, atau ada kendala pas <em>upload</em> dokumen, langsung hubungi Layanan Kemahasiswaan UNIKA.
                </p>
                <div class="space-y-1.5 text-xs text-[#243C61]">
                    <p><strong>Gedung Mikael Lt. 2</strong> · Kampus Bendan Duwur</p>
                    <p class="font-mono">kemahasiswaan@unika.ac.id</p>
                </div>
            </div>
            <div class="mt-5 pt-4 border-t border-[#526991]/15">
                <a href="{{ auth()->check() ? (auth()->user()->isMahasiswa() ? route('mahasiswa.dashboard') : route('admin.dashboard')) : route('login') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#243C61] hover:underline">
                    <span>Masuk ke <em>portal</em> sekarang</span>
                    <svg class="size-3.5" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
