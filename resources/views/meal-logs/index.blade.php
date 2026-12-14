@extends('layouts.app')

@section('title', 'Log Makan Harian')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 pb-6 mb-6 border-b border-line np-enter">
    <div>
        <p class="np-kicker text-forest mb-1">Jurnal Konsumsi</p>
        <h1 class="font-bold text-2xl sm:text-3xl tracking-tight text-ink">Log Makan &amp; Estimasi Gizi</h1>
        <p class="text-sm text-ink-muted mt-1">Catat, cari, ubah, dan pantau setiap makanan yang dikonsumsi per hari.</p>
    </div>
    <button type="button" onclick="document.getElementById('custom-food-panel').classList.toggle('hidden')" class="np-btn-secondary">
        + Buat Makanan Custom
    </button>
</div>

{{-- Daily Totals Bar --}}
<div class="grid grid-cols-2 sm:grid-cols-4 gap-3.5 mb-6 np-enter np-delay-1">
    <div class="np-card p-4">
        <p class="np-kicker">Total Kalori</p>
        <p class="font-bold text-2xl tracking-tight text-ink np-num mt-0.5">{{ number_format($totals['calories'], 0, ',', '.') }} <span class="font-sans text-xs font-normal text-ink-faint">/ {{ $user->daily_calorie_target }} kcal</span></p>
    </div>
    <div class="np-card p-4">
        <p class="np-kicker text-protein">Protein</p>
        <p class="font-bold text-2xl tracking-tight text-ink np-num mt-0.5">{{ $totals['protein'] }}g <span class="font-sans text-xs font-normal text-ink-faint">/ {{ $user->daily_protein_target }}g</span></p>
    </div>
    <div class="np-card p-4">
        <p class="np-kicker text-carbs">Karbohidrat</p>
        <p class="font-bold text-2xl tracking-tight text-ink np-num mt-0.5">{{ $totals['carbs'] }}g <span class="font-sans text-xs font-normal text-ink-faint">/ {{ $user->daily_carbs_target }}g</span></p>
    </div>
    <div class="np-card p-4">
        <p class="np-kicker text-fat">Lemak</p>
        <p class="font-bold text-2xl tracking-tight text-ink np-num mt-0.5">{{ $totals['fat'] }}g <span class="font-sans text-xs font-normal text-ink-faint">/ {{ $user->daily_fat_target }}g</span></p>
    </div>
</div>

{{-- Collapsible Custom Food Form --}}
<section id="custom-food-panel" class="hidden mb-6 np-card border-forest/30 p-5">
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-base font-semibold text-ink">Buat Makanan Custom Sendiri</h2>
        <button type="button" onclick="document.getElementById('custom-food-panel').classList.add('hidden')" class="text-xs font-semibold text-ink-muted hover:text-ink cursor-pointer">Tutup</button>
    </div>
    <form method="POST" action="{{ route('custom-foods.store') }}" class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
        @csrf
        <input type="hidden" name="logged_date" value="{{ $date }}">
        <div class="sm:col-span-2">
            <label for="cf-name" class="np-label">Nama Makanan</label>
            <input id="cf-name" type="text" name="name" required placeholder="Contoh: Nasi Goreng Kampung Homemade" class="np-input">
        </div>
        <div>
            <label for="cf-cat" class="np-label">Kategori</label>
            <select id="cf-cat" name="category" required class="np-input">
                @foreach($categories as $key => $label)
                    <option value="{{ $key }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="cf-size" class="np-label">Ukuran Porsi</label>
            <input id="cf-size" type="text" name="serving_size" value="1 porsi" required class="np-input">
        </div>
        <div>
            <label for="cf-cal" class="np-label">Kalori (kcal)</label>
            <input id="cf-cal" type="number" step="0.1" name="calories" required min="0" class="np-input np-num">
        </div>
        <div>
            <label for="cf-pro" class="np-label">Protein (g)</label>
            <input id="cf-pro" type="number" step="0.1" name="protein" required min="0" class="np-input np-num">
        </div>
        <div>
            <label for="cf-carb" class="np-label">Karbohidrat (g)</label>
            <input id="cf-carb" type="number" step="0.1" name="carbs" required min="0" class="np-input np-num">
        </div>
        <div>
            <label for="cf-fat" class="np-label">Lemak (g)</label>
            <input id="cf-fat" type="number" step="0.1" name="fat" required min="0" class="np-input np-num">
        </div>
        <div>
            <label for="cf-mt" class="np-label">Waktu Makan</label>
            <select id="cf-mt" name="meal_type" class="np-input">
                @foreach($mealTypes as $key => $label)
                    <option value="{{ $key }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="sm:col-span-2 flex items-end">
            <label class="inline-flex items-center gap-2 text-xs font-medium text-ink-muted pb-2.5 cursor-pointer">
                <input type="hidden" name="log_immediately" value="0">
                <input type="checkbox" name="log_immediately" value="1" checked class="w-4 h-4 rounded border-line-strong text-forest">
                Langsung catat ke log makan tanggal {{ $date }}
            </label>
        </div>
        <div class="flex items-end">
            <button type="submit" class="np-btn-primary w-full">Simpan Makanan</button>
        </div>
    </form>
