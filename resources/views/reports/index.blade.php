@extends('layouts.app')

@section('title', 'Laporan Gizi & PDF')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 pb-6 mb-6 border-b border-line np-enter">
    <div>
        <p class="np-kicker text-forest mb-1">Rekapitulasi &amp; Cetak</p>
        <h1 class="font-bold text-2xl sm:text-3xl tracking-tight text-ink">Laporan Pola Makan &amp; PDF</h1>
        <p class="text-sm text-ink-muted mt-1">Rekapitulasi kalori, makronutrisi, dan histori makan berdasarkan periode tanggal.</p>
    </div>
    <a href="{{ route('reports.pdf', request()->query()) }}" class="np-btn-danger">
        Unduh Laporan PDF
    </a>
</div>

<form method="GET" action="{{ route('reports.index') }}" class="np-card p-4 mb-6 grid sm:grid-cols-2 lg:grid-cols-5 gap-3 np-enter np-delay-1">
    <div>
        <label for="r-start" class="np-label">Dari Tanggal</label>
        <input id="r-start" type="date" name="start_date" value="{{ $startDate }}" class="np-input np-num">
    </div>
    <div>
        <label for="r-end" class="np-label">Sampai Tanggal</label>
        <input id="r-end" type="date" name="end_date" value="{{ $endDate }}" class="np-input np-num">
    </div>
    <div>
        <label for="r-mt" class="np-label">Waktu Makan</label>
        <select id="r-mt" name="meal_type" class="np-input">
            <option value="">Semua Waktu</option>
            @foreach($mealTypes as $key => $label)
                <option value="{{ $key }}" @selected($mealType === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    @if(auth()->user()->isAdmin() && $availableUsers->isNotEmpty())
        <div>
            <label for="r-user" class="np-label">Pengguna (Admin)</label>
            <select id="r-user" name="user_id" class="np-input">
                @foreach($availableUsers as $u)
                    <option value="{{ $u->id }}" @selected($targetUser->id === $u->id)>{{ $u->name }} ({{ $u->goal }})</option>
                @endforeach
            </select>
        </div>
    @endif
    <div class="flex items-end">
        <button type="submit" class="np-btn-dark w-full">Tampilkan Laporan</button>
    </div>
</form>

<div class="grid grid-cols-2 lg:grid-cols-5 gap-3.5 mb-6 np-enter np-delay-2">
    <div class="np-card p-4">
        <p class="np-kicker">Total Kalori</p>
        <p class="font-bold text-2xl tracking-tight text-ink np-num mt-0.5">{{ number_format($summary['total_calories'], 0, ',', '.') }} <span class="font-sans text-xs font-normal text-ink-faint">kcal</span></p>
        <p class="text-xs text-ink-muted np-num">Rata-rata {{ number_format($summary['avg_calories'], 0, ',', '.') }} / hari</p>
    </div>
    <div class="np-card p-4">
        <p class="np-kicker text-protein">Total Protein</p>
        <p class="font-bold text-2xl tracking-tight text-ink np-num mt-0.5">{{ $summary['total_protein'] }} g</p>
        <p class="text-xs text-ink-muted np-num">Rata-rata {{ $summary['avg_protein'] }}g / hari</p>
    </div>
    <div class="np-card p-4">
        <p class="np-kicker text-carbs">Total Karbohidrat</p>
        <p class="font-bold text-2xl tracking-tight text-ink np-num mt-0.5">{{ $summary['total_carbs'] }} g</p>
        <p class="text-xs text-ink-muted np-num">Rata-rata {{ $summary['avg_carbs'] }}g / hari</p>
    </div>
    <div class="np-card p-4">
        <p class="np-kicker text-fat">Total Lemak</p>
        <p class="font-bold text-2xl tracking-tight text-ink np-num mt-0.5">{{ $summary['total_fat'] }} g</p>
        <p class="text-xs text-ink-muted np-num">Rata-rata {{ $summary['avg_fat'] }}g / hari</p>
    </div>
    <div class="np-card p-4 col-span-2 lg:col-span-1">
        <p class="np-kicker text-water">Total Air Minum</p>
        <p class="font-bold text-2xl tracking-tight text-ink np-num mt-0.5">{{ number_format($summary['total_water_ml'], 0, ',', '.') }} <span class="font-sans text-xs font-normal text-ink-faint">ml</span></p>
        <p class="text-xs text-ink-muted np-num">{{ $summary['active_days'] }} hari tercatat</p>
    </div>
</div>

<div class="np-card overflow-hidden np-enter np-delay-3">
    <div class="px-5 py-4 border-b border-line flex flex-wrap items-baseline justify-between gap-2">
        <div>
            <h2 class="text-base font-semibold text-ink">Rincian Asupan — <bdi>{{ $targetUser->name }}</bdi></h2>
            <p class="text-xs text-ink-muted np-num">Periode {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }} – {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }} · Mode {{ $targetUser->goalLabel() }}</p>
        </div>
        <span class="text-xs font-semibold text-ink-faint np-num">{{ $summary['total_entries'] }} catatan</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-subtle border-b border-line text-xs uppercase tracking-[0.05em] text-ink-faint">
                <tr>
                    <th class="px-4 py-3 font-semibold">No</th>
                    <th class="px-4 py-3 font-semibold">Tanggal</th>
                    <th class="px-4 py-3 font-semibold">Waktu</th>
                    <th class="px-4 py-3 font-semibold">Makanan</th>
                    <th class="px-4 py-3 text-right font-semibold">Kalori</th>
                    <th class="px-4 py-3 text-right font-semibold">Protein</th>
                    <th class="px-4 py-3 text-right font-semibold">Karbo</th>
                    <th class="px-4 py-3 text-right font-semibold">Lemak</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse($logs as $idx => $log)
                    <tr class="hover:bg-subtle/50">
                        <td class="px-4 py-2.5 text-ink-faint np-num">{{ $idx + 1 }}</td>
                        <td class="px-4 py-2.5 whitespace-nowrap np-num">{{ $log->logged_date->format('d-m-Y') }}</td>
                        <td class="px-4 py-2.5">{{ $log->mealTypeLabel() }}</td>
                        <td class="px-4 py-2.5">
                            <span class="font-medium text-ink">{{ $log->food_name }}</span>
                            <span class="text-xs text-ink-faint np-num">({{ $log->servings }}x)</span>
                        </td>
                        <td class="px-4 py-2.5 text-right font-semibold np-num">{{ round($log->calories) }} kcal</td>
                        <td class="px-4 py-2.5 text-right np-num">{{ $log->protein }}g</td>
                        <td class="px-4 py-2.5 text-right np-num">{{ $log->carbs }}g</td>
                        <td class="px-4 py-2.5 text-right np-num">{{ $log->fat }}g</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-10 text-center text-ink-muted">Tidak ada data catatan makan pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
            @if($logs->isNotEmpty())
                <tfoot class="bg-forest-soft font-semibold text-ink border-t-2 border-forest/25 np-num">
                    <tr>
                        <td colspan="4" class="px-4 py-3 text-right uppercase text-xs tracking-[0.04em]">Total Periode</td>
                        <td class="px-4 py-3 text-right">{{ number_format($summary['total_calories'], 0, ',', '.') }} kcal</td>
                        <td class="px-4 py-3 text-right">{{ $summary['total_protein'] }}g</td>
                        <td class="px-4 py-3 text-right">{{ $summary['total_carbs'] }}g</td>
                        <td class="px-4 py-3 text-right">{{ $summary['total_fat'] }}g</td>
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>
</div>
@endsection
