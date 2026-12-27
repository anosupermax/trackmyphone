<?php

namespace App\Http\Controllers;

use App\Models\LocationHistory;
use App\Models\PhoneReport;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $stats = [
            'total_reports' => $user->phoneReports()->count(),
            'active_demos' => $user->phoneReports()->where('simulation_status', PhoneReport::STATUS_ACTIVE)->count(),
            'completed_reports' => $user->phoneReports()->where('simulation_status', PhoneReport::STATUS_COMPLETED)->count(),
            'simulated_updates' => LocationHistory::query()
                ->whereHas('phoneReport', fn ($query) => $query->where('user_id', $user->id))
                ->count(),
        ];

        $recentReports = $user->phoneReports()
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard', [
            'user' => $user,
            'stats' => $stats,
            'recentReports' => $recentReports,
        ]);
    }
}
