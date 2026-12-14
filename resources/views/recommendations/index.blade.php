@extends('layouts.app')

@section('title', 'Rekomendasi Makanan')

@section('content')
@php
    $remCal = max(0, round($user->daily_calorie_target - $todayTotals['calories']));
    $remPro = max(0, round($user->daily_protein_target - $todayTotals['protein'], 1));
@endphp

<div class="pb-6 mb-6 border-b border-line np-enter">
    <p class="np-kicker text-forest mb-1">Kurasi Gizi Harian</p>
    <h1 class="font-bold text-2xl sm:text-3xl tracking-tight text-ink">Rekomendasi Makanan</h1>
    <p class="text-sm text-ink-muted mt-1 np-num">
        Diprioritaskan untuk mode <strong class="font-semibold text-ink">{{ $user->goalLabel() }}</strong> —
        sisa target hari ini: <strong class="font-semibold text-forest">{{ $remCal }} kcal</strong> dan <strong class="font-semibold text-protein">{{ $remPro }}g protein</strong>.
    </p>
</div>

{{-- Search & Filter Bar --}}
<form method="GET" action="{{ route('recommendations.index') }}" class="np-card p-4 mb-6 grid sm:grid-cols-2 lg:grid-cols-5 gap-3 np-enter np-delay-1">
    <div>
        <label for="rec-search" class="np-label">Cari Makanan</label>
        <input id="rec-search" type="search" name="search" value="{{ $search }}" placeholder="Ayam, tempe, oat…" class="np-input">
    </div>
    <div>
        <label for="rec-cat" class="np-label">Kategori</label>
        <select id="rec-cat" name="category" class="np-input">
            <option value="">Semua Kategori</option>
            @foreach($categories as $key => $label)
                <option value="{{ $key }}" @selected($category === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="rec-diet" class="np-label">Filter Preferensi</label>
        <select id="rec-diet" name="diet" class="np-input">
            <option value="">Otomatis (Sesuai Profil)</option>
            <option value="high_protein" @selected($dietFilter === 'high_protein')>Tinggi Protein</option>
            <option value="low_carb" @selected($dietFilter === 'low_carb')>Rendah Karbohidrat</option>
            <option value="vegetarian" @selected($dietFilter === 'vegetarian')>Vegetarian</option>
            <option value="budget" @selected($dietFilter === 'budget')>Ramah Budget</option>
        </select>
    </div>
    <div>
        <label for="rec-price" class="np-label">Maks. Harga (Rp)</label>
        <input id="rec-price" type="number" name="max_price" value="{{ $maxPrice }}" placeholder="15000" step="1000" class="np-input np-num">
    </div>
    <div class="flex items-end gap-2">
        <button type="submit" class="np-btn-dark flex-1">Terapkan</button>
        <a href="{{ route('recommendations.index') }}" class="np-btn-secondary px-3">Reset</a>
    </div>
</form>

{{-- Recommendation Cards --}}
<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 np-enter np-delay-2">
    @forelse($recommendations as $rec)
        @php $food = $rec['food']; @endphp
        <article class="np-card-interactive overflow-hidden flex flex-col justify-between group">
            <div>
                <div class="aspect-[16/10] w-full overflow-hidden bg-subtle border-b border-line">
                    <img src="{{ $food->imageUrl() }}" alt="{{ $food->name }}" loading="lazy"
                        class="w-full h-full object-cover transition-transform duration-300 ease-out group-hover:scale-[1.03]">
                </div>
                <div class="p-5 pb-0">
                    <div class="flex items-baseline justify-between gap-2 mb-1">
                        <span class="np-kicker">{{ $food->categoryLabel() }}</span>
                        @if($food->estimated_price)
                            <span class="text-xs font-semibold text-ink-muted np-num">±Rp{{ number_format($food->estimated_price, 0, ',', '.') }}</span>
                        @endif
                    </div>
                    <h2 class="font-semibold text-ink text-base">{{ $food->name }}</h2>
                    <p class="text-xs text-ink-faint mt-0.5">Porsi: {{ $food->serving_size }}</p>

                    <div class="grid grid-cols-4 gap-2 text-center my-4 np-num">
                        <div class="rounded-lg bg-forest-soft p-2">
                            <p class="text-xs font-bold text-forest">{{ round($food->calories) }}</p>
                            <p class="text-[11px] text-ink-faint">kcal</p>
                        </div>
                        <div class="rounded-lg bg-protein-soft p-2">
                            <p class="text-xs font-bold text-protein">{{ $food->protein }}g</p>
                            <p class="text-[11px] text-ink-faint">Protein</p>
                        </div>
                        <div class="rounded-lg bg-carbs-soft p-2">
                            <p class="text-xs font-bold text-carbs">{{ $food->carbs }}g</p>
                            <p class="text-[11px] text-ink-faint">Karbo</p>
                        </div>
                        <div class="rounded-lg bg-fat-soft p-2">
                            <p class="text-xs font-bold text-fat">{{ $food->fat }}g</p>
                            <p class="text-[11px] text-ink-faint">Lemak</p>
                        </div>
                    </div>

                    <p class="text-xs font-medium text-forest bg-forest-soft/80 border border-forest/15 rounded-lg px-3 py-1.5 mb-2">
                        {{ $rec['reason'] }}
                    </p>

                    @if($food->notes)
                        <p class="text-xs text-ink-muted leading-relaxed">{{ $food->notes }}</p>
                    @endif
                </div>
            </div>

            <div class="mx-5 mb-5 mt-4 pt-3.5 border-t border-line space-y-2">
                <form method="POST" action="{{ route('meal-logs.store') }}" class="flex items-center gap-2">
                    @csrf
                    <input type="hidden" name="food_id" value="{{ $food->id }}">
                    <input type="hidden" name="logged_date" value="{{ $today }}">
                    <input type="hidden" name="servings" value="1">
                    <select name="meal_type" aria-label="Waktu makan untuk {{ $food->name }}" class="flex-1 min-h-9 rounded-lg border border-line-strong text-xs px-2.5 bg-surface text-ink">
                        @foreach($mealTypes as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="min-h-9 px-3 rounded-lg bg-forest hover:bg-forest-hover text-white text-xs font-semibold transition cursor-pointer">
                        + Log Hari Ini
                    </button>
                </form>

                <form method="POST" action="{{ route('meal-plans.store') }}">
                    @csrf
                    <input type="hidden" name="food_id" value="{{ $food->id }}">
                    <input type="hidden" name="plan_date" value="{{ $today }}">
                    <input type="hidden" name="meal_type" value="lunch">
                    <input type="hidden" name="servings" value="1">
                    <button type="submit" class="w-full min-h-9 rounded-lg bg-subtle hover:bg-line text-ink text-xs font-semibold transition cursor-pointer">
                        + Masukkan ke Meal Plan
                    </button>
                </form>
            </div>
        </article>
    @empty
        <div role="status" class="col-span-full np-card p-10 text-center text-sm text-ink-muted">
            Tidak ada makanan yang cocok dengan filter tersebut. Coba ubah atau reset filter.
        </div>
    @endforelse
</div>
@endsection
