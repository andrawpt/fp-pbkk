@extends('layouts.app')

@section('title', 'Meal Planner')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 pb-6 mb-6 border-b border-line np-enter">
    <div>
        <p class="np-kicker text-forest mb-1">Perencanaan Menu</p>
        <h1 class="font-bold text-2xl sm:text-3xl tracking-tight text-ink">Meal Planner</h1>
        <p class="text-sm text-ink-muted mt-1">Susun jadwal makan harian atau generate otomatis sesuai mode {{ $user->goalLabel() }}.</p>
    </div>
    <div class="flex flex-wrap items-center gap-2.5">
        <form method="GET" action="{{ route('meal-plans.index') }}">
            <label for="mp-date" class="sr-only">Pilih tanggal rencana makan</label>
            <input id="mp-date" type="date" name="date" value="{{ $date }}" onchange="this.form.submit()" class="np-input w-auto np-num">
        </form>
        <form method="POST" action="{{ route('meal-plans.auto-generate') }}" onsubmit="return confirm('Generate ulang Meal Plan untuk tanggal {{ $date }}? Rencana lama pada tanggal ini akan diganti.')">
            @csrf
            <input type="hidden" name="plan_date" value="{{ $date }}">
            <button type="submit" class="np-btn-primary">Auto-Generate Menu</button>
        </form>
    </div>
</div>

{{-- Planned Nutrition Summary --}}
<div class="grid grid-cols-2 sm:grid-cols-4 gap-3.5 mb-6 np-enter np-delay-1">
    <div class="np-card p-4">
        <p class="np-kicker">Rencana Kalori</p>
        <p class="font-bold text-2xl tracking-tight text-ink np-num mt-0.5">{{ number_format($plannedTotals['calories'], 0, ',', '.') }} <span class="font-sans text-xs font-normal text-ink-faint">/ {{ $user->daily_calorie_target }} kcal</span></p>
    </div>
    <div class="np-card p-4">
        <p class="np-kicker text-protein">Protein</p>
        <p class="font-bold text-2xl tracking-tight text-ink np-num mt-0.5">{{ $plannedTotals['protein'] }}g <span class="font-sans text-xs font-normal text-ink-faint">/ {{ $user->daily_protein_target }}g</span></p>
    </div>
    <div class="np-card p-4">
        <p class="np-kicker text-carbs">Karbohidrat</p>
        <p class="font-bold text-2xl tracking-tight text-ink np-num mt-0.5">{{ $plannedTotals['carbs'] }}g <span class="font-sans text-xs font-normal text-ink-faint">/ {{ $user->daily_carbs_target }}g</span></p>
    </div>
    <div class="np-card p-4">
        <p class="np-kicker text-fat">Lemak</p>
        <p class="font-bold text-2xl tracking-tight text-ink np-num mt-0.5">{{ $plannedTotals['fat'] }}g <span class="font-sans text-xs font-normal text-ink-faint">/ {{ $user->daily_fat_target }}g</span></p>
    </div>
</div>

