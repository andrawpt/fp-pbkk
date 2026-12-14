@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
<div class="max-w-md mx-auto px-4 py-14 np-enter">
    <div class="np-card p-6 sm:p-8">
        <div class="mb-6">
            <p class="np-kicker text-forest mb-1">Akses Akun</p>
            <h1 class="font-bold text-2xl sm:text-3xl tracking-tight text-ink">Masuk ke NutriPlan</h1>
            <p class="text-sm text-ink-muted mt-1.5">Lanjutkan pemantauan pola makan dan target gizi harianmu.</p>
        </div>

        @if(session('success'))
            <div role="status" class="mb-4 rounded-lg bg-forest-soft border border-forest/20 px-3.5 py-2.5 text-xs text-forest">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div role="alert" class="mb-4 rounded-lg bg-fat-soft border border-fat/25 px-3.5 py-2.5 text-xs text-fat">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="np-label">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                    class="np-input" placeholder="nama@email.com">
            </div>

            <div>
                <label for="password" class="np-label">Password</label>
                <input id="password" name="password" type="password" required autocomplete="current-password"
                    class="np-input" placeholder="Masukkan password">
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="inline-flex items-center gap-2 text-ink-muted cursor-pointer">
                    <input type="checkbox" name="remember" class="w-4 h-4 rounded border-line-strong text-forest focus:ring-forest">
                    <span>Ingat sesi saya</span>
                </label>
            </div>

            <button type="submit" class="np-btn-primary w-full">
                Masuk ke Dashboard
            </button>
        </form>

        <p class="mt-5 text-center text-sm text-ink-muted">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-semibold text-forest underline underline-offset-2 hover:text-forest-hover">Daftar sekarang</a>
        </p>

        {{-- Demo Accounts --}}
        <div class="mt-6 pt-5 border-t border-line">
            <p class="np-kicker mb-2.5">Akun Demo Tersedia</p>
            <div class="grid grid-cols-2 gap-2.5 text-xs">
                <div class="rounded-lg bg-subtle border border-line p-3">
                    <p class="font-semibold text-ink">Role User</p>
                    <p class="text-ink-muted truncate mt-0.5">user@nutriplan.test</p>
                    <p class="text-ink-faint np-num">password123</p>
                </div>
                <div class="rounded-lg bg-ink text-white p-3">
                    <p class="font-semibold">Role Admin</p>
                    <p class="text-white/80 truncate mt-0.5">admin@nutriplan.test</p>
                    <p class="text-white/60 np-num">password123</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
