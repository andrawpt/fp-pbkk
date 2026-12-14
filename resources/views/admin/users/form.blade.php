@extends('layouts.app')

@section('title', $isEdit ? 'Edit Pengguna' : 'Tambah Pengguna')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="pb-5 mb-6 border-b border-line np-enter">
        <a href="{{ route('admin.users.index') }}" class="text-xs font-semibold text-forest underline underline-offset-2">&larr; Kembali ke Daftar Pengguna</a>
        <h1 class="font-bold text-2xl sm:text-3xl tracking-tight text-ink mt-2">{{ $isEdit ? 'Edit Pengguna' : 'Tambah Pengguna Baru' }}</h1>
    </div>

    <div class="np-card p-6 np-enter np-delay-1">
        <form method="POST" action="{{ $isEdit ? route('admin.users.update', $managedUser) : route('admin.users.store') }}" class="space-y-4">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="au-name" class="np-label">Nama Lengkap</label>
                    <input id="au-name" type="text" name="name" value="{{ old('name', $managedUser->name) }}" required class="np-input">
                </div>
                <div>
                    <label for="au-email" class="np-label">Email</label>
                    <input id="au-email" type="email" name="email" value="{{ old('email', $managedUser->email) }}" required class="np-input">
                </div>
            </div>

            <div class="grid sm:grid-cols-3 gap-4">
                <div>
                    <label for="au-pass" class="np-label">Password {{ $isEdit ? '(Opsional)' : '' }}</label>
                    <input id="au-pass" type="password" name="password" {{ $isEdit ? '' : 'required' }} minlength="8" placeholder="{{ $isEdit ? 'Kosongkan jika tetap' : 'Min. 8 karakter' }}" class="np-input">
                </div>
                <div>
                    <label for="au-role" class="np-label">Role</label>
                    <select id="au-role" name="role" required class="np-input">
                        <option value="user" @selected(old('role', $managedUser->role ?? 'user') === 'user')>User</option>
                        <option value="admin" @selected(old('role', $managedUser->role) === 'admin')>Admin</option>
                    </select>
                </div>
                <div>
                    <label for="au-goal" class="np-label">Program</label>
                    <select id="au-goal" name="goal" required class="np-input">
                        <option value="cutting" @selected(old('goal', $managedUser->goal) === 'cutting')>Diet / Cutting</option>
                        <option value="maintenance" @selected(old('goal', $managedUser->goal ?? 'maintenance') === 'maintenance')>Maintenance</option>
                        <option value="bulking" @selected(old('goal', $managedUser->goal) === 'bulking')>Bulking</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-1">
                <div>
                    <label for="au-cal" class="np-label">Target Kalori</label>
                    <input id="au-cal" type="number" name="daily_calorie_target" value="{{ old('daily_calorie_target', $managedUser->daily_calorie_target ?? 2000) }}" required class="np-input np-num">
                </div>
                <div>
                    <label for="au-pro" class="np-label">Protein (g)</label>
                    <input id="au-pro" type="number" name="daily_protein_target" value="{{ old('daily_protein_target', $managedUser->daily_protein_target ?? 130) }}" required class="np-input np-num">
                </div>
                <div>
                    <label for="au-carb" class="np-label">Karbo (g)</label>
                    <input id="au-carb" type="number" name="daily_carbs_target" value="{{ old('daily_carbs_target', $managedUser->daily_carbs_target ?? 220) }}" required class="np-input np-num">
                </div>
                <div>
                    <label for="au-fat" class="np-label">Lemak (g)</label>
                    <input id="au-fat" type="number" name="daily_fat_target" value="{{ old('daily_fat_target', $managedUser->daily_fat_target ?? 65) }}" required class="np-input np-num">
                </div>
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="np-btn-dark">{{ $isEdit ? 'Simpan Perubahan' : 'Buat Pengguna' }}</button>
                <a href="{{ route('admin.users.index') }}" class="np-btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
