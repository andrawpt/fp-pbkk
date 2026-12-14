@extends('layouts.guest')

@section('title', 'Daftar Akun')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-12 np-enter">
    <div class="np-card p-6 sm:p-8">
        <div class="mb-6">
            <p class="np-kicker text-forest mb-1">Pendaftaran &amp; Onboarding</p>
            <h1 class="font-bold text-2xl sm:text-3xl tracking-tight text-ink">Buat akun &amp; hitung target gizi</h1>
            <p class="text-sm text-ink-muted mt-1.5 max-w-[60ch]">Isi profil tubuhmu agar NutriPlan otomatis menghitung kebutuhan kalori dan makronutrisi harian.</p>
        </div>

        @if($errors->any())
            <div role="alert" class="mb-5 rounded-lg bg-fat-soft border border-fat/25 px-4 py-3 text-xs text-fat">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.store') }}" class="space-y-5">
            @csrf

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="reg-name" class="np-label">Nama Lengkap</label>
                    <input id="reg-name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name" class="np-input">
                </div>
                <div>
                    <label for="reg-email" class="np-label">Email</label>
                    <input id="reg-email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" class="np-input">
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="reg-password" class="np-label">Password</label>
                    <input id="reg-password" type="password" name="password" required minlength="8" autocomplete="new-password" class="np-input">
                </div>
                <div>
                    <label for="reg-password-confirm" class="np-label">Konfirmasi Password</label>
                    <input id="reg-password-confirm" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password" class="np-input">
                </div>
            </div>

            <hr class="border-line">

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3.5">
                <div>
                    <label for="reg-gender" class="np-label">Gender</label>
                    <select id="reg-gender" name="gender" required class="np-input">
                        <option value="male" @selected(old('gender') === 'male')>Laki-laki</option>
                        <option value="female" @selected(old('gender') === 'female')>Perempuan</option>
                    </select>
                </div>
                <div>
                    <label for="reg-age" class="np-label">Usia (th)</label>
                    <input id="reg-age" type="number" name="age" value="{{ old('age', 21) }}" min="13" max="100" required class="np-input np-num">
                </div>
                <div>
                    <label for="reg-height" class="np-label">Tinggi (cm)</label>
                    <input id="reg-height" type="number" step="0.1" name="height_cm" value="{{ old('height_cm', 170) }}" min="100" max="250" required class="np-input np-num">
                </div>
                <div>
                    <label for="reg-weight" class="np-label">Berat (kg)</label>
                    <input id="reg-weight" type="number" step="0.1" name="weight_kg" value="{{ old('weight_kg', 68) }}" min="30" max="250" required class="np-input np-num">
                </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="reg-target-weight" class="np-label">Target Berat Badan (kg)</label>
                    <input id="reg-target-weight" type="number" step="0.1" name="target_weight_kg" value="{{ old('target_weight_kg', 65) }}" min="30" max="250" class="np-input np-num">
                </div>
                <div>
                    <label for="reg-activity" class="np-label">Tingkat Aktivitas</label>
                    <select id="reg-activity" name="activity_level" required class="np-input">
                        <option value="sedentary" @selected(old('activity_level') === 'sedentary')>Minim Aktivitas (Duduk/Meja)</option>
                        <option value="light" @selected(old('activity_level') === 'light')>Ringan (Olahraga 1–3x/minggu)</option>
                        <option value="moderate" @selected(old('activity_level', 'moderate') === 'moderate')>Sedang (Olahraga 3–5x/minggu)</option>
                        <option value="active" @selected(old('activity_level') === 'active')>Aktif (Olahraga 6–7x/minggu)</option>
                        <option value="very_active" @selected(old('activity_level') === 'very_active')>Sangat Aktif (Latihan Intens)</option>
                    </select>
                </div>
            </div>

            <fieldset>
                <legend class="np-label mb-2">Pilih Mode Program</legend>
                <div class="grid sm:grid-cols-3 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="goal" value="cutting" class="peer sr-only" @checked(old('goal', 'cutting') === 'cutting')>
                        <div class="rounded-lg border border-line-strong p-3.5 peer-checked:border-carbs peer-checked:bg-carbs-soft/60 transition">
                            <p class="font-semibold text-sm text-ink">Diet / Cutting</p>
                            <p class="text-xs text-ink-muted mt-0.5">Defisit kalori, protein tinggi.</p>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="goal" value="maintenance" class="peer sr-only" @checked(old('goal') === 'maintenance')>
                        <div class="rounded-lg border border-line-strong p-3.5 peer-checked:border-forest peer-checked:bg-forest-soft/70 transition">
                            <p class="font-semibold text-sm text-ink">Maintenance</p>
                            <p class="text-xs text-ink-muted mt-0.5">Kalori seimbang &amp; stabil.</p>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="goal" value="bulking" class="peer sr-only" @checked(old('goal') === 'bulking')>
                        <div class="rounded-lg border border-line-strong p-3.5 peer-checked:border-protein peer-checked:bg-protein-soft/70 transition">
                            <p class="font-semibold text-sm text-ink">Bulking</p>
                            <p class="text-xs text-ink-muted mt-0.5">Surplus bersih untuk otot.</p>
                        </div>
                    </label>
                </div>
            </fieldset>

            <button type="submit" class="np-btn-primary w-full">
                Daftar &amp; Hitung Target Gizi
            </button>
        </form>

        <p class="mt-5 text-center text-sm text-ink-muted">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-semibold text-forest underline underline-offset-2 hover:text-forest-hover">Masuk di sini</a>
        </p>
    </div>
</div>
@endsection
