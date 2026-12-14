@extends('layouts.app')

@section('title', 'Kelola Pengguna')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 pb-6 mb-6 border-b border-line np-enter">
    <div>
        <p class="np-kicker mb-1">Panel Admin · Manajemen Akun</p>
        <h1 class="font-bold text-2xl sm:text-3xl tracking-tight text-ink">Kelola Pengguna</h1>
        <p class="text-sm text-ink-muted mt-1">Manajemen akun Admin &amp; User, target program, serta histori log makan.</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="np-btn-dark">+ Tambah Pengguna</a>
</div>

<form method="GET" action="{{ route('admin.users.index') }}" class="np-card p-4 mb-5 grid sm:grid-cols-4 gap-3 np-enter np-delay-1">
    <input type="search" name="search" value="{{ $search }}" aria-label="Cari nama atau email" placeholder="Cari nama atau email…" class="np-input">
    <select name="role" aria-label="Filter role" class="np-input">
        <option value="">Semua Role</option>
        <option value="admin" @selected($role === 'admin')>Admin</option>
        <option value="user" @selected($role === 'user')>User</option>
    </select>
    <select name="goal" aria-label="Filter program" class="np-input">
        <option value="">Semua Program</option>
        <option value="cutting" @selected($goal === 'cutting')>Diet / Cutting</option>
        <option value="maintenance" @selected($goal === 'maintenance')>Maintenance</option>
        <option value="bulking" @selected($goal === 'bulking')>Bulking</option>
    </select>
    <div class="flex gap-2">
        <button type="submit" class="np-btn-dark flex-1">Filter</button>
        <a href="{{ route('admin.users.index') }}" class="np-btn-secondary px-3">Reset</a>
    </div>
</form>

<div class="np-card overflow-hidden np-enter np-delay-2">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-subtle border-b border-line text-xs uppercase tracking-[0.05em] text-ink-faint">
                <tr>
                    <th class="px-4 py-3 font-semibold">Pengguna</th>
                    <th class="px-4 py-3 font-semibold">Role</th>
                    <th class="px-4 py-3 font-semibold">Program &amp; Target</th>
                    <th class="px-4 py-3 text-right font-semibold hidden md:table-cell">Aktivitas</th>
                    <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse($users as $u)
                    <tr class="hover:bg-subtle/50 transition">
                        <td class="px-4 py-3.5">
                            <p class="font-semibold text-ink"><bdi>{{ $u->name }}</bdi></p>
                            <p class="text-xs text-ink-faint">{{ $u->email }}</p>
                        </td>
                        <td class="px-4 py-3.5">
                            <span class="px-2 py-0.5 rounded text-[11px] font-semibold uppercase tracking-[0.04em] {{ $u->isAdmin() ? 'bg-ink text-white' : 'bg-forest-soft text-forest' }}">{{ $u->role }}</span>
                        </td>
                        <td class="px-4 py-3.5 text-xs">
                            <p class="font-semibold text-ink">{{ $u->goalLabel() }}</p>
                            <p class="text-ink-muted np-num">{{ $u->daily_calorie_target }} kcal · P {{ $u->daily_protein_target }}g</p>
                        </td>
                        <td class="px-4 py-3.5 text-right text-xs text-ink-muted hidden md:table-cell np-num">
                            {{ $u->meal_logs_count }} log · {{ $u->meal_plans_count }} plan
                        </td>
                        <td class="px-4 py-3.5 text-right whitespace-nowrap">
                            <a href="{{ route('admin.users.edit', $u) }}" class="text-xs font-semibold text-ink underline underline-offset-2 mr-2.5">Edit</a>
                            @if($u->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="inline" onsubmit="return confirm('Hapus pengguna ini beserta seluruh catatannya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-fat hover:underline cursor-pointer">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-10 text-center text-ink-muted">Tidak ada pengguna ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-4 py-3 border-t border-line">
        {{ $users->links() }}
    </div>
</div>
@endsection
