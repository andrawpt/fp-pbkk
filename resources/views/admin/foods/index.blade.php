@extends('layouts.app')

@section('title', 'Kelola Katalog Makanan')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 pb-6 mb-6 border-b border-line np-enter">
    <div>
        <p class="np-kicker mb-1">Panel Admin · Master Data</p>
        <h1 class="font-bold text-2xl sm:text-3xl tracking-tight text-ink">Katalog Makanan</h1>
        <p class="text-sm text-ink-muted mt-1">Tambah, ubah, filter, atau hapus data makanan dan estimasi gizinya.</p>
    </div>
    <a href="{{ route('admin.foods.create') }}" class="np-btn-dark">+ Tambah Makanan Baru</a>
</div>

<div class="flex flex-wrap items-center gap-2 mb-4 np-enter np-delay-1">
    <a href="{{ route('admin.foods.index', array_filter(request()->except('source', 'page'))) }}"
        class="px-3.5 py-1.5 rounded-lg text-xs font-semibold border transition {{ !$source ? 'bg-ink text-white border-ink' : 'bg-surface text-ink-muted border-line-strong hover:text-ink' }}">
        Semua Makanan
    </a>
    <a href="{{ route('admin.foods.index', array_merge(request()->except('page'), ['source' => 'global'])) }}"
        class="px-3.5 py-1.5 rounded-lg text-xs font-semibold border transition {{ $source === 'global' ? 'bg-ink text-white border-ink' : 'bg-surface text-ink-muted border-line-strong hover:text-ink' }}">
        Katalog Global
    </a>
    <a href="{{ route('admin.foods.index', array_merge(request()->except('page'), ['source' => 'custom'])) }}"
        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs font-semibold border transition {{ $source === 'custom' ? 'bg-carbs text-white border-carbs' : 'bg-carbs-soft/60 text-carbs border-carbs/25 hover:bg-carbs-soft' }}">
        Usulan Custom User
        <span class="px-1.5 py-0.5 rounded bg-white/80 text-ink text-[11px] np-num">{{ $customCount }}</span>
    </a>
</div>

<form method="GET" action="{{ route('admin.foods.index') }}" class="np-card p-4 mb-5 grid sm:grid-cols-4 gap-3 np-enter np-delay-1">
    @if($source)
        <input type="hidden" name="source" value="{{ $source }}">
    @endif
    <input type="search" name="search" value="{{ $search }}" aria-label="Cari nama makanan" placeholder="Cari nama makanan…" class="np-input">
    <select name="category" aria-label="Filter kategori" class="np-input">
        <option value="">Semua Kategori</option>
        @foreach($categories as $key => $label)
            <option value="{{ $key }}" @selected($category === $key)>{{ $label }}</option>
        @endforeach
    </select>
    <select name="goal" aria-label="Filter target program" class="np-input">
        <option value="">Semua Target Program</option>
        <option value="cutting" @selected($goal === 'cutting')>Diet / Cutting</option>
        <option value="maintenance" @selected($goal === 'maintenance')>Maintenance</option>
        <option value="bulking" @selected($goal === 'bulking')>Bulking</option>
    </select>
    <div class="flex gap-2">
        <button type="submit" class="np-btn-dark flex-1">Filter</button>
        <a href="{{ route('admin.foods.index') }}" class="np-btn-secondary px-3">Reset</a>
    </div>
</form>

<div class="np-card overflow-hidden np-enter np-delay-2">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-subtle border-b border-line text-xs uppercase tracking-[0.05em] text-ink-faint">
                <tr>
                    <th class="px-4 py-3 font-semibold">Makanan &amp; Porsi</th>
                    <th class="px-4 py-3 font-semibold">Kategori</th>
                    <th class="px-4 py-3 text-right font-semibold">Kalori</th>
                    <th class="px-4 py-3 text-right font-semibold hidden md:table-cell">P / K / L</th>
                    <th class="px-4 py-3 text-right font-semibold">Harga Est.</th>
                    <th class="px-4 py-3 text-right font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse($foods as $food)
                    <tr class="hover:bg-subtle/50 transition">
                        <td class="px-4 py-3.5">
                            <div class="flex items-center gap-3">
                                <img src="{{ $food->imageUrl() }}" alt="{{ $food->name }}" loading="lazy"
                                    class="w-11 h-11 rounded-lg object-cover shrink-0 border border-line bg-subtle">
                                <div class="min-w-0">
                                    <p class="font-semibold text-ink">{{ $food->name }}</p>
                                    <p class="text-xs text-ink-muted">{{ $food->serving_size }} @if($food->user_id) · <span class="text-carbs">Custom ({{ $food->user?->name }})</span>@endif</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3.5 text-xs font-medium text-ink-muted">{{ $food->categoryLabel() }}</td>
                        <td class="px-4 py-3.5 text-right font-semibold text-ink np-num">{{ round($food->calories) }} kcal</td>
                        <td class="px-4 py-3.5 text-right text-xs text-ink-muted hidden md:table-cell np-num">
                            {{ $food->protein }}g / {{ $food->carbs }}g / {{ $food->fat }}g
                        </td>
                        <td class="px-4 py-3.5 text-right text-xs text-ink-muted np-num">
                            {{ $food->estimated_price ? 'Rp'.number_format($food->estimated_price, 0, ',', '.') : '–' }}
                        </td>
                        <td class="px-4 py-3.5 text-right whitespace-nowrap">
                            @if($food->user_id !== null)
                                <form method="POST" action="{{ route('admin.foods.promote', $food) }}" class="inline mr-2.5">
                                    @csrf
                                    <button type="submit" class="text-xs font-semibold text-carbs underline underline-offset-2 cursor-pointer">Setujui Global</button>
                                </form>
                            @endif
                            <a href="{{ route('admin.foods.edit', $food) }}" class="text-xs font-semibold text-forest underline underline-offset-2 mr-3">Edit</a>
                            <form method="POST" action="{{ route('admin.foods.destroy', $food) }}" class="inline" onsubmit="return confirm('Hapus makanan ini dari katalog?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-fat hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-ink-muted">Tidak ada makanan ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-4 py-3 border-t border-line">
        {{ $foods->links() }}
    </div>
</div>
@endsection
