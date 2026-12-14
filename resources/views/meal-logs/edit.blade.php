@extends('layouts.app')

@section('title', 'Edit Catatan Makan')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="pb-5 mb-6 border-b border-line np-enter">
        <a href="{{ route('meal-logs.index', ['date' => $mealLog->logged_date->toDateString()]) }}" class="text-xs font-semibold text-forest underline underline-offset-2">&larr; Kembali ke Log Makan</a>
        <h1 class="font-bold text-2xl sm:text-3xl tracking-tight text-ink mt-2">Edit Catatan Makan</h1>
        <p class="text-sm text-ink-muted mt-0.5">{{ $mealLog->food_name }} ({{ $mealLog->serving_label }})</p>
    </div>

    <div class="np-card p-6 np-enter np-delay-1">
        <form method="POST" action="{{ route('meal-logs.update', $mealLog) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="edit-date" class="np-label">Tanggal</label>
                    <input id="edit-date" type="date" name="logged_date" value="{{ old('logged_date', $mealLog->logged_date->toDateString()) }}" required class="np-input np-num">
                </div>
                <div>
                    <label for="edit-type" class="np-label">Waktu Makan</label>
                    <select id="edit-type" name="meal_type" required class="np-input">
                        @foreach($mealTypes as $key => $label)
                            <option value="{{ $key }}" @selected(old('meal_type', $mealLog->meal_type) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="edit-servings" class="np-label">Jumlah Porsi</label>
                <input id="edit-servings" type="number" step="0.25" min="0.25" max="20" name="servings" value="{{ old('servings', $mealLog->servings) }}" required class="np-input np-num">
                <p class="text-xs text-ink-faint mt-1">Kalori dan makronutrisi akan dihitung ulang secara otomatis sesuai porsi baru.</p>
            </div>

            <div>
                <label for="edit-notes" class="np-label">Catatan</label>
                <input id="edit-notes" type="text" name="notes" value="{{ old('notes', $mealLog->notes) }}" class="np-input">
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="np-btn-primary">Simpan Perubahan</button>
                <a href="{{ route('meal-logs.index', ['date' => $mealLog->logged_date->toDateString()]) }}" class="np-btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
