<?php

namespace App\Http\Controllers\Admin;

use App\Models\Visit;
use Illuminate\Http\Request;

class VisitStatsController extends BaseController
{
    public function index(Request $request)
    {
        $period = $request->query('period', '7');

        $totalVisits = Visit::count();
        $uniqueVisitors = Visit::distinct('ip_address')->count('ip_address');
        $todayVisits = Visit::today()->count();
        $todayUnique = Visit::today()->distinct('ip_address')->count('ip_address');

        $days = (int) $period;
        $chartData = Visit::selectRaw("DATE(visited_at) as date, COUNT(*) as visits, COUNT(DISTINCT ip_address) as uniques")
            ->where('visited_at', '>=', now()->subDays($days))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $topPages = Visit::selectRaw("page, COUNT(*) as visits, COUNT(DISTINCT ip_address) as uniques")
            ->where('visited_at', '>=', now()->subDays($days))
            ->groupBy('page')
            ->orderByDesc('visits')
            ->limit(20)
            ->get();

        $total = $topPages->sum('visits');

        return view('admin.cruds.visits.index', compact(
            'totalVisits', 'uniqueVisitors', 'todayVisits', 'todayUnique',
            'chartData', 'topPages', 'period', 'days', 'total'
        ));
    }
}
