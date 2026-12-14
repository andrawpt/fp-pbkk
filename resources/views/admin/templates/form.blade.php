@extends('layouts.app')

@section('title', $isEdit ? 'Edit Paket Preset' : 'Buat Paket Preset')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="pb-5 mb-6 border-b border-line np-enter">
        <a href="{{ route('admin.templates.index') }}" class="text-xs font-semibold text-forest underline underline-offset-2">&larr; Kembali ke Paket Preset</a>
        <h1 class="font-bold text-2xl sm:text-3xl tracking-tight text-ink mt-2">{{ $isEdit ? 'Edit Paket Menu Preset' : 'Buat Paket Menu Preset' }}</h1>
        <p class="text-sm text-ink-muted mt-1">Susun kombinasi menu harian dan pantau estimasi total kalori serta makronutrisinya secara langsung.</p>
    </div>

    <div class="np-card p-6 sm:p-8 np-enter np-delay-1">
        <form method="POST" action="{{ $isEdit ? route('admin.templates.update', $template) : route('admin.templates.store') }}" class="space-y-6">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="tpl-name" class="np-label">Nama Paket</label>
                    <input id="tpl-name" type="text" name="name" value="{{ old('name', $template->name) }}" required placeholder="Contoh: Paket Cutting Anak Kos 1.800 kcal" class="np-input">
                </div>
                <div>
                    <label for="tpl-goal" class="np-label">Target Program</label>
                    <select id="tpl-goal" name="goal" required class="np-input">
                        <option value="cutting" @selected(old('goal', $template->goal) === 'cutting')>Diet / Cutting</option>
                        <option value="maintenance" @selected(old('goal', $template->goal) === 'maintenance')>Maintenance</option>
                        <option value="bulking" @selected(old('goal', $template->goal) === 'bulking')>Bulking</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="tpl-desc" class="np-label">Deskripsi Singkat</label>
                <textarea id="tpl-desc" name="description" rows="2" placeholder="Jelaskan fokus paket menu ini (misal: tinggi protein, ramah budget, praktis)" class="np-input">{{ old('description', $template->description) }}</textarea>
            </div>

            <label class="inline-flex items-center gap-2.5 text-sm font-medium text-ink cursor-pointer">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $template->is_active ?? true)) class="w-4 h-4 rounded border-line-strong text-forest">
                <span>Aktif — tampilkan paket ini kepada pengguna di halaman Meal Planner</span>
            </label>

            <div class="pt-5 border-t border-line">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                    <div>
                        <h2 class="text-base font-semibold text-ink">Daftar Menu dalam Paket</h2>
                        <p class="text-xs text-ink-muted">Pilih waktu makan, menu, dan jumlah porsinya.</p>
                    </div>
                    <button type="button" onclick="addTemplateRow()" class="np-btn-secondary text-xs">+ Tambah Baris Menu</button>
                </div>

                @php
                    $existingItems = old('items', $template->items->map(fn ($i) => [
                        'meal_type' => $i->meal_type,
                        'food_id' => $i->food_id,
                        'servings' => $i->servings,
                    ])->toArray());
                    if (empty($existingItems)) {
                        $existingItems = [
                            ['meal_type' => 'breakfast', 'food_id' => '', 'servings' => 1],
                            ['meal_type' => 'lunch', 'food_id' => '', 'servings' => 1],
                            ['meal_type' => 'dinner', 'food_id' => '', 'servings' => 1],
                        ];
                    }
                @endphp

                <div id="template-items-container" class="divide-y divide-line border border-line rounded-lg overflow-hidden">
                    @foreach($existingItems as $idx => $item)
                        <div class="grid sm:grid-cols-12 gap-2.5 items-center bg-surface p-3 tpl-row">
                            <div class="sm:col-span-3">
                                <label class="sr-only">Waktu makan</label>
                                <select name="items[{{ $idx }}][meal_type]" required class="np-input">
                                    @foreach($mealTypes as $mtKey => $mtLabel)
                                        <option value="{{ $mtKey }}" @selected(($item['meal_type'] ?? 'lunch') === $mtKey)>{{ $mtLabel }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="sm:col-span-6">
                                <label class="sr-only">Pilih makanan</label>
                                <select name="items[{{ $idx }}][food_id]" required onchange="recalculatePresetTotals()" class="np-input js-tpl-food">
                                    <option value="">— Pilih makanan —</option>
                                    @foreach($foods as $food)
                                        <option value="{{ $food->id }}"
                                            data-calories="{{ $food->calories }}"
                                            data-protein="{{ $food->protein }}"
                                            data-carbs="{{ $food->carbs }}"
                                            data-fat="{{ $food->fat }}"
                                            @selected((string) ($item['food_id'] ?? '') === (string) $food->id)>
                                            {{ $food->name }} ({{ round($food->calories) }} kcal)
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="sr-only">Porsi</label>
                                <input type="number" step="0.25" min="0.25" max="20" name="items[{{ $idx }}][servings]" value="{{ $item['servings'] ?? 1 }}" required oninput="recalculatePresetTotals()" class="np-input np-num js-tpl-servings" placeholder="Porsi">
                            </div>
                            <div class="sm:col-span-1 text-right">
                                <button type="button" onclick="removeTemplateRow(this)" class="min-h-9 px-2 text-xs font-semibold text-fat hover:underline cursor-pointer">Hapus</button>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Live Total Nutrition Readout --}}
                <div class="mt-4 rounded-lg bg-subtle border border-line px-4 py-3 flex flex-wrap items-center justify-between gap-3 text-xs np-num">
                    <span class="np-kicker">Estimasi Total Paket</span>
                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1">
                        <span class="font-semibold text-ink text-sm"><span id="tpl-total-cal">0</span> kcal</span>
                        <span><strong class="font-semibold text-protein">Protein</strong> <span id="tpl-total-pro">0</span>g</span>
                        <span><strong class="font-semibold text-carbs">Karbo</strong> <span id="tpl-total-carb">0</span>g</span>
                        <span><strong class="font-semibold text-fat">Lemak</strong> <span id="tpl-total-fat">0</span>g</span>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="np-btn-dark">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Paket Preset' }}</button>
                <a href="{{ route('admin.templates.index') }}" class="np-btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>