<div class="grid lg:grid-cols-12 gap-6 np-enter np-delay-2">
    {{-- Add Manual Plan Item & Preset Templates --}}
    <div class="lg:col-span-4 space-y-6 h-fit">
        @if($templates->isNotEmpty())
            <section class="np-card overflow-hidden">
                <div class="px-5 py-4 border-b border-line">
                    <h2 class="text-base font-semibold text-ink">Paket Menu Preset</h2>
                    <p class="text-xs text-ink-muted mt-0.5">Template menu harian siap pakai yang dikurasi admin.</p>
                </div>
                <ul class="divide-y divide-line">
                    @foreach($templates as $tpl)
                        <li class="p-4">
                            <div class="flex items-baseline justify-between gap-2 mb-1">
                                <span class="np-kicker {{ $tpl->goal === $user->goal ? 'text-forest' : '' }}">
                                    {{ $tpl->goalLabel() }}@if($tpl->goal === $user->goal) · Rekomendasi @endif
                                </span>
                                <span class="font-bold text-lg tracking-tight text-ink np-num">{{ number_format($tpl->totalCalories(), 0, ',', '.') }} <span class="font-sans text-xs font-normal text-ink-faint">kcal</span></span>
                            </div>
                            <p class="font-semibold text-sm text-ink">{{ $tpl->name }}</p>
                            <p class="text-xs text-ink-muted np-num mt-1">P {{ $tpl->totalProtein() }}g · K {{ $tpl->totalCarbs() }}g · L {{ $tpl->totalFat() }}g · {{ $tpl->items->count() }} menu</p>
                            <form method="POST" action="{{ route('meal-plans.apply-template', $tpl) }}" class="mt-3" onsubmit="return confirm('Terapkan paket {{ $tpl->name }} ke tanggal {{ $date }}?')">
                                @csrf
                                <input type="hidden" name="plan_date" value="{{ $date }}">
                                <button type="submit" class="w-full min-h-9 rounded-lg bg-forest-soft hover:bg-forest text-forest hover:text-white border border-forest/20 text-xs font-semibold transition cursor-pointer">
                                    Terapkan Paket Ini
                                </button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        <section class="np-card p-5">
            <h2 class="text-base font-semibold text-ink mb-4">Tambah Menu Manual</h2>
        <form method="POST" action="{{ route('meal-plans.store') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="plan_date" value="{{ $date }}">

            <div>
                <label for="mp-type" class="np-label">Waktu Makan</label>
                <select id="mp-type" name="meal_type" required class="np-input">
                    @foreach($mealTypes as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="mp-food" class="np-label">Pilih Makanan</label>
                <select id="mp-food" name="food_id" required class="np-input">
                    <option value="">— Pilih dari katalog —</option>
                    @foreach($foods as $food)
                        <option value="{{ $food->id }}">{{ $food->name }} ({{ round($food->calories) }} kcal)</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="mp-servings" class="np-label">Jumlah Porsi</label>
                <input id="mp-servings" type="number" step="0.25" min="0.25" max="20" name="servings" value="1" required class="np-input np-num">
            </div>

            <div>
                <label for="mp-notes" class="np-label">Catatan (Opsional)</label>
                <input id="mp-notes" type="text" name="notes" placeholder="Contoh: meal prep malam" class="np-input">
            </div>

            <button type="submit" class="np-btn-dark w-full">+ Tambah ke Meal Plan</button>
        </form>
        </section>
    </div>

    {{-- Grouped Plan List --}}
    <div class="lg:col-span-8 space-y-4">
        @foreach($mealTypes as $typeKey => $typeLabel)
            @php $items = $plansByMeal->get($typeKey, collect()); @endphp
            <section class="np-card p-5">
                <div class="flex items-baseline justify-between mb-3 pb-2.5 border-b border-line">
                    <h2 class="text-base font-semibold text-ink">{{ $typeLabel }}</h2>
                    <span class="text-xs font-semibold text-ink-muted np-num">
                        {{ round($items->sum(fn ($p) => $p->totalCalories())) }} kcal
                    </span>
                </div>

                @if($items->isEmpty())
                    <p class="text-xs text-ink-faint py-2">Belum ada menu direncanakan untuk {{ strtolower($typeLabel) }}.</p>
                @else
                    <ul class="divide-y divide-line">
                        @foreach($items as $plan)
                            <li class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    @if($plan->food)
                                        <img src="{{ $plan->food->imageUrl() }}" alt="{{ $plan->food->name }}" loading="lazy"
                                            class="w-12 h-12 rounded-lg object-cover shrink-0 border border-line bg-subtle">
                                    @endif
                                    <div class="min-w-0">
                                        <p class="font-semibold text-sm {{ $plan->is_completed ? 'line-through text-ink-faint' : 'text-ink' }}">
                                            {{ $plan->food?->name }}
                                        </p>
                                        <p class="text-xs text-ink-muted np-num mt-0.5">
                                            {{ $plan->servings }}x ({{ $plan->food?->serving_size }}) ·
                                            <strong class="font-semibold text-ink">{{ $plan->totalCalories() }} kcal</strong> ·
                                            P {{ $plan->totalProtein() }}g · K {{ $plan->totalCarbs() }}g · L {{ $plan->totalFat() }}g
                                        </p>
                                        @if($plan->notes)
                                            <p class="text-xs text-ink-faint mt-0.5">{{ $plan->notes }}</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="flex items-center gap-2 shrink-0">
                                    @if($plan->is_completed)
                                        <span class="whitespace-nowrap px-2.5 py-1 rounded bg-forest-soft text-forest text-xs font-semibold">Sudah Dimakan</span>
                                    @else
                                        <form method="POST" action="{{ route('meal-plans.complete', $plan) }}">
                                            @csrf
                                            <button type="submit" class="whitespace-nowrap min-h-9 px-3 rounded-lg bg-forest hover:bg-forest-hover text-white text-xs font-semibold transition cursor-pointer">
                                                Tandai &amp; Log
                                            </button>
                                        </form>
                                    @endif

                                    <form method="POST" action="{{ route('meal-plans.destroy', $plan) }}" onsubmit="return confirm('Hapus menu ini dari Meal Plan?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="min-h-9 px-2.5 rounded-lg bg-fat-soft hover:bg-fat/15 text-fat text-xs font-semibold transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        @endforeach
    </div>
</div>
@endsection
