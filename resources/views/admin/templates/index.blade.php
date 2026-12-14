@extends('layouts.app')

@section('title', 'Paket Menu Preset')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 pb-6 mb-6 border-b border-line np-enter">
    <div>
        <p class="np-kicker mb-1">Panel Admin · Kurasi Menu</p>
        <h1 class="font-bold text-2xl sm:text-3xl tracking-tight text-ink">Paket Menu Preset</h1>
        <p class="text-sm text-ink-muted mt-1 max-w-[60ch]">Susun template menu seharian siap pakai untuk mode Diet/Cutting, Maintenance, atau Bulking.</p>
    </div>
    <a href="{{ route('admin.templates.create') }}" class="np-btn-dark shrink-0">+ Buat Paket Preset</a>
</div>

{{-- Goal Filter Tabs --}}
<div class="flex flex-wrap items-center gap-2 mb-6 np-enter np-delay-1">
    <a href="{{ route('admin.templates.index') }}"
        class="min-h-10 inline-flex items-center px-3.5 rounded-lg text-xs font-semibold border transition {{ !$goal ? 'bg-ink text-white border-ink' : 'bg-surface text-ink-muted border-line-strong hover:text-ink' }}">
        Semua Paket
    </a>
    <a href="{{ route('admin.templates.index', ['goal' => 'cutting']) }}"
        class="min-h-10 inline-flex items-center px-3.5 rounded-lg text-xs font-semibold border transition {{ $goal === 'cutting' ? 'bg-carbs text-white border-carbs' : 'bg-surface text-ink-muted border-line-strong hover:text-ink' }}">
        Diet / Cutting
    </a>
    <a href="{{ route('admin.templates.index', ['goal' => 'maintenance']) }}"
        class="min-h-10 inline-flex items-center px-3.5 rounded-lg text-xs font-semibold border transition {{ $goal === 'maintenance' ? 'bg-forest text-white border-forest' : 'bg-surface text-ink-muted border-line-strong hover:text-ink' }}">
        Maintenance
    </a>
    <a href="{{ route('admin.templates.index', ['goal' => 'bulking']) }}"
        class="min-h-10 inline-flex items-center px-3.5 rounded-lg text-xs font-semibold border transition {{ $goal === 'bulking' ? 'bg-protein text-white border-protein' : 'bg-surface text-ink-muted border-line-strong hover:text-ink' }}">
        Bulking
    </a>
</div>

{{-- Editorial Menu Sheets --}}
<div class="grid lg:grid-cols-2 gap-5 np-enter np-delay-2">
    @forelse($templates as $tpl)
        @php
            $goalStyle = match ($tpl->goal) {
                'cutting' => 'bg-carbs-soft text-carbs border-carbs/20',
                'bulking' => 'bg-protein-soft text-protein border-protein/20',
                default => 'bg-forest-soft text-forest border-forest/20',
            };
        @endphp
        <article class="np-card flex flex-col justify-between overflow-hidden">
            {{-- Sheet Header --}}
            <div>
                <div class="px-6 pt-5 pb-4 border-b border-line flex items-start justify-between gap-4">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2.5 mb-2">
                            <span class="px-2 py-0.5 rounded border text-[11px] font-semibold uppercase tracking-[0.05em] {{ $goalStyle }}">
                                {{ $tpl->goalLabel() }}
                            </span>
                            <span class="inline-flex items-center gap-1.5 text-xs font-medium {{ $tpl->is_active ? 'text-forest' : 'text-ink-faint' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $tpl->is_active ? 'bg-forest' : 'bg-ink-faint' }}"></span>
                                {{ $tpl->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                        <h2 class="font-bold text-xl tracking-tight text-ink">{{ $tpl->name }}</h2>
                        @if($tpl->description)
                            <p class="text-sm text-ink-muted mt-1 max-w-[54ch]">{{ $tpl->description }}</p>
                        @endif
                    </div>

                    <div class="text-right shrink-0">
                        <p class="font-bold text-2xl sm:text-3xl tracking-tight text-ink np-num leading-none">{{ number_format($tpl->totalCalories(), 0, ',', '.') }}</p>
                        <p class="np-kicker mt-1">kcal / hari</p>
                    </div>
                </div>

                {{-- Typographic Macro Strip --}}
                <div class="px-6 py-2.5 bg-subtle/60 border-b border-line flex flex-wrap items-center justify-between gap-2 text-xs np-num">
                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1">
                        <span><strong class="font-semibold text-protein">Protein</strong> {{ $tpl->totalProtein() }}g</span>
                        <span><strong class="font-semibold text-carbs">Karbo</strong> {{ $tpl->totalCarbs() }}g</span>
                        <span><strong class="font-semibold text-fat">Lemak</strong> {{ $tpl->totalFat() }}g</span>
                    </div>
                    <span class="text-ink-faint">{{ $tpl->items->count() }} item menu</span>
                </div>

                {{-- Menu Items List --}}
                <ul class="divide-y divide-line px-6">
                    @foreach($tpl->items as $item)
                        <li class="py-3 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                @if($item->food)
                                    <img src="{{ $item->food->imageUrl() }}" alt="{{ $item->food->name }}" loading="lazy"
                                        class="w-9 h-9 rounded-lg object-cover shrink-0 border border-line bg-subtle">
                                @endif
                                <div class="min-w-0">
                                    <p class="text-sm font-medium text-ink truncate">{{ $item->food?->name }}</p>
                                    <p class="text-xs text-ink-faint">{{ $item->mealTypeLabel() }} · <span class="np-num">{{ $item->servings }}x</span></p>
                                </div>
                            </div>
                            <span class="text-xs font-semibold text-ink-muted np-num shrink-0">
                                {{ round(($item->food?->calories ?? 0) * $item->servings) }} kcal
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Footer Actions --}}
            <div class="px-6 py-3.5 bg-subtle/40 border-t border-line flex items-center justify-between gap-3">
                <a href="{{ route('admin.templates.edit', $tpl) }}" class="text-xs font-semibold text-forest underline underline-offset-2 hover:text-forest-hover">
                    Edit Paket Menu
                </a>
                <form method="POST" action="{{ route('admin.templates.destroy', $tpl) }}" onsubmit="return confirm('Hapus paket preset ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs font-semibold text-fat hover:underline cursor-pointer">Hapus</button>
                </form>
            </div>
        </article>
    @empty
        <div role="status" class="col-span-full np-card p-12 text-center">
            <h2 class="font-bold text-xl tracking-tight text-ink">Belum ada Paket Menu Preset</h2>
            <p class="text-sm text-ink-muted mt-1 mb-4">Susun paket menu pertama untuk membantu pengguna memulai meal plan dengan cepat.</p>
            <a href="{{ route('admin.templates.create') }}" class="np-btn-dark">+ Buat Paket Preset</a>
        </div>
    @endforelse
</div>

<div class="mt-6">
    {{ $templates->links() }}
</div>
@endsection
