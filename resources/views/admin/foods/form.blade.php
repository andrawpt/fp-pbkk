@extends('layouts.app')

@section('title', $isEdit ? 'Edit Makanan' : 'Tambah Makanan')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="pb-5 mb-6 border-b border-line np-enter">
        <a href="{{ route('admin.foods.index') }}" class="text-xs font-semibold text-forest underline underline-offset-2">&larr; Kembali ke Katalog Makanan</a>
        <h1 class="font-bold text-2xl sm:text-3xl tracking-tight text-ink mt-2">{{ $isEdit ? 'Edit Data Makanan' : 'Tambah Makanan Baru' }}</h1>
    </div>

    <div class="np-card p-6 np-enter np-delay-1">
        <form method="POST" action="{{ $isEdit ? route('admin.foods.update', $food) : route('admin.foods.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <div class="grid sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label for="af-name" class="np-label">Nama Makanan</label>
                    <input id="af-name" type="text" name="name" value="{{ old('name', $food->name) }}" required class="np-input">
                </div>
                <div>
                    <label for="af-cat" class="np-label">Kategori</label>
                    <select id="af-cat" name="category" required class="np-input">
                        @foreach($categories as $key => $label)
                            <option value="{{ $key }}" @selected(old('category', $food->category) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="af-size" class="np-label">Ukuran Porsi</label>
                    <input id="af-size" type="text" name="serving_size" value="{{ old('serving_size', $food->serving_size ?? '100g') }}" required class="np-input">
                </div>
                <div>
                    <label for="af-img-file" class="np-label">Upload Foto Menu (Opsional)</label>
                    <input id="af-img-file" type="file" name="image_file" accept="image/*" class="np-input file:mr-3 file:py-1 file:px-2.5 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-subtle file:text-ink">
                </div>
                <div>
                    <label for="af-img-url" class="np-label">Atau URL Gambar (Opsional)</label>
                    <input id="af-img-url" type="text" name="image_url" value="{{ old('image_url', $food->image_url) }}" placeholder="/images/foods/ayam-panggang.jpg" class="np-input">
                </div>
                @if($isEdit)
                    <div class="sm:col-span-2 flex items-center gap-3 rounded-lg bg-subtle border border-line p-3">
                        <img src="{{ $food->imageUrl() }}" alt="{{ $food->name }}" class="w-16 h-16 rounded-lg object-cover border border-line bg-surface shrink-0">
                        <div class="text-xs text-ink-muted">
                            <p class="font-semibold text-ink">Preview Gambar Saat Ini</p>
                            <p class="mt-0.5">Upload file baru atau ubah URL jika ingin mengganti foto menu.</p>
                        </div>
                    </div>
                @endif
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3.5">
                <div>
                    <label for="af-grams" class="np-label">Berat Porsi (g)</label>
                    <input id="af-grams" type="number" step="0.1" name="serving_grams" value="{{ old('serving_grams', $food->serving_grams ?? 100) }}" required class="np-input np-num">
                </div>
                <div>
                    <label for="af-cal" class="np-label">Kalori (kcal)</label>
                    <input id="af-cal" type="number" step="0.1" name="calories" value="{{ old('calories', $food->calories) }}" required class="np-input np-num">
                </div>
                <div>
                    <label for="af-price" class="np-label">Estimasi Harga (Rp)</label>
                    <input id="af-price" type="number" name="estimated_price" value="{{ old('estimated_price', $food->estimated_price) }}" class="np-input np-num">
                </div>
                <div>
                    <label for="af-pro" class="np-label text-protein">Protein (g)</label>
                    <input id="af-pro" type="number" step="0.1" name="protein" value="{{ old('protein', $food->protein) }}" required class="np-input np-num">
                </div>
                <div>
                    <label for="af-carb" class="np-label text-carbs">Karbohidrat (g)</label>
                    <input id="af-carb" type="number" step="0.1" name="carbs" value="{{ old('carbs', $food->carbs) }}" required class="np-input np-num">
                </div>
                <div>
                    <label for="af-fat" class="np-label text-fat">Lemak (g)</label>
                    <input id="af-fat" type="number" step="0.1" name="fat" value="{{ old('fat', $food->fat) }}" required class="np-input np-num">
                </div>
                <div>
                    <label for="af-fiber" class="np-label">Serat (g)</label>
                    <input id="af-fiber" type="number" step="0.1" name="fiber" value="{{ old('fiber', $food->fiber ?? 0) }}" class="np-input np-num">
                </div>
            </div>

            @php
                $selectedGoals = old('goal_tags', $food->goal_tags ?? []);
                $selectedDiets = old('diet_tags', $food->diet_tags ?? []);
            @endphp

            <div class="grid sm:grid-cols-2 gap-4 pt-1">
                <fieldset>
                    <legend class="np-label mb-2">Cocok Untuk Program</legend>
                    <div class="space-y-1.5 text-sm">
                        @foreach(['cutting' => 'Diet / Cutting', 'maintenance' => 'Maintenance', 'bulking' => 'Bulking'] as $gk => $gl)
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="goal_tags[]" value="{{ $gk }}" @checked(in_array($gk, $selectedGoals)) class="w-4 h-4 rounded border-line-strong text-forest">
                                <span>{{ $gl }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
                <fieldset>
                    <legend class="np-label mb-2">Tag Preferensi Diet</legend>
                    <div class="space-y-1.5 text-sm">
                        @foreach(['high_protein' => 'Tinggi Protein', 'low_carb' => 'Rendah Karbo', 'vegetarian' => 'Vegetarian', 'budget' => 'Ramah Budget'] as $dk => $dl)
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="diet_tags[]" value="{{ $dk }}" @checked(in_array($dk, $selectedDiets)) class="w-4 h-4 rounded border-line-strong text-forest">
                                <span>{{ $dl }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            </div>

            <div>
                <label for="af-notes" class="np-label">Catatan Gizi (Opsional)</label>
                <textarea id="af-notes" name="notes" rows="2" class="np-input">{{ old('notes', $food->notes) }}</textarea>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="np-btn-dark">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Makanan' }}</button>
                <a href="{{ route('admin.foods.index') }}" class="np-btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
