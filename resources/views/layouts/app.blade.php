<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SCOLA') — Sistem Informasi Beasiswa UNIKA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <script>
        (function () {
            try {
                if (localStorage.getItem('scola_theme') === 'dark') {
                    document.documentElement.classList.add('dark');
                }
                if (
                    sessionStorage.getItem('scola_page_transition') &&
                    !window.matchMedia('(prefers-reduced-motion: reduce)').matches
                ) {
                    document.documentElement.classList.add('scola-curtain-entering');
                }
            } catch (e) {}
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="nomu-ambient-bg text-[#16121C] min-h-screen flex flex-col selection:bg-[#FFEB55] selection:text-[#3C1950] print:bg-white">

    <!-- 4-Strip Slanted Curtain Wipe Page Transition (Sunburst Yellow + Obsidian Purple) -->
    <div id="scola-curtain-stage" class="print:hidden" aria-hidden="true">
        <div class="scola-curtain-strips">
            <div class="scola-curtain-strip" data-strip="0"></div>
            <div class="scola-curtain-strip" data-strip="1"></div>
            <div class="scola-curtain-strip" data-strip="2"></div>
            <div class="scola-curtain-strip" data-strip="3"></div>
        </div>
        <div id="scola-curtain-badge">
            <div class="flex items-center gap-3.5 px-5 py-3 rounded-xl bg-[#220D30] border-2 border-[#FFEB55] shadow-[5px_5px_0_#FFEB55]">
                <div class="size-10 rounded-lg bg-[#FFEB55] text-[#3C1950] flex items-center justify-center font-display font-extrabold text-lg">
                    S
                </div>
                <div class="text-left">
                    <p id="scola-curtain-label" class="font-display text-sm sm:text-base font-bold tracking-tight text-[#FFEB55]">MEMBUKA HALAMAN</p>
                    <p class="text-[11px] font-mono tracking-wider text-[#FCFBF7]/75">SCOLA · UNIKA SOEGIJAPRANATA</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Scroll Progress Hairline -->
    <div class="fixed top-0 left-0 right-0 h-[3px] z-50 pointer-events-none print:hidden">
        <div data-motion="scroll-progress" class="h-full origin-left bg-linear-to-r from-[#3C1950] via-[#FFEB55] to-[#3C1950]" style="transform: scaleX(0);"></div>
    </div>

    <!-- Floating Swiss Editorial Navbar -->
    <header class="sticky top-3 z-40 px-4 sm:px-6 lg:px-8 pt-2 print:hidden">
        <div class="max-w-6xl mx-auto">
            <nav class="nomu-nav-pill rounded-2xl px-4 sm:px-5 py-2.5 flex items-center justify-between gap-4" aria-label="Navigasi utama">
                <!-- Brand -->
                <a href="{{ route('landing') }}" data-transition-label="BERANDA SCOLA" class="flex items-center gap-2.5 shrink-0 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#3C1950] rounded-xl pr-2">
                    <div class="size-9 rounded-xl bg-[#3C1950] text-[#FFEB55] flex items-center justify-center shadow-[2px_2px_0_#FFEB55]">
                        <svg class="size-4.5" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                            <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                        </svg>
                    </div>
                    <div class="leading-tight">
                        <span class="font-display text-base font-bold tracking-tight text-[#3C1950]">scola<span class="inline-block size-1.5 rounded-full bg-[#FFEB55] border border-[#3C1950] ml-0.5 align-baseline"></span></span>
                        <span class="hidden sm:block text-[10px] font-mono uppercase tracking-wider text-[#5B5366]">UNIKA Soegijapranata</span>
                    </div>
                </a>

                <!-- Center Nav Links (Desktop) -->
                <div class="hidden md:flex items-center gap-1 bg-[#F2EBF7] p-1 rounded-xl border border-[#3C1950]/10">
                    <a href="{{ route('landing') }}" data-transition-label="BERANDA" class="px-4 py-1.5 rounded-lg text-xs font-bold transition {{ request()->routeIs('landing') ? 'bg-[#3C1950] text-[#FFEB55] sc-nav-active' : 'text-[#3C1950] hover:bg-white' }}">
                        Beranda
                    </a>
                    <a href="{{ route('landing') }}#daftar-beasiswa" data-transition-label="CARI BEASISWA" class="px-4 py-1.5 rounded-lg text-xs font-bold text-[#3C1950] hover:bg-white transition">
                        Cari Beasiswa
                    </a>
                    <a href="{{ route('landing') }}#alur-seleksi" data-transition-label="ALUR SELEKSI" class="px-4 py-1.5 rounded-lg text-xs font-bold text-[#3C1950] hover:bg-white transition">
                        Alur Seleksi
                    </a>
                </div>

                <!-- Right Actions -->
                <div class="hidden md:flex items-center gap-2 shrink-0">
                    <!-- Light / Dark Mode Toggle -->
                    <button type="button" data-theme-toggle aria-label="Ubah ke mode gelap" aria-pressed="false" title="Ganti Light / Dark Mode" class="size-9 rounded-xl bg-[#F2EBF7] border border-[#3C1950]/15 text-[#3C1950] hover:bg-[#FFEB55] hover:text-[#3C1950] flex items-center justify-center transition cursor-pointer shrink-0">
                        <svg data-theme-icon="moon" class="size-4" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>
                        </svg>
                        <svg data-theme-icon="sun" class="size-4 hidden" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="4"/>
                            <path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/>
                        </svg>
                    </button>

                    @auth
                        @php
                            $roleBadges = [
                                'admin' => ['bg' => 'bg-[#F2EBF7] text-[#3C1950] border border-[#3C1950]/15', 'label' => 'Admin'],
                                'reviewer' => ['bg' => 'bg-[#FFEB55] text-[#3C1950] border border-[#3C1950]/30', 'label' => 'Reviewer'],
                                'mahasiswa' => ['bg' => 'bg-[#E5F3EE] text-[#1B7A5E] border border-[#1B7A5E]/20', 'label' => 'Mahasiswa'],
                            ];
                            $badge = $roleBadges[auth()->user()->role] ?? ['bg' => 'bg-[#F2EBF7] text-[#3C1950]', 'label' => 'User'];
                            $dashRoute = auth()->user()->isAdmin() ? route('admin.dashboard') : (auth()->user()->isReviewer() ? route('reviewer.dashboard') : route('mahasiswa.dashboard'));
                        @endphp

                        <span class="px-2.5 py-1 text-[11px] font-bold rounded-lg {{ $badge['bg'] }}">
                            @if(auth()->user()->role === 'reviewer')<em>Reviewer</em>@else{{ $badge['label'] }}@endif
                        </span>

                        <a href="{{ $dashRoute }}" data-transition-label="DASHBOARD" data-motion="pill-press" class="ws-btn-obsidian px-4 py-1.5 text-xs font-bold">
                            <em>Dashboard</em>
                        </a>

                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-bold text-[#5B5366] hover:text-[#D9381E] hover:bg-[#FDECE9] transition cursor-pointer" title="Keluar">
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" data-transition-label="MASUK AKUN" class="px-4 py-1.5 rounded-lg text-xs font-bold text-[#3C1950] hover:bg-[#F2EBF7] transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" data-transition-label="DAFTAR AKUN" data-motion="pill-press" class="nomu-cta-btn px-4 py-1.5 rounded-lg text-xs font-extrabold">
                            Daftar Akun
                        </a>
                    @endauth
                </div>

                <!-- Mobile Controls: Theme Toggle + Hamburger -->
                <div class="md:hidden flex items-center gap-2">
                    <button type="button" data-theme-toggle aria-label="Ubah ke mode gelap" aria-pressed="false" class="size-10 rounded-xl bg-[#F2EBF7] border border-[#3C1950]/15 text-[#3C1950] flex items-center justify-center cursor-pointer">
                        <svg data-theme-icon="moon" class="size-4.5" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>
                        </svg>
                        <svg data-theme-icon="sun" class="size-4.5 hidden" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="4"/>
                            <path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/>
                        </svg>
                    </button>

                    <button id="mobile-menu-toggle" type="button" aria-label="Buka menu navigasi" aria-expanded="false" class="size-10 rounded-xl bg-[#3C1950] text-[#FFEB55] flex items-center justify-center cursor-pointer">
                        <svg class="size-5" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="4" x2="20" y1="8" y2="8"/>
                            <line x1="4" x2="20" y1="16" y2="16"/>
                        </svg>
                    </button>
                </div>
            </nav>

            <!-- Mobile Menu Drawer -->
            <div id="mobile-menu-drawer" class="hidden md:hidden mt-2 p-4 rounded-2xl bg-white border-[1.5px] border-[#3C1950]/20 shadow-[4px_4px_0_#3C1950] space-y-2">
                <a href="{{ route('landing') }}" class="block px-4 py-2.5 rounded-xl text-sm font-bold text-[#3C1950] hover:bg-[#F2EBF7]">Beranda</a>
                <a href="{{ route('landing') }}#daftar-beasiswa" class="block px-4 py-2.5 rounded-xl text-sm font-semibold text-[#5B5366] hover:bg-[#F2EBF7]">Cari Beasiswa</a>
                <a href="{{ route('landing') }}#alur-seleksi" class="block px-4 py-2.5 rounded-xl text-sm font-semibold text-[#5B5366] hover:bg-[#F2EBF7]">Alur Seleksi</a>
                <div class="border-t border-[#3C1950]/10 pt-3 flex flex-col gap-2">
                    @auth
                        @php
                            $dashRoute = auth()->user()->isAdmin() ? route('admin.dashboard') : (auth()->user()->isReviewer() ? route('reviewer.dashboard') : route('mahasiswa.dashboard'));
                        @endphp
                        <a href="{{ $dashRoute }}" class="ws-btn-obsidian w-full text-center py-2.5 text-sm font-bold">Buka <em>Dashboard</em></a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full py-2.5 rounded-xl bg-[#FDECE9] text-[#D9381E] text-sm font-bold cursor-pointer">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="w-full text-center py-2.5 rounded-xl bg-[#F2EBF7] text-[#3C1950] text-sm font-bold">Masuk</a>
                        <a href="{{ route('register') }}" class="w-full text-center py-2.5 rounded-xl nomu-cta-btn text-sm font-extrabold">Daftar Akun</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Flash Alerts -->
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mt-5 w-full print:hidden">
        @if(session('success'))
            <div role="status" class="p-4 mb-4 rounded-xl bg-[#E5F3EE] border-[1.5px] border-[#1B7A5E]/30 text-[#145B46] flex items-center gap-3 shadow-[3px_3px_0_rgba(27,122,94,0.16)]">
                <svg class="size-5 shrink-0 text-[#1B7A5E]" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                    <polyline points="22 4 12 14.01 9 11.01"/>
                </svg>
                <p class="text-sm font-semibold">{{ session('success') }}</p>
            </div>
        @endif

        @if(session('error'))
            <div role="alert" class="p-4 mb-4 rounded-xl bg-[#FDECE9] border-[1.5px] border-[#D9381E]/30 text-[#9B2210] flex items-center gap-3 shadow-[3px_3px_0_rgba(217,56,30,0.16)]">
                <svg class="size-5 shrink-0 text-[#D9381E]" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" x2="12" y1="8" y2="12"/>
                    <line x1="12" x2="12.01" y1="16" y2="16"/>
                </svg>
                <p class="text-sm font-semibold">{{ session('error') }}</p>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main class="flex-1 max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 w-full print:max-w-none print:px-0 print:py-0">
        @yield('content')
    </main>

    <!-- Obsidian Purple Editorial Footer with Sunburst Accent Strip -->
    <footer class="bg-[#220D30] text-[#FCFBF7] mt-20 overflow-hidden print:hidden">
        <div class="h-2.5 w-full kinetic-strip"></div>
        <div class="max-w-6xl mx-auto px-6 sm:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 pb-10 border-b border-[#FFEB55]/15">
                <div class="md:col-span-6 space-y-3">
                    <div class="flex items-center gap-2.5">
                        <div class="size-9 rounded-xl bg-[#FFEB55] text-[#3C1950] flex items-center justify-center">
                            <svg class="size-4.5" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                                <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                            </svg>
                        </div>
                        <span class="font-display text-xl font-bold tracking-tight text-[#FFEB55]">scola.</span>
                    </div>
                    <p class="text-sm text-[#FCFBF7]/75 max-w-md leading-relaxed">
                        <em>Portal</em> info dan pendaftaran beasiswa mahasiswa Universitas Katolik Soegijapranata (UNIKA) dengan seleksi <em>ranking</em> pakai metode <span class="text-[#FFEB55] font-semibold"><em>Simple Additive Weighting</em> (SAW)</span>.
                    </p>
                </div>

                <div class="md:col-span-3 space-y-2.5">
                    <p class="text-xs font-mono font-bold uppercase tracking-wider text-[#FFEB55]">Navigasi</p>
                    <ul class="space-y-2 text-sm text-[#FCFBF7]/80">
                        <li><a href="{{ route('landing') }}" class="hover:text-[#FFEB55] transition">Beranda</a></li>
                        <li><a href="{{ route('landing') }}#daftar-beasiswa" class="hover:text-[#FFEB55] transition">Cari Beasiswa</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-[#FFEB55] transition">Masuk Akun</a></li>
                    </ul>
                </div>

                <div class="md:col-span-3 space-y-2.5">
                    <p class="text-xs font-mono font-bold uppercase tracking-wider text-[#FFEB55]">Tim Pengembang</p>
                    <ul class="space-y-1.5 text-xs text-[#FCFBF7]/80">
                        <li>Anachasi Nathaniel B. W. <span class="font-mono text-[#FFEB55]/70">· 24.N2.0002</span></li>
                        <li>Christian Landra W. <span class="font-mono text-[#FFEB55]/70">· 24.N2.0003</span></li>
                        <li>William Wijaya Handoyo <span class="font-mono text-[#FFEB55]/70">· 24.N2.0004</span></li>
                    </ul>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row justify-between items-center gap-3 text-xs text-[#FCFBF7]/55">
                <p>&copy; {{ date('Y') }} SCOLA — UNIKA Soegijapranata. Seluruh hak cipta dilindungi.</p>
                <p class="font-mono text-[#FFEB55]/75">Laravel 12 · Tailwind CSS v4 · Framer Motion</p>
            </div>
        </div>
    </footer>

</body>
</html>
