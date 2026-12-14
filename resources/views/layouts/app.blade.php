<!DOCTYPE html>
@php
    $navUser = auth()->user();
    $hasActionFeedback = session()->has('success') || session()->has('error') || $errors->any();
@endphp
<html lang="id" dir="ltr" class="h-full {{ $hasActionFeedback ? 'np-no-enter' : '' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — NutriPlan</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/nutriplan-logo.jpg') }}">
    <script>
        (function () {
            try {
                if (sessionStorage.getItem('np_skip_enter') === '1') {
                    document.documentElement.classList.add('np-no-enter');
                }
            } catch (e) {}
        })();
    </script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-paper text-ink">

<a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[60] focus:px-4 focus:py-2 focus:rounded-lg focus:bg-forest focus:text-white focus:text-sm focus:font-semibold">
    Langsung ke konten utama
</a>

<div class="min-h-full flex">
    {{-- Mobile Backdrop --}}
    <div id="mobile-backdrop" onclick="toggleSidebar(false)" class="fixed inset-0 z-40 bg-ink/40 hidden lg:hidden" aria-hidden="true"></div>

    {{-- Sidebar --}}
    <aside id="app-sidebar" aria-label="Navigasi utama" style="transition-timing-function: var(--ease-drawer);" class="fixed inset-y-0 left-0 z-50 w-64 bg-surface border-r border-line flex flex-col transform -translate-x-full transition-transform duration-300 lg:translate-x-0 lg:static lg:inset-auto">
        {{-- Brand --}}
        <div class="h-16 px-5 flex items-center justify-between border-b border-line">
            <a href="{{ $navUser->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="flex items-center gap-2.5 group">
                <img src="{{ asset('images/nutriplan-logo.jpg') }}" alt="Logo NutriPlan" class="w-11 h-11 object-contain mix-blend-multiply scale-125 shrink-0">
                <span>
                    <span class="font-semibold text-ink tracking-tight block leading-tight">NutriPlan</span>
                    <span class="text-xs text-ink-faint block leading-tight">Jurnal &amp; Rencana Gizi</span>
                </span>
            </a>
            <button type="button" onclick="toggleSidebar(false)" class="lg:hidden min-h-11 min-w-11 flex items-center justify-center rounded-lg text-ink-muted hover:bg-subtle" aria-label="Tutup menu navigasi">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 overflow-y-auto px-3 py-5 space-y-6">
            @if($navUser->isAdmin())
                <div>
                    <p class="px-3 mb-2 np-kicker">Panel Admin</p>
                    <div class="space-y-0.5">
                        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 min-h-11 sm:min-h-10 px-3 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-ink text-white font-semibold' : 'text-ink-muted hover:bg-subtle hover:text-ink' }}">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                            Statistik Admin
                        </a>
                        <a href="{{ route('admin.foods.index') }}" class="flex items-center gap-3 min-h-11 sm:min-h-10 px-3 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.foods.*') ? 'bg-ink text-white font-semibold' : 'text-ink-muted hover:bg-subtle hover:text-ink' }}">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                            Katalog Makanan
                        </a>
                        <a href="{{ route('admin.templates.index') }}" class="flex items-center gap-3 min-h-11 sm:min-h-10 px-3 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.templates.*') ? 'bg-ink text-white font-semibold' : 'text-ink-muted hover:bg-subtle hover:text-ink' }}">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Paket Menu Preset
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 min-h-11 sm:min-h-10 px-3 rounded-lg text-sm font-medium transition {{ request()->routeIs('admin.users.*') ? 'bg-ink text-white font-semibold' : 'text-ink-muted hover:bg-subtle hover:text-ink' }}">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Kelola Pengguna
                        </a>
                    </div>
                </div>
            @else
                <div>
                    <p class="px-3 mb-2 np-kicker">Monitoring Gizi</p>
                    <div class="space-y-0.5">
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 min-h-11 sm:min-h-10 px-3 rounded-lg text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-forest-soft text-forest font-semibold' : 'text-ink-muted hover:bg-subtle hover:text-ink' }}">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            Dashboard
                        </a>
                        <a href="{{ route('meal-logs.index') }}" class="flex items-center gap-3 min-h-11 sm:min-h-10 px-3 rounded-lg text-sm font-medium transition {{ request()->routeIs('meal-logs.*') ? 'bg-forest-soft text-forest font-semibold' : 'text-ink-muted hover:bg-subtle hover:text-ink' }}">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                            Log Makan Harian
                        </a>
                        <a href="{{ route('meal-plans.index') }}" class="flex items-center gap-3 min-h-11 sm:min-h-10 px-3 rounded-lg text-sm font-medium transition {{ request()->routeIs('meal-plans.*') ? 'bg-forest-soft text-forest font-semibold' : 'text-ink-muted hover:bg-subtle hover:text-ink' }}">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Meal Planner
                        </a>
                        <a href="{{ route('recommendations.index') }}" class="flex items-center gap-3 min-h-11 sm:min-h-10 px-3 rounded-lg text-sm font-medium transition {{ request()->routeIs('recommendations.*') ? 'bg-forest-soft text-forest font-semibold' : 'text-ink-muted hover:bg-subtle hover:text-ink' }}">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            Rekomendasi Menu
                        </a>
                        <a href="{{ route('reports.index') }}" class="flex items-center gap-3 min-h-11 sm:min-h-10 px-3 rounded-lg text-sm font-medium transition {{ request()->routeIs('reports.*') ? 'bg-forest-soft text-forest font-semibold' : 'text-ink-muted hover:bg-subtle hover:text-ink' }}">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Laporan &amp; PDF
                        </a>
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 min-h-11 sm:min-h-10 px-3 rounded-lg text-sm font-medium transition {{ request()->routeIs('profile.*') ? 'bg-forest-soft text-forest font-semibold' : 'text-ink-muted hover:bg-subtle hover:text-ink' }}">
                            <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            Target Diet &amp; Profil
                        </a>
                    </div>
                </div>
            @endif
        </nav>

        {{-- Account Footer --}}
        <div class="p-4 border-t border-line bg-subtle/60">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-9 h-9 rounded-lg bg-forest-soft text-forest border border-forest/15 font-semibold text-sm flex items-center justify-center shrink-0">
                    {{ strtoupper(substr($navUser->name, 0, 1)) }}
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-semibold text-ink truncate"><bdi>{{ $navUser->name }}</bdi></p>
                    <div class="flex items-center gap-1.5 mt-0.5">
                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[11px] font-semibold uppercase tracking-[0.04em] {{ $navUser->isAdmin() ? 'bg-ink text-white' : 'bg-forest-soft text-forest' }}">
                            {{ $navUser->role }}
                        </span>
                        <span class="text-xs text-ink-muted truncate">{{ $navUser->isAdmin() ? 'Administrator' : $navUser->goalLabel() }}</span>
                    </div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full min-h-10 inline-flex items-center justify-center gap-2 px-3 rounded-lg text-xs font-semibold text-ink-muted bg-surface border border-line-strong hover:bg-fat-soft hover:text-fat hover:border-fat/30 transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Keluar dari Akun
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Workspace --}}
    <div class="flex-1 flex flex-col min-w-0">
        {{-- Mobile Header --}}
        <header class="lg:hidden sticky top-0 z-30 h-14 bg-surface border-b border-line px-4 flex items-center justify-between">
            <button id="menu-open-btn" type="button" onclick="toggleSidebar(true)" aria-expanded="false" aria-controls="app-sidebar" aria-label="Buka menu navigasi" class="min-h-11 min-w-11 -ml-2 flex items-center justify-center rounded-lg text-ink hover:bg-subtle">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <span class="font-sans font-semibold text-lg text-ink">NutriPlan</span>
            <a href="{{ $navUser->isAdmin() ? route('admin.dashboard') : route('profile.edit') }}" aria-label="{{ $navUser->isAdmin() ? 'Dashboard admin' : 'Profil pengguna' }}" class="w-9 h-9 rounded-lg bg-forest-soft text-forest font-semibold text-xs flex items-center justify-center">
                {{ strtoupper(substr($navUser->name, 0, 1)) }}
            </a>
        </header>

        <main id="main-content" class="flex-1 px-4 py-6 sm:px-6 lg:px-10 lg:py-8 max-w-7xl w-full mx-auto">
            {{-- Flash Notices --}}
            @if(session('success'))
                <div role="status" class="mb-6 rounded-xl bg-forest-soft border border-forest/20 px-4 py-3 text-sm text-forest flex items-center gap-2.5 np-flash">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div role="alert" class="mb-6 rounded-xl bg-fat-soft border border-fat/25 px-4 py-3 text-sm text-fat flex items-center gap-2.5 np-flash">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div role="alert" class="mb-6 rounded-xl bg-fat-soft border border-fat/25 px-4 py-3 text-sm text-fat np-flash">
                    <p class="font-semibold mb-1">Periksa kembali input Anda:</p>
                    <ul class="list-disc list-inside space-y-0.5 text-xs">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script>
    function toggleSidebar(open) {
        const sidebar = document.getElementById('app-sidebar');
        const backdrop = document.getElementById('mobile-backdrop');
        const btn = document.getElementById('menu-open-btn');
        if (open) {
            sidebar.classList.remove('-translate-x-full');
            backdrop.classList.remove('hidden');
            if (btn) btn.setAttribute('aria-expanded', 'true');
        } else {
            sidebar.classList.add('-translate-x-full');
            backdrop.classList.add('hidden');
            if (btn) btn.setAttribute('aria-expanded', 'false');
        }
    }

    (function () {
        // Save scroll position & skip full-page entrance on non-AJAX form submissions
        document.addEventListener('submit', function (event) {
            const form = event.target;
            if (!form || form.classList.contains('js-water-form')) return;
            try {
                sessionStorage.setItem('np_skip_enter', '1');
                sessionStorage.setItem('np_scroll_from', String(Math.round(window.scrollY || 0)));
            } catch (e) {}
        }, true);

        let savedY = 0;
        try {
            savedY = parseInt(sessionStorage.getItem('np_scroll_from') || '0', 10) || 0;
            sessionStorage.removeItem('np_skip_enter');
            sessionStorage.removeItem('np_scroll_from');
        } catch (e) {}

        if (savedY > 24) {
            const reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (reduceMotion) {
                window.scrollTo(0, 0);
                return;
            }

            if ('scrollRestoration' in history) {
                history.scrollRestoration = 'manual';
            }

            // Hold previous scroll position first, then smoothly glide to top
            window.scrollTo(0, savedY);

            let cancelled = false;
            const cancelScroll = () => { cancelled = true; };
            window.addEventListener('wheel', cancelScroll, { passive: true, once: true });
            window.addEventListener('touchstart', cancelScroll, { passive: true, once: true });

            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    const startY = window.scrollY;
                    if (startY <= 0 || cancelled) return;

                    const duration = 560;
                    const startTime = performance.now();

                    function step(now) {
                        if (cancelled) return;
                        const elapsed = now - startTime;
                        const progress = Math.min(1, elapsed / duration);
                        // Smooth ease-out quartic curve
                        const eased = 1 - Math.pow(1 - progress, 4);
                        window.scrollTo(0, Math.round(startY * (1 - eased)));

                        if (progress < 1) {
                            requestAnimationFrame(step);
                        }
                    }

                    requestAnimationFrame(step);
                });
            });
        }
    })();
</script>
@stack('scripts')
</body>
</html>
