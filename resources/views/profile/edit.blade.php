@extends('layouts.app')

@section('title', 'Target Diet & Profil')

@section('content')
<div class="pb-6 mb-6 border-b border-line np-enter">
    <p class="np-kicker text-forest mb-1">Personalisasi Gizi</p>
    <h1 class="font-bold text-2xl sm:text-3xl tracking-tight text-ink">Target Diet, Bulking &amp; Profil Tubuh</h1>
    <p class="text-sm text-ink-muted mt-1 max-w-[64ch]">Atur mode program, perbarui data tubuh untuk kalkulasi otomatis BMR/TDEE, dan catat perkembangan berat badan secara berkala.</p>
</div>

<div class="grid lg:grid-cols-12 gap-6 np-enter np-delay-1">
    <section class="lg:col-span-7 np-card p-6">
        <h2 class="text-lg font-semibold text-ink mb-4">Pengaturan Program &amp; Target Gizi</h2>

        <form method="POST" action="{{ route('profile.update') }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="prof-name" class="np-label">Nama Lengkap</label>
                    <input id="prof-name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="np-input">
                </div>
                <div>
                    <label for="prof-pref" class="np-label">Preferensi Diet</label>
                    <select id="prof-pref" name="dietary_preference" class="np-input">
                        <option value="normal" @selected(old('dietary_preference', $user->dietary_preference) === 'normal')>Normal / Seimbang</option>
                        <option value="high_protein" @selected(old('dietary_preference', $user->dietary_preference) === 'high_protein')>Tinggi Protein</option>
                        <option value="low_carb" @selected(old('dietary_preference', $user->dietary_preference) === 'low_carb')>Rendah Karbohidrat</option>
                        <option value="vegetarian" @selected(old('dietary_preference', $user->dietary_preference) === 'vegetarian')>Vegetarian</option>
                        <option value="budget" @selected(old('dietary_preference', $user->dietary_preference) === 'budget')>Ramah Budget (Anak Kos)</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <div>
                    <label for="prof-gender" class="np-label">Gender</label>
                    <select id="prof-gender" name="gender" required class="np-input">
                        <option value="male" @selected(old('gender', $user->gender) === 'male')>Laki-laki</option>
                        <option value="female" @selected(old('gender', $user->gender) === 'female')>Perempuan</option>
                    </select>
                </div>
                <div>
                    <label for="prof-age" class="np-label">Usia (th)</label>
                    <input id="prof-age" type="number" name="age" value="{{ old('age', $user->age ?? 21) }}" min="13" max="100" required class="np-input np-num">
                </div>
                <div>
                    <label for="prof-height" class="np-label">Tinggi (cm)</label>
                    <input id="prof-height" type="number" step="0.1" name="height_cm" value="{{ old('height_cm', $user->height_cm ?? 170) }}" min="100" max="250" required class="np-input np-num">
                </div>
                <div>
                    <label for="prof-weight" class="np-label">Berat (kg)</label>
                    <input id="prof-weight" type="number" step="0.1" name="weight_kg" value="{{ old('weight_kg', $user->weight_kg ?? 68) }}" min="30" max="250" required class="np-input np-num">
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="prof-target-weight" class="np-label">Target Berat Badan (kg)</label>
                    <input id="prof-target-weight" type="number" step="0.1" name="target_weight_kg" value="{{ old('target_weight_kg', $user->target_weight_kg) }}" min="30" max="250" class="np-input np-num">
                </div>
                <div>
                    <label for="prof-activity" class="np-label">Tingkat Aktivitas</label>
                    <select id="prof-activity" name="activity_level" required class="np-input">
                        <option value="sedentary" @selected(old('activity_level', $user->activity_level) === 'sedentary')>Minim Aktivitas (Duduk/Meja)</option>
                        <option value="light" @selected(old('activity_level', $user->activity_level) === 'light')>Ringan (Olahraga 1–3x/minggu)</option>
                        <option value="moderate" @selected(old('activity_level', $user->activity_level) === 'moderate')>Sedang (Olahraga 3–5x/minggu)</option>
                        <option value="active" @selected(old('activity_level', $user->activity_level) === 'active')>Aktif (Olahraga 6–7x/minggu)</option>
                        <option value="very_active" @selected(old('activity_level', $user->activity_level) === 'very_active')>Sangat Aktif (Latihan Intens)</option>
                    </select>
                </div>
            </div>

            <fieldset>
                <legend class="np-label mb-2">Mode Program</legend>
                <div class="grid sm:grid-cols-3 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="goal" value="cutting" class="peer sr-only" @checked(old('goal', $user->goal) === 'cutting')>
                        <div class="rounded-lg border border-line-strong p-3.5 peer-checked:border-carbs peer-checked:bg-carbs-soft/60 transition">
                            <p class="font-semibold text-sm text-ink">Diet / Cutting</p>
                            <p class="text-xs text-ink-muted mt-0.5 np-num">Defisit −450 kcal · Protein 2g/kg</p>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="goal" value="maintenance" class="peer sr-only" @checked(old('goal', $user->goal) === 'maintenance')>
                        <div class="rounded-lg border border-line-strong p-3.5 peer-checked:border-forest peer-checked:bg-forest-soft/70 transition">
                            <p class="font-semibold text-sm text-ink">Maintenance</p>
                            <p class="text-xs text-ink-muted mt-0.5 np-num">Seimbang · Protein 1.6g/kg</p>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="goal" value="bulking" class="peer sr-only" @checked(old('goal', $user->goal) === 'bulking')>
                        <div class="rounded-lg border border-line-strong p-3.5 peer-checked:border-protein peer-checked:bg-protein-soft/70 transition">
                            <p class="font-semibold text-sm text-ink">Bulking</p>
                            <p class="text-xs text-ink-muted mt-0.5 np-num">Surplus +350 kcal · Protein 1.8g/kg</p>
                        </div>
                    </label>
                </div>
            </fieldset>

            <div class="rounded-lg bg-subtle border border-line p-4 space-y-3">
                <label class="inline-flex items-center gap-2 text-sm font-semibold text-ink cursor-pointer">
                    <input type="hidden" name="auto_calculate" value="0">
                    <input type="checkbox" id="auto_calculate" name="auto_calculate" value="1" checked onchange="toggleManualTargets()"
                        class="w-4 h-4 rounded border-line-strong text-forest">
                    <span>Hitung otomatis target kalori &amp; makro dari BMR/TDEE</span>
                </label>

                <div id="manual-targets" class="grid grid-cols-2 sm:grid-cols-5 gap-3 pt-2 opacity-60 pointer-events-none">
                    <div>
                        <label for="m-cal" class="np-label">Kalori</label>
                        <input id="m-cal" type="number" name="daily_calorie_target" value="{{ old('daily_calorie_target', $user->daily_calorie_target) }}" class="np-input np-num">
                    </div>
                    <div>
                        <label for="m-pro" class="np-label">Protein (g)</label>
                        <input id="m-pro" type="number" name="daily_protein_target" value="{{ old('daily_protein_target', $user->daily_protein_target) }}" class="np-input np-num">
                    </div>
                    <div>
                        <label for="m-carb" class="np-label">Karbo (g)</label>
                        <input id="m-carb" type="number" name="daily_carbs_target" value="{{ old('daily_carbs_target', $user->daily_carbs_target) }}" class="np-input np-num">
                    </div>
                    <div>
                        <label for="m-fat" class="np-label">Lemak (g)</label>
                        <input id="m-fat" type="number" name="daily_fat_target" value="{{ old('daily_fat_target', $user->daily_fat_target) }}" class="np-input np-num">
                    </div>
                    <div>
                        <label for="m-water" class="np-label">Air (ml)</label>
                        <input id="m-water" type="number" name="daily_water_target_ml" value="{{ old('daily_water_target_ml', $user->daily_water_target_ml) }}" class="np-input np-num">
                    </div>
                </div>
            </div>

            <button type="submit" class="np-btn-primary">
                Simpan &amp; Perbarui Target Gizi
            </button>
        </form>
    </section>

    <div class="lg:col-span-5 space-y-6">
        @if($calculated)
            <section class="np-card p-5">
                <h2 class="text-base font-semibold text-ink mb-3">Analisis Metabolisme</h2>
                <dl class="grid grid-cols-2 gap-3 text-sm">
                    <div class="rounded-lg bg-forest-soft border border-forest/15 p-3.5">
                        <dt class="text-xs font-semibold text-forest">BMR (Basal)</dt>
                        <dd class="font-bold text-2xl tracking-tight text-ink np-num mt-0.5">{{ $calculated['bmr'] }} <span class="font-sans text-xs font-normal text-ink-muted">kcal</span></dd>
                    </div>
                    <div class="rounded-lg bg-protein-soft border border-protein/15 p-3.5">
                        <dt class="text-xs font-semibold text-protein">TDEE (Total Harian)</dt>
                        <dd class="font-bold text-2xl tracking-tight text-ink np-num mt-0.5">{{ $calculated['tdee'] }} <span class="font-sans text-xs font-normal text-ink-muted">kcal</span></dd>
                    </div>
                    <div class="rounded-lg bg-subtle border border-line p-3.5 col-span-2 flex items-center justify-between">
                        <div>
                            <dt class="text-xs text-ink-faint">Indeks Massa Tubuh (BMI)</dt>
                            <dd class="font-bold text-2xl tracking-tight text-ink np-num">{{ $calculated['bmi'] }}</dd>
                        </div>
                        <span class="px-3 py-1 rounded bg-surface border border-line-strong text-xs font-semibold text-ink">{{ $calculated['bmi_category'] }}</span>
                    </div>
                </dl>
            </section>
        @endif

        <section class="np-card p-5">
            <h2 class="text-base font-semibold text-ink mb-3">Catat Progres Berat Badan</h2>
            <form method="POST" action="{{ route('weight-logs.store') }}" class="space-y-3 mb-5">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="wl-date" class="np-label">Tanggal</label>
                        <input id="wl-date" type="date" name="logged_date" value="{{ now()->toDateString() }}" required class="np-input np-num">
                    </div>
                    <div>
                        <label for="wl-kg" class="np-label">Berat (kg)</label>
                        <input id="wl-kg" type="number" step="0.1" name="weight_kg" value="{{ $user->weight_kg }}" min="30" max="250" required class="np-input np-num">
                    </div>
                </div>
                <div>
                    <label for="wl-notes" class="sr-only">Catatan berat badan</label>
                    <input id="wl-notes" type="text" name="notes" placeholder="Catatan opsional (misal: timbang pagi)" class="np-input">
                </div>
                <button type="submit" class="np-btn-dark w-full">+ Simpan Berat Badan</button>
            </form>

            <h3 class="np-kicker mb-2">Riwayat Timbangan</h3>
            <ul class="divide-y divide-line">
                @forelse($weightLogs as $wl)
                    <li class="py-2.5 flex items-center justify-between gap-2 text-sm">
                        <div>
                            <span class="font-semibold text-ink np-num">{{ $wl->weight_kg }} kg</span>
                            <span class="text-xs text-ink-muted ml-2 np-num">{{ $wl->logged_date->translatedFormat('d M Y') }}</span>
                            @if($wl->notes)
                                <p class="text-xs text-ink-faint">{{ $wl->notes }}</p>
                            @endif
                        </div>
                        <form method="POST" action="{{ route('weight-logs.destroy', $wl) }}" onsubmit="return confirm('Hapus catatan berat badan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-fat hover:underline cursor-pointer">Hapus</button>
                        </form>
                    </li>
                @empty
                    <li class="text-xs text-ink-faint py-3">Belum ada riwayat berat badan.</li>
                @endforelse
            </ul>
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleManualTargets() {
        const checkbox = document.getElementById('auto_calculate');
        const container = document.getElementById('manual-targets');
        if (checkbox.checked) {
            container.classList.add('opacity-60', 'pointer-events-none');
        } else {
            container.classList.remove('opacity-60', 'pointer-events-none');
        }
    }
</script>
@endpush
