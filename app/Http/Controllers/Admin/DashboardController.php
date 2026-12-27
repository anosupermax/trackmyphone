<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use App\Models\DemoLocation;
use App\Models\LocationHistory;
use App\Models\PhoneReport;
use App\Models\User;
use App\Models\WebsiteVisit;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $stats = [
            'total_users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'total_reports' => PhoneReport::count(),
            'active_simulations' => PhoneReport::where('simulation_status', PhoneReport::STATUS_ACTIVE)->count(),
            'paused_simulations' => PhoneReport::where('simulation_status', PhoneReport::STATUS_PAUSED)->count(),
            'completed_reports' => PhoneReport::where('simulation_status', PhoneReport::STATUS_COMPLETED)->count(),
            'total_updates' => LocationHistory::count(),
            'total_locations' => DemoLocation::count(),
            'active_locations' => DemoLocation::where('is_active', true)->count(),
            'states_covered' => DemoLocation::query()->distinct()->count('state'),
            'reports_last_7_days' => PhoneReport::where('created_at', '>=', now()->subDays(7))->count(),
            'visitors_today' => WebsiteVisit::whereDate('visited_date', today())->count(),
            'total_visits' => WebsiteVisit::count(),
            'total_admins' => AdminUser::count(),
        ];

        $recentReports = PhoneReport::with('user')
            ->withCount('locationHistory')
            ->latest()
            ->limit(6)
            ->get();

        $recentUsers = User::withCount('phoneReports')
            ->latest()
            ->limit(5)
            ->get();

        $recentUpdates = LocationHistory::with('phoneReport.user')
            ->latest('simulated_at')
            ->limit(6)
            ->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentReports' => $recentReports,
            'recentUsers' => $recentUsers,
            'recentUpdates' => $recentUpdates,
        ]);
    }
}