<template id="template-row-tpl">
    <div class="grid sm:grid-cols-12 gap-2.5 items-center bg-surface p-3 tpl-row">
        <div class="sm:col-span-3">
            <select name="items[__IDX__][meal_type]" required class="np-input">
                @foreach($mealTypes as $mtKey => $mtLabel)
                    <option value="{{ $mtKey }}">{{ $mtLabel }}</option>
                @endforeach
            </select>
        </div>
        <div class="sm:col-span-6">
            <select name="items[__IDX__][food_id]" required onchange="recalculatePresetTotals()" class="np-input js-tpl-food">
                <option value="">— Pilih makanan —</option>
                @foreach($foods as $food)
                    <option value="{{ $food->id }}"
                        data-calories="{{ $food->calories }}"
                        data-protein="{{ $food->protein }}"
                        data-carbs="{{ $food->carbs }}"
                        data-fat="{{ $food->fat }}">
                        {{ $food->name }} ({{ round($food->calories) }} kcal)
                    </option>
                @endforeach
            </select>
        </div>
        <div class="sm:col-span-2">
            <input type="number" step="0.25" min="0.25" max="20" name="items[__IDX__][servings]" value="1" required oninput="recalculatePresetTotals()" class="np-input np-num js-tpl-servings" placeholder="Porsi">
        </div>
        <div class="sm:col-span-1 text-right">
            <button type="button" onclick="removeTemplateRow(this)" class="min-h-9 px-2 text-xs font-semibold text-fat hover:underline cursor-pointer">Hapus</button>
        </div>
    </div>
</template>
@endsection

@push('scripts')
<script>
    let rowCounter = {{ count($existingItems) }};

    function addTemplateRow() {
        const container = document.getElementById('template-items-container');
        const tpl = document.getElementById('template-row-tpl').innerHTML.replace(/__IDX__/g, rowCounter++);
        container.insertAdjacentHTML('beforeend', tpl);
        recalculatePresetTotals();
    }

    function removeTemplateRow(btn) {
        const rows = document.querySelectorAll('.tpl-row');
        if (rows.length <= 1) {
            alert('Minimal harus ada 1 baris menu.');
            return;
        }
        btn.closest('.tpl-row').remove();
        recalculatePresetTotals();
    }

    function recalculatePresetTotals() {
        let cal = 0, pro = 0, carb = 0, fat = 0;

        document.querySelectorAll('.tpl-row').forEach((row) => {
            const select = row.querySelector('.js-tpl-food');
            const servingsInput = row.querySelector('.js-tpl-servings');
            const opt = select ? select.options[select.selectedIndex] : null;
            const servings = parseFloat(servingsInput ? servingsInput.value : 0) || 0;

            if (opt && opt.value && servings > 0) {
                cal += (parseFloat(opt.dataset.calories) || 0) * servings;
                pro += (parseFloat(opt.dataset.protein) || 0) * servings;
                carb += (parseFloat(opt.dataset.carbs) || 0) * servings;
                fat += (parseFloat(opt.dataset.fat) || 0) * servings;
            }
        });

        document.getElementById('tpl-total-cal').textContent = Math.round(cal).toLocaleString('id-ID');
        document.getElementById('tpl-total-pro').textContent = pro.toFixed(1);
        document.getElementById('tpl-total-carb').textContent = carb.toFixed(1);
        document.getElementById('tpl-total-fat').textContent = fat.toFixed(1);
    }

    recalculatePresetTotals();
</script>
@endpush
