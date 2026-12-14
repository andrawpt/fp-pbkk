<!DOCTYPE html>
<html lang="id" dir="ltr" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'NutriPlan') — Jurnal &amp; Rencana Gizi</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/nutriplan-logo.jpg') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-paper text-ink flex flex-col">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[60] focus:px-4 focus:py-2 focus:rounded-lg focus:bg-forest focus:text-white focus:text-sm focus:font-semibold">
        Langsung ke konten utama
    </a>

    <header class="bg-paper/90 backdrop-blur border-b border-line sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <img src="{{ asset('images/nutriplan-logo.jpg') }}" alt="Logo NutriPlan" class="w-11 h-11 object-contain mix-blend-multiply scale-125 shrink-0">
                <span class="font-semibold text-ink tracking-tight">NutriPlan</span>
            </a>
            <nav aria-label="Navigasi tamu" class="flex items-center gap-2">
                <a href="{{ route('login') }}" class="min-h-11 sm:min-h-10 inline-flex items-center px-3.5 text-sm font-semibold text-ink-muted hover:text-ink transition">Masuk</a>
                <a href="{{ route('register') }}" class="np-btn-primary">Buat Akun</a>
            </nav>
        </div>
    </header>

    <main id="main-content" class="flex-1">
        @yield('content')
    </main>

    <footer class="border-t border-line bg-surface py-6">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-ink-faint">
            <p>&copy; {{ date('Y') }} NutriPlan — Monitoring Pola Makan, Diet, Bulking &amp; Estimasi Gizi.</p>
            <p>Kalkulasi BMR/TDEE berbasis Mifflin–St Jeor · Export PDF via Dompdf</p>
        </div>
    </footer>
</body>
</html>
