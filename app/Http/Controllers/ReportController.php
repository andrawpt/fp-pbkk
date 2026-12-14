<?php

namespace App\Http\Controllers;

use App\Models\MealLog;
use App\Models\User;
use App\Models\WaterLog;
use App\Models\WeightLog;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $data = $this->buildReportData($request);

        $availableUsers = $request->user()->isAdmin()
            ? User::orderBy('name')->get(['id', 'name', 'email', 'goal'])
            : collect();

        return view('reports.index', array_merge($data, [
            'availableUsers' => $availableUsers,
            'mealTypes' => MealLog::mealTypes(),
        ]));
    }

    public function exportPdf(Request $request): Response
    {
        $data = $this->buildReportData($request);

        $pdf = Pdf::loadView('reports.pdf', $data)
            ->setPaper('a4', 'portrait');

        $filename = 'laporan-gizi-'
            .str($data['targetUser']->name)->slug()
            .'-'
            .$data['startDate']
            .'-sd-'
            .$data['endDate']
            .'.pdf';

        return $pdf->download($filename);
    }

    /**
     * @return array<string, mixed>
     */
    private function buildReportData(Request $request): array
    {
        $authUser = $request->user();
        $targetUser = $authUser;

        if ($authUser->isAdmin() && $request->filled('user_id')) {
            $found = User::find($request->query('user_id'));
            if ($found) {
                $targetUser = $found;
            }
        }

        $startDate = $request->query('start_date', Carbon::today()->subDays(6)->toDateString());
        $endDate = $request->query('end_date', Carbon::today()->toDateString());
        $mealType = $request->query('meal_type');

        try {
            $start = Carbon::parse($startDate);
            $end = Carbon::parse($endDate);
            if ($start->gt($end)) {
                [$start, $end] = [$end, $start];
            }
            $startDate = $start->toDateString();
            $endDate = $end->toDateString();
        } catch (\Throwable) {
            $start = Carbon::today()->subDays(6);
            $end = Carbon::today();
            $startDate = $start->toDateString();
            $endDate = $end->toDateString();
        }

        $query = MealLog::where('user_id', $targetUser->id)
            ->whereBetween('logged_date', [$startDate, $endDate])
            ->orderBy('logged_date')
            ->orderByRaw("CASE meal_type WHEN 'breakfast' THEN 1 WHEN 'lunch' THEN 2 WHEN 'snack' THEN 3 WHEN 'dinner' THEN 4 ELSE 5 END");

        if ($mealType && array_key_exists($mealType, MealLog::mealTypes())) {
            $query->where('meal_type', $mealType);
        }

        $logs = $query->get();

        $daysCount = max(1, $logs->pluck('logged_date')->map(fn ($d) => $d->toDateString())->unique()->count());

        $summary = [
            'total_entries' => $logs->count(),
            'active_days' => $logs->pluck('logged_date')->map(fn ($d) => $d->toDateString())->unique()->count(),
            'total_calories' => round((float) $logs->sum('calories'), 1),
            'total_protein' => round((float) $logs->sum('protein'), 1),
            'total_carbs' => round((float) $logs->sum('carbs'), 1),
            'total_fat' => round((float) $logs->sum('fat'), 1),
            'total_fiber' => round((float) $logs->sum('fiber'), 1),
            'avg_calories' => round((float) $logs->sum('calories') / $daysCount, 1),
            'avg_protein' => round((float) $logs->sum('protein') / $daysCount, 1),
            'avg_carbs' => round((float) $logs->sum('carbs') / $daysCount, 1),
            'avg_fat' => round((float) $logs->sum('fat') / $daysCount, 1),
            'total_water_ml' => (int) WaterLog::where('user_id', $targetUser->id)
                ->whereBetween('logged_date', [$startDate, $endDate])
                ->sum('amount_ml'),
        ];

        $weightLogs = WeightLog::where('user_id', $targetUser->id)
            ->whereBetween('logged_date', [$startDate, $endDate])
            ->orderBy('logged_date')
            ->get();

        return [
            'targetUser' => $targetUser,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'mealType' => $mealType,
            'logs' => $logs,
            'summary' => $summary,
            'weightLogs' => $weightLogs,
            'generatedAt' => Carbon::now(),
        ];
    }
}
