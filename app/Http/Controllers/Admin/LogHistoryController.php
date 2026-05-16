<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin\LogHistroy;
use Illuminate\Http\Request;

class LogHistoryController extends Controller
{
    public function Grid(Request $request)
    {
        $year = (int) $request->get('year', now()->year);

        $monthlyCounts = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthlyCounts[$m] = LogHistroy::whereYear('created_at', $year)
                ->whereMonth('created_at', $m)
                ->count();
        }

        $totalCount = array_sum($monthlyCounts);
        $availableYears = LogHistroy::selectRaw("YEAR(created_at) as y")
            ->groupBy('y')
            ->orderByDesc('y')
            ->pluck('y')
            ->map(fn ($y) => (int) $y)
            ->all();

        if (empty($availableYears)) {
            $availableYears = [now()->year];
        }

        return view('admin.pages.log_history.grid', compact('monthlyCounts', 'totalCount', 'year', 'availableYears'));
    }

    public function Month(Request $request)
    {
        $year = (int) $request->get('year', now()->year);
        $month = (int) $request->get('month', now()->month);
        $monthName = date('F', mktime(0, 0, 0, $month, 1));

        $logs = LogHistroy::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->orderByDesc('created_at')
            ->get();

        return view('admin.pages.log_history.month', compact('logs', 'year', 'month', 'monthName'));
    }
}
