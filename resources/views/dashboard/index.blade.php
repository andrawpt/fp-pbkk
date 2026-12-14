@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
@php
    $calTarget = max(1, $user->daily_calorie_target);
    $calPct = min(100, round(($totals['calories'] / $calTarget) * 100));
    $calRemaining = round($user->daily_calorie_target - $totals['calories'], 1);

    $proPct = min(100, round(($totals['protein'] / max(1, $user->daily_protein_target)) * 100));
    $carbPct = min(100, round(($totals['carbs'] / max(1, $user->daily_carbs_target)) * 100));
    $fatPct = min(100, round(($totals['fat'] / max(1, $user->daily_fat_target)) * 100));
    $waterPct = min(100, round(($waterToday / max(1, $user->daily_water_target_ml)) * 100));

    $goalBadge = match ($user->goal) {
        'cutting' => 'bg-carbs-soft text-carbs border-carbs/20',
        'bulking' => 'bg-protein-soft text-protein border-protein/20',
        default => 'bg-forest-soft text-forest border-forest/20',
    };
@endphp

{{-- Header --}}
<div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 pb-6 mb-6 border-b border-line np-enter">
    <div>
        <div class="flex items-center gap-2.5 flex-wrap mb-1">
            <span class="np-kicker">{{ \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') }}</span>
            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold border {{ $goalBadge }}">
                {{ $user->goalLabel() }}
            </span>
        </div>
        <h1 class="font-bold text-2xl sm:text-3xl tracking-tight text-ink">
            Halo, <bdi>{{ $user->name }}</bdi>
        </h1>
    </div>

    <div class="flex items-center gap-2.5">
        <form method="GET" action="{{ route('dashboard') }}">
            <label for="dash-date" class="sr-only">Pilih tanggal monitoring</label>
            <input id="dash-date" type="date" name="date" value="{{ $date }}" onchange="this.form.submit()" class="np-input w-auto np-num">
        </form>
        <a href="{{ route('meal-logs.index', ['date' => $date]) }}" class="np-btn-primary whitespace-nowrap">
            + Catat Makan
        </a>
    </div>
</div>

{{-- Primary Nutrition Summary --}}
<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6 np-enter np-delay-1">
    {{-- Kalori --}}
    <div class="np-card p-5">
        <div class="flex items-center justify-between mb-2">
            <span class="np-kicker">Kalori Harian</span>
            <span class="text-xs font-semibold np-num {{ $calRemaining < 0 ? 'text-fat' : 'text-forest' }}">{{ $calPct }}%</span>
        </div>
        <p class="font-bold text-2xl sm:text-3xl tracking-tight text-ink np-num">
            {{ number_format($totals['calories'], 0, ',', '.') }}
            <span class="font-sans text-xs font-medium text-ink-faint">/ {{ number_format($user->daily_calorie_target, 0, ',', '.') }} kcal</span>
        </p>
        <div class="w-full h-2 rounded-full bg-subtle mt-3 overflow-hidden">
            <div class="h-full rounded-full {{ $calRemaining < 0 ? 'bg-fat' : 'bg-forest' }}" style="width: {{ $calPct }}%"></div>
        </div>
        <p class="text-xs text-ink-muted mt-2.5 np-num">
            @if($calRemaining >= 0)
                Sisa <strong class="font-semibold text-ink">{{ number_format($calRemaining, 0, ',', '.') }} kcal</strong> hari ini.
            @else
                Melebihi target <strong class="font-semibold text-fat">{{ number_format(abs($calRemaining), 0, ',', '.') }} kcal</strong>.
            @endif
        </p>
    </div>

    {{-- Protein --}}
    <div class="np-card p-5">
        <div class="flex items-center justify-between mb-2">
            <span class="np-kicker text-protein">Protein</span>
            <span class="text-xs font-semibold text-protein np-num">{{ $proPct }}%</span>
        </div>
        <p class="font-bold text-2xl sm:text-3xl tracking-tight text-ink np-num">
            {{ $totals['protein'] }}g
            <span class="font-sans text-xs font-medium text-ink-faint">/ {{ $user->daily_protein_target }}g</span>
        </p>
        <div class="w-full h-2 rounded-full bg-subtle mt-3 overflow-hidden">
            <div class="h-full rounded-full bg-protein" style="width: {{ $proPct }}%"></div>
        </div>
        <p class="text-xs text-ink-muted mt-2.5 np-num">Sisa {{ max(0, round($user->daily_protein_target - $totals['protein'], 1)) }}g untuk pemulihan otot.</p>
    </div>

    {{-- Karbohidrat --}}
    <div class="np-card p-5">
        <div class="flex items-center justify-between mb-2">
            <span class="np-kicker text-carbs">Karbohidrat</span>
            <span class="text-xs font-semibold text-carbs np-num">{{ $carbPct }}%</span>
        </div>
        <p class="font-bold text-2xl sm:text-3xl tracking-tight text-ink np-num">
            {{ $totals['carbs'] }}g
            <span class="font-sans text-xs font-medium text-ink-faint">/ {{ $user->daily_carbs_target }}g</span>
        </p>
        <div class="w-full h-2 rounded-full bg-subtle mt-3 overflow-hidden">
            <div class="h-full rounded-full bg-carbs" style="width: {{ $carbPct }}%"></div>
        </div>
        <p class="text-xs text-ink-muted mt-2.5 np-num">Serat masuk: <strong class="font-semibold text-ink">{{ $totals['fiber'] }}g</strong>.</p>
    </div>

    {{-- Lemak --}}
    <div class="np-card p-5">
        <div class="flex items-center justify-between mb-2">
            <span class="np-kicker text-fat">Lemak</span>
            <span class="text-xs font-semibold text-fat np-num">{{ $fatPct }}%</span>
        </div>
        <p class="font-bold text-2xl sm:text-3xl tracking-tight text-ink np-num">
            {{ $totals['fat'] }}g
            <span class="font-sans text-xs font-medium text-ink-faint">/ {{ $user->daily_fat_target }}g</span>
        </p>
        <div class="w-full h-2 rounded-full bg-subtle mt-3 overflow-hidden">
            <div class="h-full rounded-full bg-fat" style="width: {{ $fatPct }}%"></div>
        </div>
        <p class="text-xs text-ink-muted mt-2.5 np-num">Sisa {{ max(0, round($user->daily_fat_target - $totals['fat'], 1)) }}g batas lemak harian.</p>
    </div>
</div>

{{-- Middle Grid --}}
<div class="grid lg:grid-cols-12 gap-6 mb-6 np-enter np-delay-2">
    {{-- 7-Day Calorie Trend --}}
    <section class="lg:col-span-8 np-card p-6">
        <div class="flex flex-wrap items-baseline justify-between gap-2 mb-5">
            <div>
                <h2 class="text-lg font-semibold text-ink">Tren Kalori 7 Hari Terakhir</h2>
                <p class="text-xs text-ink-muted np-num">Target harian: {{ number_format($user->daily_calorie_target, 0, ',', '.') }} kcal</p>
            </div>
            <a href="{{ route('reports.index') }}" class="text-xs font-semibold text-forest underline underline-offset-2 hover:text-forest-hover">Buka Laporan &amp; PDF</a>
        </div>

        @php
            $maxCal = max($user->daily_calorie_target, collect($weeklyChart)->max('calories'), 1);
        @endphp

        <div class="grid grid-cols-7 gap-2 sm:gap-4 items-end h-48 pt-4">
            @foreach($weeklyChart as $point)
                @php
                    $barHeight = max(6, round(($point['calories'] / $maxCal) * 100));
                    $isToday = $point['date'] === $date;
                    $over = $point['calories'] > $user->daily_calorie_target;
                @endphp
                <div class="flex flex-col items-center h-full justify-end">
                    <span class="text-xs font-semibold text-ink-muted np-num mb-1.5">{{ $point['calories'] > 0 ? $point['calories'] : '–' }}</span>
                    <div class="w-full max-w-[38px] bg-subtle rounded-t-md h-32 flex items-end overflow-hidden border border-line/60">
                        <div class="w-full rounded-t-md transition-all {{ $over ? 'bg-fat' : ($isToday ? 'bg-forest' : 'bg-forest/55') }}" style="height: {{ $point['calories'] > 0 ? $barHeight : 4 }}%"></div>
                    </div>
                    <span class="text-xs mt-2 np-num {{ $isToday ? 'font-semibold text-forest' : 'text-ink-faint' }}">{{ $point['label'] }}</span>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Hydration & Body Profile --}}
    <div class="lg:col-span-4 space-y-5">
        <section class="np-card p-5" id="water-tracker-card">
            <div class="flex items-center justify-between mb-1.5">
                <h2 class="text-base font-semibold text-ink">Hidrasi Harian</h2>
                <span id="water-pct" class="text-xs font-semibold text-water np-num">{{ $waterPct }}%</span>
            </div>
            <p class="font-bold text-2xl tracking-tight text-ink np-num">
                <span id="water-amount">{{ number_format($waterToday, 0, ',', '.') }}</span>
                <span class="font-sans text-xs font-normal text-ink-faint">/ {{ number_format($user->daily_water_target_ml, 0, ',', '.') }} ml</span>
            </p>
            <div class="w-full h-2 rounded-full bg-subtle mt-2.5 overflow-hidden">
                <div id="water-bar" class="w-full h-full rounded-full bg-water np-progress-fill" style="transform: scaleX({{ $waterPct / 100 }})"></div>
            </div>
            <div class="flex items-center gap-2 mt-4">
                <form method="POST" action="{{ route('water-logs.add') }}" class="flex-1 js-water-form">
                    @csrf
                    <input type="hidden" name="logged_date" value="{{ $date }}">
                    <input type="hidden" name="amount_ml" value="250">
                    <button type="submit" class="w-full min-h-10 px-3 rounded-lg bg-water-soft hover:bg-water/15 active:scale-[0.98] text-water font-semibold text-xs border border-water/20 transition cursor-pointer np-num">+250 ml</button>
                </form>
                <form method="POST" action="{{ route('water-logs.add') }}" class="flex-1 js-water-form">
                    @csrf
                    <input type="hidden" name="logged_date" value="{{ $date }}">
                    <input type="hidden" name="amount_ml" value="500">
                    <button type="submit" class="w-full min-h-10 px-3 rounded-lg bg-water hover:bg-[#0B5560] active:scale-[0.98] text-white font-semibold text-xs transition cursor-pointer np-num">+500 ml</button>
                </form>
                <form id="water-reset-form" method="POST" action="{{ route('water-logs.reset') }}" class="js-water-form {{ $waterToday > 0 ? '' : 'hidden' }}">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="logged_date" value="{{ $date }}">
                    <button type="submit" class="min-h-10 px-2.5 rounded-lg bg-subtle hover:bg-line active:scale-[0.98] text-ink-muted text-xs font-semibold transition cursor-pointer">Reset</button>
                </form>
            </div>
        </section>

        <section class="np-card p-5">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-base font-semibold text-ink">Profil Tubuh</h2>
                <a href="{{ route('profile.edit') }}" class="text-xs font-semibold text-forest underline underline-offset-2">Ubah Target</a>
            </div>
            <dl class="grid grid-cols-2 gap-2.5 text-sm">
                <div class="rounded-lg bg-subtle p-3">
                    <dt class="text-xs text-ink-faint">Berat Saat Ini</dt>
                    <dd class="font-semibold text-ink np-num mt-0.5">{{ $user->weight_kg ? $user->weight_kg.' kg' : '–' }}</dd>
                </div>
                <div class="rounded-lg bg-subtle p-3">
                    <dt class="text-xs text-ink-faint">Target Berat</dt>
                    <dd class="font-semibold text-ink np-num mt-0.5">{{ $user->target_weight_kg ? $user->target_weight_kg.' kg' : '–' }}</dd>
                </div>
                @if($bodyStats)
                    <div class="rounded-lg bg-subtle p-3">
                        <dt class="text-xs text-ink-faint">BMI</dt>
                        <dd class="font-semibold text-ink np-num mt-0.5">{{ $bodyStats['bmi'] }} <span class="text-xs font-normal text-ink-muted block">{{ $bodyStats['bmi_category'] }}</span></dd>
                    </div>
                    <div class="rounded-lg bg-subtle p-3">
                        <dt class="text-xs text-ink-faint">TDEE / BMR</dt>
                        <dd class="font-semibold text-ink np-num mt-0.5">{{ $bodyStats['tdee'] }} <span class="text-xs font-normal text-ink-muted block">BMR {{ $bodyStats['bmr'] }}</span></dd>
                    </div>
                @endif
            </dl>
        </section>
    </div>
