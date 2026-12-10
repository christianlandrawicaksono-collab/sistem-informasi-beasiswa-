@extends('layouts.app')

@section('title', 'Portal Beasiswa UNIKA')

@section('content')
<!-- 1. Swiss-Kinetic Editorial Hero Bento (Sunburst Yellow #FFEB55 + Obsidian Purple #3C1950) -->
<section class="pt-2 sm:pt-5 pb-12">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-5">
        <!-- Main Obsidian Editorial Block -->
        <div data-motion="hero-item" class="lg:col-span-8 rounded-[20px] bg-[#3C1950] text-[#FCFBF7] border-[1.5px] border-[#3C1950] p-6 sm:p-8 flex flex-col justify-between relative overflow-hidden shadow-[6px_6px_0_#FFEB55]">
            <div>
                <div class="flex flex-wrap items-center justify-between gap-2 mb-6">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-[#FFEB55] text-[#3C1950] text-xs font-extrabold tracking-tight">
                        <span class="size-2 rounded-full bg-[#3C1950]"></span>
                        Beasiswa Mahasiswa UNIKA Soegijapranata
                    </span>
                    <span class="font-mono text-[11px] uppercase tracking-wider text-[#FFEB55]/80">
                        SPK · Metode SAW
                    </span>
                </div>

                <h1 class="font-display text-3xl sm:text-5xl font-bold leading-[1.05] tracking-[-0.035em] text-balance mb-4">
                    Cari &amp; daftar beasiswa kampus, <span class="text-[#FFEB55]">gak perlu ribet.</span>
                </h1>

                <p class="text-sm sm:text-base text-[#FCFBF7]/80 max-w-2xl leading-relaxed mb-7">
                    Semua info beasiswa kampus maupun mitra kumpul di satu tempat. Tinggal <em>upload</em> berkas, pantau <em>progress</em> verifikasi, sampai cek hasil seleksi SAW langsung dari <em>dashboard</em>.
                </p>
            </div>

            <!-- Search Bar Inside Hero (Origami Selected vs Deselected) -->
            <div>
                <form action="{{ route('landing') }}" method="GET" class="sc-search-origami p-2 flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                    <div class="flex-1 relative flex items-center">
                        <svg class="size-4.5 text-[#3C1950]/70 absolute left-3.5 pointer-events-none" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.3-4.3"/>
                        </svg>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama beasiswa atau penyelenggara..." aria-label="Cari beasiswa" class="w-full pl-10 pr-3 py-2 rounded-xl bg-transparent text-sm text-[#16121C] placeholder:text-[#5B5366]/75 focus:outline-none">
                    </div>

                    <div class="sm:border-l sm:border-[#3C1950]/15 sm:pl-2">
                        <select name="kategori" aria-label="Filter kategori beasiswa" class="w-full sm:w-auto px-3 py-2 rounded-xl bg-[#F2EBF7] sm:bg-transparent text-xs font-bold text-[#3C1950] focus:outline-none cursor-pointer">
                            <option value="">Semua Kategori</option>
                            <option value="Prestasi Akademik" {{ request('kategori') == 'Prestasi Akademik' ? 'selected' : '' }}>Prestasi Akademik</option>
                            <option value="Bantuan Ekonomi" {{ request('kategori') == 'Bantuan Ekonomi' ? 'selected' : '' }}>Bantuan Ekonomi</option>
                            <option value="Eksternal" {{ request('kategori') == 'Eksternal' ? 'selected' : '' }}>Beasiswa Eksternal</option>
                        </select>
                    </div>

                    <button type="submit" data-motion="pill-press" class="ws-btn-primary px-6 py-2.5 text-xs font-extrabold cursor-pointer shrink-0">
                        Cari
                    </button>
                </form>

                <!-- Quick Category Chips -->
                <div class="mt-3.5 flex flex-wrap items-center gap-2 text-xs">
                    <span class="text-[#FCFBF7]/65 mr-0.5">Kategori populer:</span>
                    <a href="{{ route('landing', ['kategori' => 'Prestasi Akademik']) }}" class="px-3 py-1 rounded-lg bg-[#220D30] border border-[#FFEB55]/30 text-[#FFEB55] hover:bg-[#FFEB55] hover:text-[#3C1950] transition font-bold">Prestasi Akademik</a>
                    <a href="{{ route('landing', ['kategori' => 'Bantuan Ekonomi']) }}" class="px-3 py-1 rounded-lg bg-[#220D30] border border-[#FFEB55]/30 text-[#FFEB55] hover:bg-[#FFEB55] hover:text-[#3C1950] transition font-bold">Bantuan Ekonomi</a>
                    <a href="{{ route('landing', ['kategori' => 'Eksternal']) }}" class="px-3 py-1 rounded-lg bg-[#220D30] border border-[#FFEB55]/30 text-[#FFEB55] hover:bg-[#FFEB55] hover:text-[#3C1950] transition font-bold">Mitra Eksternal</a>
                </div>
            </div>
        </div>

        <!-- Side Swiss Bento Tiles -->
        <div data-motion="hero-item" class="lg:col-span-4 flex flex-col gap-4 sm:gap-5">
            <!-- Sunburst Yellow Highlight Tile -->
            <div class="swiss-card-sunburst p-6 flex-1 flex flex-col justify-between">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-mono text-xs font-bold uppercase tracking-wider text-[#3C1950]">Program Aktif</span>
                    <span class="px-2 py-0.5 rounded-md bg-[#3C1950] text-[#FFEB55] font-mono text-[11px] font-bold">LIVE</span>
                </div>

                <div class="my-4">
                    <span class="font-display text-5xl sm:text-6xl font-bold leading-none tabular-nums block text-[#3C1950]">
                        {{ str_pad((string) $beasiswas->count(), 2, '0', STR_PAD_LEFT) }}
                    </span>
                    <p class="text-sm font-extrabold text-[#3C1950] mt-2">
                        Pilihan beasiswa sedang buka pendaftaran
                    </p>
                    <p class="text-xs font-medium text-[#3C1950]/80 mt-1">
                        Total kuota tersedia <strong class="font-mono">{{ $beasiswas->sum('kuota') }}</strong> mahasiswa.
                    </p>
                </div>

                <div class="h-2.5 rounded-full kinetic-strip"></div>
            </div>

            <!-- Crisp White Swiss Graphic Step Tile -->
            <div class="nomu-card p-5 flex items-center justify-between gap-4">
                <div>
                    <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-[#5B5366] block">Seleksi Objektif</span>
                    <h2 class="text-base font-extrabold text-[#3C1950] mt-0.5">4 Tahap Transparan</h2>
                    <p class="text-xs text-[#5B5366] mt-0.5">Bobot <em>benefit</em> &amp; <em>cost</em> terbuka buat semua pendaftar.</p>
                </div>
                <a href="#alur-seleksi" class="shrink-0 size-11 rounded-xl bg-[#F2EBF7] border border-[#3C1950]/20 text-[#3C1950] hover:bg-[#3C1950] hover:text-[#FFEB55] transition flex items-center justify-center font-mono text-xs font-extrabold" aria-label="Lihat alur seleksi">
                    01→
                </a>
            </div>
        </div>
    </div>
</section>

<!-- 2. Program Beasiswa yang Sedang Buka -->
<section id="daftar-beasiswa" class="mb-16">
    <div data-motion="reveal" class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-7">
        <div>
            <span class="font-mono text-[11px] font-bold uppercase tracking-wider text-[#5B5366] block mb-1">Katalog Beasiswa</span>
            <h2 class="font-display text-2xl sm:text-3xl font-bold text-[#3C1950]">Program yang Sedang Dibuka</h2>
            <p class="text-sm text-[#5B5366] mt-1">Pilih program yang paling cocok sama IPK dan kebutuhanmu.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @if(request()->filled('search') || request()->filled('kategori'))
                <a href="{{ route('landing') }}" class="px-3.5 py-1.5 rounded-lg bg-[#FDECE9] border border-[#D9381E]/25 text-[#D9381E] text-xs font-bold hover:brightness-95 transition">
                    <em>Reset Filter</em>
                </a>
            @endif
            <span class="px-3.5 py-1.5 rounded-lg bg-[#F2EBF7] border border-[#3C1950]/15 text-[#3C1950] text-xs font-mono font-bold tabular-nums">
                {{ $beasiswas->count() }} Program Aktif
            </span>
        </div>
    </div>

    @if($beasiswas->isEmpty())
        <div class="ws-panel p-12 text-center">
            <h3 class="text-base font-bold text-[#3C1950]">Belum ada beasiswa yang cocok</h3>
            <p class="text-sm text-[#5B5366] mt-1">Coba ganti kata kunci atau pilih kategori lain ya.</p>
            <a href="{{ route('landing') }}" class="ws-btn-obsidian inline-block mt-5 px-5 py-2.5 text-xs font-bold">Lihat Semua Program</a>
        </div>
    @else
        <div data-motion="stagger-grid" class="grid grid-cols-1 md:grid-cols-3 gap-5">
            @foreach($beasiswas as $idx => $b)
                @php
                    $isDarkAccent = ($idx % 3) === 1;
                @endphp
                <article data-motion-card class="{{ $isDarkAccent ? 'swiss-card-obsidian' : 'nomu-card nomu-card-interactive' }} p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold {{ $isDarkAccent ? 'bg-[#FFEB55] text-[#3C1950]' : 'bg-[#F2EBF7] text-[#3C1950]' }}">
                                {{ $b->kategori }}
                            </span>
                            <span class="inline-flex items-center gap-1.5 text-[11px] font-bold {{ $isDarkAccent ? 'text-[#FFEB55]' : 'text-[#1B7A5E]' }}">
                                <span class="size-1.5 rounded-full {{ $isDarkAccent ? 'bg-[#FFEB55]' : 'bg-[#1B7A5E]' }}"></span>
                                Buka
                            </span>
                        </div>

                        <h3 class="font-display text-lg font-bold leading-snug mb-1.5 {{ $isDarkAccent ? 'text-[#FCFBF7]' : 'text-[#16121C]' }}">
                            {{ $b->nama_program }}
                        </h3>
                        <p class="text-xs font-semibold mb-3 {{ $isDarkAccent ? 'text-[#FFEB55]/85' : 'text-[#5B5366]' }}">
                            {{ $b->penyelenggara }}
                        </p>

                        <p class="text-sm line-clamp-2 leading-relaxed mb-6 {{ $isDarkAccent ? 'text-[#FCFBF7]/75' : 'text-[#5B5366]' }}">
                            {{ $b->deskripsi }}
                        </p>
                    </div>

                    <div>
                        <div class="grid grid-cols-3 gap-2 p-3 rounded-xl mb-5 text-center border {{ $isDarkAccent ? 'bg-[#220D30]/80 border-[#FFEB55]/20' : 'bg-[#FCFBF7] border-[#3C1950]/12' }}">
                            <div>
                                <span class="block text-[10px] font-semibold {{ $isDarkAccent ? 'text-[#FCFBF7]/65' : 'text-[#5B5366]' }}"><em>Deadline</em></span>
                                <span class="text-xs font-bold font-mono tabular-nums {{ $isDarkAccent ? 'text-[#FCFBF7]' : 'text-[#16121C]' }}">{{ $b->tgl_tutup->format('d M y') }}</span>
                            </div>
                            <div class="border-x {{ $isDarkAccent ? 'border-[#FFEB55]/20' : 'border-[#3C1950]/12' }}">
                                <span class="block text-[10px] font-semibold {{ $isDarkAccent ? 'text-[#FCFBF7]/65' : 'text-[#5B5366]' }}">Kuota</span>
                                <span class="text-xs font-bold tabular-nums {{ $isDarkAccent ? 'text-[#FCFBF7]' : 'text-[#16121C]' }}">{{ $b->kuota }} Kursi</span>
                            </div>
                            <div>
                                <span class="block text-[10px] font-semibold {{ $isDarkAccent ? 'text-[#FCFBF7]/65' : 'text-[#5B5366]' }}">Min. IPK</span>
                                <span class="text-xs font-extrabold font-mono tabular-nums {{ $isDarkAccent ? 'text-[#FFEB55]' : 'text-[#3C1950]' }}">{{ number_format($b->ipk_minimal, 2) }}</span>
                            </div>
                        </div>

                        <a href="{{ route('beasiswa.detail', $b->id) }}" data-transition-label="{{ $b->nama_program }}" data-motion="pill-press" class="w-full py-2.5 text-xs font-extrabold flex items-center justify-center gap-2 {{ $isDarkAccent ? 'ws-btn-primary' : 'ws-btn-obsidian' }}">
                            <span>Cek Syarat &amp; Daftar</span>
                            <svg class="size-3.5" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>

<!-- 3. Cara Kerja Singkat (4 Tahap Swiss Editorial) -->
<section id="alur-seleksi" data-motion="reveal" class="mb-16">
    <div class="nomu-panel p-4 sm:p-6">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-4 pb-3 border-b border-[#3C1950]/10">
            <h2 class="font-display text-lg font-bold text-[#3C1950]">Alur Pendaftaran &amp; Seleksi</h2>
            <span class="font-mono text-[11px] font-bold px-2.5 py-0.5 rounded-md bg-[#FFEB55] text-[#3C1950]">01 — 04</span>
        </div>

        <div class="sc-slant-deck" role="tablist" aria-label="Tahapan Pendaftaran SCOLA">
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
                    class="sc-slant-card group text-left p-4 sm:p-5 cursor-pointer">
                    <span class="sc-slant-inner">
                        <span class="flex items-center justify-between gap-2 mb-3">
                            <span class="font-display text-2xl sm:text-3xl font-extrabold leading-none text-[#3C1950]/40 group-data-[active=true]:text-[#FFEB55]">{{ $step['num'] }}</span>
                            <span class="size-2.5 rounded-full bg-[#3C1950]/20 group-data-[active=true]:bg-[#FFEB55]"></span>
                        </span>
                        <span class="text-xs sm:text-sm font-extrabold text-[#16121C] group-data-[active=true]:text-[#FCFBF7] block leading-snug">{{ $step['title'] }}</span>
                        <span class="mt-2 inline-block font-mono text-[10px] font-bold uppercase tracking-wider text-[#5B5366] group-data-[active=true]:text-[#FFEB55]">
                            Tahap {{ $step['num'] }}
                        </span>
                    </span>
                </button>
            @endforeach
        </div>

        <div class="sc-origami-callout mt-5 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            @foreach($journeySteps as $idx => $step)
                <div data-journey-panel="{{ $step['num'] }}" class="{{ $idx === 0 ? '' : 'hidden' }} flex-1">
                    <h3 class="text-base font-extrabold text-[#3C1950] mb-1">{{ $step['num'] }} · {{ $step['title'] }}</h3>
                    <p class="text-sm text-[#5B5366]">{{ $step['desc'] }}</p>
                </div>
            @endforeach
            <div class="shrink-0">
                @auth
                    <a href="{{ auth()->user()->isMahasiswa() ? route('mahasiswa.dashboard') : (auth()->user()->isReviewer() ? route('reviewer.dashboard') : route('admin.dashboard')) }}" data-motion="pill-press" class="ws-btn-obsidian inline-flex items-center gap-2 px-5 py-2.5 text-xs font-bold">
                        <span>Buka <em>Dashboard</em></span>
                        <svg class="size-3.5" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
                @else
                    <a href="{{ route('register') }}" data-motion="pill-press" class="ws-btn-primary inline-flex items-center gap-2 px-5 py-2.5 text-xs font-extrabold">
                        <span>Daftar Akun Baru</span>
                        <svg class="size-3.5" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
                @endauth
            </div>
        </div>
    </div>
</section>

<!-- 4. FAQ & Info Kemahasiswaan -->
<section data-motion="reveal" class="mb-8">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="ws-panel p-6 md:col-span-2">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                <h2 class="font-display text-lg font-bold text-[#3C1950]">Yang Sering Ditanyain Mahasiswa</h2>
                <span class="text-[11px] font-mono font-bold text-[#5B5366]">Klik kotak buat sorot</span>
            </div>
            <div data-selectable-group="faq" class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <button type="button" data-selectable-box data-selected="true" aria-pressed="true" class="sc-origami-frame p-4 text-left cursor-pointer">
                    <h3 class="font-bold text-[#3C1950] text-xs mb-1.5">Format berkas apa aja yang diterima?</h3>
                    <p class="text-xs text-[#5B5366] leading-relaxed">Bisa pakai <em>file</em> <strong>PDF</strong>, <strong>JPG</strong>, atau <strong>PNG</strong> (maksimal 3 MB per dokumen). Jadi foto KHS atau <em>scan</em> PDF sama-sama aman.</p>
                </button>
                <button type="button" data-selectable-box data-selected="false" aria-pressed="false" class="sc-origami-frame p-4 text-left cursor-pointer">
                    <h3 class="font-bold text-[#3C1950] text-xs mb-1.5">Skor prestasi di profil kok gak bisa diisi?</h3>
                    <p class="text-xs text-[#5B5366] leading-relaxed">Sengaja dikunci biar adil. Kamu cukup <em>upload</em> sertifikat prestasi, nanti tim <em>reviewer</em> yang kasih nilai sesuai rubrik.</p>
                </button>
                <button type="button" data-selectable-box data-selected="false" aria-pressed="false" class="sc-origami-frame p-4 text-left cursor-pointer">
                    <h3 class="font-bold text-[#3C1950] text-xs mb-1.5">Boleh daftar lebih dari satu beasiswa?</h3>
                    <p class="text-xs text-[#5B5366] leading-relaxed">Boleh banget, selama IPK kamu memenuhi syarat minimal programnya dan masa pendaftarannya masih buka.</p>
                </button>
                <button type="button" data-selectable-box data-selected="false" aria-pressed="false" class="sc-origami-frame p-4 text-left cursor-pointer">
                    <h3 class="font-bold text-[#3C1950] text-xs mb-1.5">Gimana cara tahu kalau berkas ditolak?</h3>
                    <p class="text-xs text-[#5B5366] leading-relaxed">Status per dokumen dan catatan revisi dari Admin langsung tampil di <em>dashboard</em>, jadi kamu bisa <em>upload</em> ulang tanpa nunggu lama.</p>
                </button>
            </div>
        </div>

        <div class="swiss-card-sunburst p-6 flex flex-col justify-between">
            <div>
                <span class="inline-block px-2.5 py-0.5 rounded-md bg-[#3C1950] text-[#FFEB55] font-mono text-[10px] font-bold uppercase mb-3">Bantuan Kampus</span>
                <h2 class="font-display text-lg font-bold text-[#3C1950] mb-2">Butuh Bantuan Teknis?</h2>
                <p class="text-xs text-[#3C1950]/85 leading-relaxed mb-4">
                    Kalau data IPK atau NIM kamu masih beda sama SIAKAD, atau ada kendala pas <em>upload</em> dokumen, langsung hubungi Layanan Kemahasiswaan UNIKA.
                </p>
                <div class="space-y-1 text-xs text-[#3C1950]">
                    <p><strong>Gedung Mikael Lt. 2</strong> · Kampus Bendan Duwur</p>
                    <p class="font-mono font-bold">kemahasiswaan@unika.ac.id</p>
                </div>
            </div>
            <div class="mt-5 pt-4 border-t border-[#3C1950]/20">
                <a href="{{ auth()->check() ? (auth()->user()->isMahasiswa() ? route('mahasiswa.dashboard') : (auth()->user()->isReviewer() ? route('reviewer.dashboard') : route('admin.dashboard'))) : route('login') }}" class="inline-flex items-center gap-1.5 text-xs font-extrabold text-[#3C1950] hover:underline">
                    <span>Masuk ke <em>portal</em> sekarang</span>
                    <svg class="size-3.5" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
