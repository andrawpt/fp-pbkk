@extends('layouts.app')

@section('title', 'Statistik Admin')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 pb-6 mb-6 border-b border-line np-enter">
    <div>
        <p class="np-kicker text-forest mb-1">Administrasi Sistem</p>
        <h1 class="font-bold text-2xl sm:text-3xl tracking-tight text-ink">Panel Statistik Admin</h1>
        <p class="text-sm text-ink-muted mt-1">Ringkasan katalog makanan, moderasi custom food, paket preset, dan distribusi pengguna.</p>
    </div>
    <div class="flex flex-wrap items-center gap-2.5">
        <a href="{{ route('admin.foods.create') }}" class="np-btn-dark">+ Tambah Makanan</a>
        <a href="{{ route('admin.templates.create') }}" class="np-btn-secondary">+ Buat Paket Preset</a>
    </div>
</div>

{{-- Stat Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6 np-enter np-delay-1">
    <div class="np-card p-5">
        <p class="np-kicker">Katalog Global</p>
        <p class="font-bold text-2xl sm:text-3xl tracking-tight text-ink np-num mt-1">{{ $totalFoods }}</p>
        <p class="text-xs text-ink-muted mt-1 np-num">Menu terverifikasi</p>
    </div>
    <a href="{{ route('admin.foods.index', ['source' => 'custom']) }}" class="np-card-interactive p-5 block">
        <p class="np-kicker text-carbs">Usulan Custom User</p>
        <p class="font-bold text-2xl sm:text-3xl tracking-tight text-ink np-num mt-1">{{ $totalCustomFoods }}</p>
        <p class="text-xs text-carbs font-medium mt-1">Klik untuk review &rarr;</p>
    </a>
    <div class="np-card p-5">
        <p class="np-kicker">Paket Menu Preset</p>
        <p class="font-bold text-2xl sm:text-3xl tracking-tight text-ink np-num mt-1">{{ $totalTemplates }}</p>
        <p class="text-xs text-ink-muted mt-1 np-num">Template aktif untuk user</p>
    </div>
    <div class="np-card p-5">
        <p class="np-kicker">Total Pengguna</p>
        <p class="font-bold text-2xl sm:text-3xl tracking-tight text-ink np-num mt-1">{{ $totalUsers }}</p>
        <p class="text-xs text-ink-muted mt-1 np-num">+ {{ $totalAdmins }} admin · {{ $totalMealLogs }} log</p>
    </div>
</div>

{{-- Goal Distribution & Avg Calorie Target --}}
<section class="np-card p-6 mb-6 np-enter np-delay-2">
    <h2 class="text-base font-semibold text-ink mb-3.5">Distribusi Program &amp; Rata-rata Target Kalori</h2>
    <div class="grid sm:grid-cols-3 gap-4">
        <div class="rounded-lg bg-carbs-soft border border-carbs/20 p-4">
            <p class="text-xs font-semibold text-carbs">Diet / Cutting</p>
            <p class="font-bold text-2xl sm:text-3xl tracking-tight text-ink np-num mt-1">{{ $goalStats['cutting'] }} <span class="font-sans text-xs font-normal text-ink-muted">pengguna</span></p>
            <p class="text-xs text-ink-muted mt-1 np-num">Rata-rata target: {{ $avgCaloriesByGoal['cutting'] > 0 ? number_format($avgCaloriesByGoal['cutting'], 0, ',', '.').' kcal' : '–' }}</p>
        </div>
        <div class="rounded-lg bg-forest-soft border border-forest/20 p-4">
            <p class="text-xs font-semibold text-forest">Maintenance</p>
            <p class="font-bold text-2xl sm:text-3xl tracking-tight text-ink np-num mt-1">{{ $goalStats['maintenance'] }} <span class="font-sans text-xs font-normal text-ink-muted">pengguna</span></p>
            <p class="text-xs text-ink-muted mt-1 np-num">Rata-rata target: {{ $avgCaloriesByGoal['maintenance'] > 0 ? number_format($avgCaloriesByGoal['maintenance'], 0, ',', '.').' kcal' : '–' }}</p>
        </div>
        <div class="rounded-lg bg-protein-soft border border-protein/20 p-4">
            <p class="text-xs font-semibold text-protein">Bulking</p>
            <p class="font-bold text-2xl sm:text-3xl tracking-tight text-ink np-num mt-1">{{ $goalStats['bulking'] }} <span class="font-sans text-xs font-normal text-ink-muted">pengguna</span></p>
            <p class="text-xs text-ink-muted mt-1 np-num">Rata-rata target: {{ $avgCaloriesByGoal['bulking'] > 0 ? number_format($avgCaloriesByGoal['bulking'], 0, ',', '.').' kcal' : '–' }}</p>
        </div>
    </div>
</section>

<div class="grid lg:grid-cols-12 gap-6 np-enter np-delay-3">
    {{-- Katalog Makanan per Kategori --}}
    <section class="lg:col-span-4 np-card p-5">
        <div class="flex items-baseline justify-between mb-3 pb-2.5 border-b border-line">
            <h2 class="text-base font-semibold text-ink">Katalog per Kategori</h2>
            <a href="{{ route('admin.foods.index') }}" class="text-xs font-semibold text-forest underline underline-offset-2">Kelola</a>
        </div>
        @php
            $maxCat = max(1, collect($categoryStats)->max('total'));
        @endphp
        <ul class="space-y-3">
            @foreach($categoryStats as $cat)
                @php $pct = round(($cat['total'] / $maxCat) * 100); @endphp
                <li>
                    <div class="flex items-center justify-between text-xs mb-1">
                        <span class="font-medium text-ink">{{ $cat['label'] }}</span>
                        <span class="font-semibold text-ink-muted np-num">{{ $cat['total'] }} menu</span>
                    </div>
                    <div class="w-full h-2 rounded-full bg-subtle overflow-hidden">
                        <div class="h-full rounded-full bg-forest" style="width: {{ $cat['total'] > 0 ? max(8, $pct) : 0 }}%"></div>
                    </div>
                </li>
            @endforeach
        </ul>
    </section>

    {{-- Makanan Populer --}}
    <section class="lg:col-span-4 np-card p-5">
        <div class="flex items-baseline justify-between mb-3 pb-2.5 border-b border-line">
            <h2 class="text-base font-semibold text-ink">Menu Paling Sering Dicatat</h2>
            <a href="{{ route('admin.foods.index') }}" class="text-xs font-semibold text-forest underline underline-offset-2">Lihat Katalog</a>
        </div>
        <ul class="divide-y divide-line text-sm">
            @forelse($popularFoods as $pf)
                <li class="py-2.5 flex items-center justify-between gap-2">
                    <span class="font-medium text-ink">{{ $pf->food_name }}</span>
                    <span class="text-xs font-semibold text-ink-muted np-num shrink-0">{{ $pf->total_logged }}x · ~{{ round($pf->avg_calories) }} kcal</span>
                </li>
            @empty
                <li class="text-xs text-ink-faint py-4">Belum ada data log makan.</li>
            @endforelse
        </ul>
    </section>

    {{-- Pengguna Terbaru --}}
    <section class="lg:col-span-4 np-card p-5">
        <div class="flex items-baseline justify-between mb-3 pb-2.5 border-b border-line">
            <h2 class="text-base font-semibold text-ink">Pengguna Terbaru</h2>
            <a href="{{ route('admin.users.index') }}" class="text-xs font-semibold text-forest underline underline-offset-2">Kelola Semua</a>
        </div>
        <ul class="divide-y divide-line text-sm">
            @foreach($recentUsers as $u)
                <li class="py-2.5 flex items-center justify-between gap-2">
                    <div class="min-w-0">
                        <p class="font-semibold text-ink truncate"><bdi>{{ $u->name }}</bdi></p>
                        <p class="text-xs text-ink-faint truncate">{{ $u->email }}</p>
                    </div>
                    <div class="text-right shrink-0">
                        <span class="inline-block px-2 py-0.5 rounded text-[11px] font-semibold uppercase tracking-[0.04em] {{ $u->isAdmin() ? 'bg-ink text-white' : 'bg-forest-soft text-forest' }}">{{ $u->role }}</span>
                        <p class="text-xs text-ink-muted mt-0.5">{{ $u->isAdmin() ? 'Admin' : $u->goalLabel() }}</p>
                    </div>
                </li>
            @endforeach
        </ul>
    </section>
</div>
@endsection
