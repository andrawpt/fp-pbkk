<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Pola Makan & Gizi - NutriPlan</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1e293b;
            margin: 0;
            padding: 18px;
        }
        .header {
            border-bottom: 2px solid #059669;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .title {
            font-size: 18px;
            font-weight: bold;
            color: #064e3b;
            margin: 0 0 4px 0;
        }
        .subtitle {
            font-size: 11px;
            color: #475569;
            margin: 0;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 14px;
            border-collapse: collapse;
        }
        .meta-table td {
            padding: 4px 6px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
        }
        .summary-grid {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        .summary-grid td {
            width: 25%;
            border: 1px solid #cbd5e1;
            padding: 8px;
            text-align: center;
            background: #f0fdf4;
        }
        .summary-label {
            font-size: 9px;
            text-transform: uppercase;
            color: #475569;
            display: block;
        }
        .summary-val {
            font-size: 13px;
            font-weight: bold;
            color: #0f172a;
        }
        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        table.data th {
            background: #059669;
            color: #ffffff;
            padding: 7px 6px;
            font-size: 10px;
            text-align: left;
            border: 1px solid #047857;
        }
        table.data td {
            padding: 6px;
            border: 1px solid #cbd5e1;
            font-size: 10px;
        }
        table.data tr:nth-child(even) td {
            background: #f8fafc;
        }
        .text-right {
            text-align: right;
        }
        .total-row td {
            background: #fef3c7 !important;
            font-weight: bold;
            font-size: 11px;
            border-top: 2px solid #d97706;
        }
        .footer {
            margin-top: 18px;
            font-size: 9px;
            color: #64748b;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="width: 44px; vertical-align: middle; padding-right: 10px;">
                    @if(file_exists(public_path('images/nutriplan-logo.jpg')))
                        <img src="{{ public_path('images/nutriplan-logo.jpg') }}" alt="NutriPlan" style="width: 40px; height: 40px;">
                    @endif
                </td>
                <td style="vertical-align: middle;">
                    <p class="title">LAPORAN MONITORING POLA MAKAN &amp; GIZI</p>
                    <p class="subtitle">NutriPlan &bull; Periode {{ \Carbon\Carbon::parse($startDate)->format('d-m-Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d-m-Y') }}</p>
                </td>
            </tr>
        </table>
    </div>

    <table class="meta-table">
        <tr>
            <td><strong>Nama Pengguna:</strong> {{ $targetUser->name }}</td>
            <td><strong>Program:</strong> {{ $targetUser->goalLabel() }}</td>
        </tr>
        <tr>
            <td><strong>Target Kalori Harian:</strong> {{ number_format($targetUser->daily_calorie_target, 0, ',', '.') }} kcal</td>
            <td><strong>Target Makro:</strong> P {{ $targetUser->daily_protein_target }}g / K {{ $targetUser->daily_carbs_target }}g / L {{ $targetUser->daily_fat_target }}g</td>
        </tr>
    </table>

    <table class="summary-grid">
        <tr>
            <td>
                <span class="summary-label">Rata-rata Kalori/Hari</span>
                <span class="summary-val">{{ number_format($summary['avg_calories'], 0, ',', '.') }} kcal</span>
            </td>
            <td>
                <span class="summary-label">Rata-rata Protein/Hari</span>
                <span class="summary-val">{{ $summary['avg_protein'] }} g</span>
            </td>
            <td>
                <span class="summary-label">Rata-rata Karbo/Hari</span>
                <span class="summary-val">{{ $summary['avg_carbs'] }} g</span>
            </td>
            <td>
                <span class="summary-label">Total Air Minum</span>
                <span class="summary-val">{{ number_format($summary['total_water_ml'], 0, ',', '.') }} ml</span>
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 13%;">Tanggal</th>
                <th style="width: 13%;">Waktu</th>
                <th style="width: 35%;">Makanan &amp; Porsi</th>
                <th class="text-right" style="width: 10%;">Kalori</th>
                <th class="text-right" style="width: 8%;">Protein</th>
                <th class="text-right" style="width: 8%;">Karbo</th>
                <th class="text-right" style="width: 8%;">Lemak</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $i => $log)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $log->logged_date->format('d-m-Y') }}</td>
                    <td>{{ $log->mealTypeLabel() }}</td>
                    <td>{{ $log->food_name }} ({{ $log->servings }}x {{ $log->serving_label }})</td>
                    <td class="text-right">{{ round($log->calories) }} kcal</td>
                    <td class="text-right">{{ $log->protein }}g</td>
                    <td class="text-right">{{ $log->carbs }}g</td>
                    <td class="text-right">{{ $log->fat }}g</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center; padding: 14px;">Belum ada data catatan makan pada periode ini.</td>
                </tr>
            @endforelse
            @if($logs->isNotEmpty())
                <tr class="total-row">
                    <td colspan="4" class="text-right">TOTAL ASUPAN PERIODE</td>
                    <td class="text-right">{{ number_format($summary['total_calories'], 0, ',', '.') }} kcal</td>
                    <td class="text-right">{{ $summary['total_protein'] }}g</td>
                    <td class="text-right">{{ $summary['total_carbs'] }}g</td>
                    <td class="text-right">{{ $summary['total_fat'] }}g</td>
                </tr>
            @endif
        </tbody>
    </table>

    @if($weightLogs->isNotEmpty())
        <p style="font-weight: bold; margin-bottom: 6px;">Ringkasan Berat Badan Periode Ini:</p>
        <table class="data">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th class="text-right">Berat Badan (kg)</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($weightLogs as $wl)
                    <tr>
                        <td>{{ $wl->logged_date->format('d-m-Y') }}</td>
                        <td class="text-right">{{ $wl->weight_kg }} kg</td>
                        <td>{{ $wl->notes ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="footer">
        Dicetak otomatis oleh NutriPlan pada {{ $generatedAt->format('d-m-Y H:i') }}
    </div>
</body>
</html>