</div>

{{-- Bottom Grid --}}
<div class="grid lg:grid-cols-12 gap-6 np-enter np-delay-3">
    {{-- Recommendations --}}
    <section class="lg:col-span-7 np-card p-6">
        <div class="flex items-baseline justify-between gap-2 mb-4">
            <div>
                <h2 class="text-lg font-semibold text-ink">Rekomendasi Menu Hari Ini</h2>
                <p class="text-xs text-ink-muted">Disesuaikan dengan sisa kalori, protein, dan mode {{ $user->goalLabel() }}</p>
            </div>
            <a href="{{ route('recommendations.index') }}" class="text-xs font-semibold text-forest underline underline-offset-2 whitespace-nowrap">Lihat Semua</a>
        </div>

        <div class="grid sm:grid-cols-2 gap-3.5">
            @foreach($recommendations as $rec)
                @php $food = $rec['food']; @endphp
                <article class="rounded-lg border border-line bg-paper/60 p-3.5 hover:border-line-strong transition flex flex-col justify-between">
                    <div class="flex items-start gap-3">
                        <img src="{{ $food->imageUrl() }}" alt="{{ $food->name }}" loading="lazy"
                            class="w-16 h-16 rounded-lg object-cover shrink-0 border border-line bg-subtle">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-start justify-between gap-2">
                                <h3 class="font-semibold text-sm text-ink leading-snug">{{ $food->name }}</h3>
                                <span class="shrink-0 text-xs font-semibold text-forest bg-forest-soft px-2 py-0.5 rounded np-num">{{ round($food->calories) }} kcal</span>
                            </div>
                            <p class="text-xs text-ink-muted mt-1 np-num">{{ $food->serving_size }} · P {{ $food->protein }}g · K {{ $food->carbs }}g · L {{ $food->fat }}g</p>
                            <p class="text-xs text-forest font-medium mt-1.5">{{ $rec['reason'] }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('meal-logs.store') }}" class="mt-3 pt-3 border-t border-line flex items-center gap-2">
                        @csrf
                        <input type="hidden" name="food_id" value="{{ $food->id }}">
                        <input type="hidden" name="logged_date" value="{{ $date }}">
                        <input type="hidden" name="servings" value="1">
                        <select name="meal_type" aria-label="Pilih waktu makan untuk {{ $food->name }}" class="flex-1 min-h-9 rounded-lg border border-line-strong text-xs px-2.5 bg-surface text-ink">
                            @foreach($mealTypes as $key => $label)
                                <option value="{{ $key }}" @selected($key === 'dinner')>{{ $label }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="min-h-9 px-3 rounded-lg bg-forest hover:bg-forest-hover text-white text-xs font-semibold transition cursor-pointer">+ Log</button>
                    </form>
                </article>
            @endforeach
        </div>
    </section>

    {{-- Meal Plan Checklist --}}
    <section class="lg:col-span-5 np-card p-6">
        <div class="flex items-baseline justify-between gap-2 mb-4">
            <div>
                <h2 class="text-lg font-semibold text-ink">Meal Plan Hari Ini</h2>
                <p class="text-xs text-ink-muted np-num">{{ $plansToday->where('is_completed', true)->count() }} dari {{ $plansToday->count() }} menu selesai</p>
            </div>
            <a href="{{ route('meal-plans.index', ['date' => $date]) }}" class="text-xs font-semibold text-forest underline underline-offset-2">Kelola Plan</a>
        </div>

        @if($plansToday->isEmpty())
            <div role="status" class="rounded-lg bg-subtle border border-dashed border-line-strong p-6 text-center">
                <p class="text-sm text-ink-muted mb-3">Belum ada Meal Plan untuk tanggal ini.</p>
                <form method="POST" action="{{ route('meal-plans.auto-generate') }}">
                    @csrf
                    <input type="hidden" name="plan_date" value="{{ $date }}">
                    <button type="submit" class="np-btn-primary text-xs">Auto-Generate Meal Plan</button>
                </form>
            </div>
        @else
            <ul class="divide-y divide-line">
                @foreach($plansToday as $plan)
                    <li class="py-3 flex items-center justify-between gap-3 {{ $plan->is_completed ? 'opacity-65' : '' }}">
                        <div class="flex items-center gap-3 min-w-0">
                            @if($plan->food)
                                <img src="{{ $plan->food->imageUrl() }}" alt="{{ $plan->food->name }}" loading="lazy"
                                    class="w-11 h-11 rounded-lg object-cover shrink-0 border border-line bg-subtle">
                            @endif
                            <div class="min-w-0">
                                <span class="np-kicker block">{{ $plan->mealTypeLabel() }}</span>
                                <p class="text-sm font-semibold text-ink truncate {{ $plan->is_completed ? 'line-through' : '' }}">{{ $plan->food?->name }}</p>
                                <p class="text-xs text-ink-muted np-num">{{ $plan->servings }}x · {{ $plan->totalCalories() }} kcal · P {{ $plan->totalProtein() }}g</p>
                            </div>
                        </div>
                        @if($plan->is_completed)
                            <span class="shrink-0 whitespace-nowrap px-2.5 py-1 rounded bg-forest-soft text-forest text-xs font-semibold">Selesai</span>
                        @else
                            <form method="POST" action="{{ route('meal-plans.complete', $plan) }}" class="shrink-0">
                                @csrf
                                <button type="submit" class="whitespace-nowrap min-h-9 px-3 rounded-lg bg-forest hover:bg-forest-hover text-white text-xs font-semibold transition cursor-pointer">Tandai &amp; Log</button>
                            </form>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.js-water-form').forEach((form) => {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) submitBtn.disabled = true;

            try {
                const formData = new FormData(form);
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: formData,
                });

                if (!response.ok) {
                    form.submit();
                    return;
                }

                const data = await response.json();
                const amountEl = document.getElementById('water-amount');
                const pctEl = document.getElementById('water-pct');
                const barEl = document.getElementById('water-bar');
                const resetForm = document.getElementById('water-reset-form');

                if (amountEl) amountEl.textContent = new Intl.NumberFormat('id-ID').format(data.water_today);
                if (pctEl) pctEl.textContent = data.percent + '%';
                if (barEl) barEl.style.transform = `scaleX(${Math.max(0, Math.min(1, data.percent / 100))})`;
                if (resetForm) resetForm.classList.toggle('hidden', data.water_today <= 0);
            } catch {
                form.submit();
            } finally {
                if (submitBtn) submitBtn.disabled = false;
            }
        });
    });
</script>
@endpush