</section>

<div class="grid lg:grid-cols-12 gap-6 np-enter np-delay-2">
    {{-- Add Meal Log Form --}}
    <section class="lg:col-span-4 np-card p-5 h-fit">
        <h2 class="text-base font-semibold text-ink mb-4">Catat Makanan Baru</h2>
        <form method="POST" action="{{ route('meal-logs.store') }}" class="space-y-4">
            @csrf
            <div>
                <label for="ml-date" class="np-label">Tanggal</label>
                <input id="ml-date" type="date" name="logged_date" value="{{ $date }}" required class="np-input np-num">
            </div>

            <div>
                <label for="ml-type" class="np-label">Waktu Makan</label>
                <select id="ml-type" name="meal_type" required class="np-input">
                    @foreach($mealTypes as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="food-select" class="np-label">Pilih Makanan</label>
                <select id="food-select" name="food_id" required onchange="updateNutritionPreview()" class="np-input">
                    <option value="">— Pilih dari katalog —</option>
                    @foreach($foods as $food)
                        <option value="{{ $food->id }}"
                            data-calories="{{ $food->calories }}"
                            data-protein="{{ $food->protein }}"
                            data-carbs="{{ $food->carbs }}"
                            data-fat="{{ $food->fat }}"
                            data-image="{{ $food->imageUrl() }}"
                            data-name="{{ $food->name }}">
                            {{ $food->name }} ({{ round($food->calories) }} kcal / {{ $food->serving_size }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="servings-input" class="np-label">Jumlah Porsi</label>
                <input id="servings-input" type="number" step="0.25" min="0.25" max="20" name="servings" value="1" required oninput="updateNutritionPreview()" class="np-input np-num">
            </div>

            {{-- Live Estimate & Photo Preview --}}
            <div id="nutrition-preview" class="hidden rounded-lg bg-forest-soft border border-forest/20 p-3.5 text-xs space-y-2.5">
                <div class="flex items-center gap-3">
                    <img id="prev-img" src="" alt="Preview menu" class="w-12 h-12 rounded-lg object-cover border border-forest/20 bg-surface shrink-0">
                    <div>
                        <p id="prev-name" class="font-semibold text-ink text-sm leading-tight"></p>
                        <p class="text-forest font-medium mt-0.5">Estimasi Gizi Porsi Ini</p>
                    </div>
                </div>
                <div class="grid grid-cols-4 gap-2 text-center np-num pt-2 border-t border-forest/15">
                    <div><span class="block font-bold text-ink" id="prev-cal">0</span><span class="text-ink-faint">kcal</span></div>
                    <div><span class="block font-bold text-protein" id="prev-pro">0g</span><span class="text-ink-faint">Protein</span></div>
                    <div><span class="block font-bold text-carbs" id="prev-carb">0g</span><span class="text-ink-faint">Karbo</span></div>
                    <div><span class="block font-bold text-fat" id="prev-fat">0g</span><span class="text-ink-faint">Lemak</span></div>
                </div>
            </div>

            <div>
                <label for="ml-notes" class="np-label">Catatan (Opsional)</label>
                <input id="ml-notes" type="text" name="notes" placeholder="Contoh: tanpa saus / porsi sedang" class="np-input">
            </div>

            <button type="submit" class="np-btn-primary w-full">Simpan ke Log Makan</button>
        </form>
    </section>

    {{-- Filter & Log List --}}
    <div class="lg:col-span-8 space-y-4">
        <form method="GET" action="{{ route('meal-logs.index') }}" class="np-card p-4 grid sm:grid-cols-4 gap-3">
            <div>
                <label for="f-date" class="np-label">Tanggal</label>
                <input id="f-date" type="date" name="date" value="{{ $date }}" class="np-input np-num">
            </div>
            <div>
                <label for="f-type" class="np-label">Waktu Makan</label>
                <select id="f-type" name="meal_type" class="np-input">
                    <option value="">Semua Waktu</option>
                    @foreach($mealTypes as $key => $label)
                        <option value="{{ $key }}" @selected($mealType === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="f-search" class="np-label">Cari Makanan</label>
                <input id="f-search" type="search" name="search" value="{{ $search }}" placeholder="Cari nama…" class="np-input">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="np-btn-dark flex-1">Filter</button>
                <a href="{{ route('meal-logs.index') }}" class="np-btn-secondary px-3">Reset</a>
            </div>
        </form>

        <div class="np-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-subtle border-b border-line text-xs uppercase tracking-[0.05em] text-ink-faint">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Waktu &amp; Makanan</th>
                            <th class="px-4 py-3 text-right font-semibold">Kalori</th>
                            <th class="px-4 py-3 text-right font-semibold hidden sm:table-cell">Makro (P / K / L)</th>
                            <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse($logs as $log)
                            <tr class="hover:bg-subtle/50 transition">
                                <td class="px-4 py-3.5">
                                    <div class="flex items-center gap-3">
                                        @if($log->food)
                                            <img src="{{ $log->food->imageUrl() }}" alt="{{ $log->food_name }}" loading="lazy"
                                                class="w-11 h-11 rounded-lg object-cover shrink-0 border border-line bg-subtle">
                                        @endif
                                        <div class="min-w-0">
                                            <span class="inline-block px-2 py-0.5 rounded text-[11px] font-semibold uppercase tracking-[0.04em] bg-subtle text-ink-muted mb-1">{{ $log->mealTypeLabel() }}</span>
                                            <p class="font-semibold text-ink">{{ $log->food_name }}</p>
                                            <p class="text-xs text-ink-muted np-num">{{ $log->servings }}x ({{ $log->serving_label }})@if($log->notes) · {{ $log->notes }}@endif</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 text-right font-semibold text-ink whitespace-nowrap np-num">{{ round($log->calories) }} kcal</td>
                                <td class="px-4 py-3.5 text-right text-xs hidden sm:table-cell whitespace-nowrap np-num">
                                    <span class="text-protein font-semibold">{{ $log->protein }}g</span> /
                                    <span class="text-carbs font-semibold">{{ $log->carbs }}g</span> /
                                    <span class="text-fat font-semibold">{{ $log->fat }}g</span>
                                </td>
                                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                    <a href="{{ route('meal-logs.edit', $log) }}" class="text-xs font-semibold text-forest underline underline-offset-2 mr-3">Edit</a>
                                    <form method="POST" action="{{ route('meal-logs.destroy', $log) }}" class="inline" onsubmit="return confirm('Hapus catatan makan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-semibold text-fat hover:underline cursor-pointer">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-12 text-center text-ink-muted text-sm">
                                    Belum ada catatan makan untuk filter ini. Mulai catat dari form di samping.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function updateNutritionPreview() {
        const select = document.getElementById('food-select');
        const option = select.options[select.selectedIndex];
        const preview = document.getElementById('nutrition-preview');
        const servings = parseFloat(document.getElementById('servings-input').value) || 0;

        if (!option || !option.value || servings <= 0) {
            preview.classList.add('hidden');
            return;
        }

        document.getElementById('prev-cal').textContent = (parseFloat(option.dataset.calories) * servings).toFixed(0);
        document.getElementById('prev-pro').textContent = (parseFloat(option.dataset.protein) * servings).toFixed(1) + 'g';
        document.getElementById('prev-carb').textContent = (parseFloat(option.dataset.carbs) * servings).toFixed(1) + 'g';
        document.getElementById('prev-fat').textContent = (parseFloat(option.dataset.fat) * servings).toFixed(1) + 'g';
        document.getElementById('prev-img').src = option.dataset.image || '';
        document.getElementById('prev-name').textContent = option.dataset.name || '';
        preview.classList.remove('hidden');
    }
</script>
@endpush
