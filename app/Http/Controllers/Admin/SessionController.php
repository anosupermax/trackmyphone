<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PhoneReport;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SessionController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'status' => (string) $request->input('status'),
            'state' => (string) $request->input('state'),
            'q' => trim((string) $request->input('q')),
        ];

        $sessions = PhoneReport::query()
            ->with('user')
            ->withCount(['locationHistory as updates_count'])
            ->whereNotNull('current_latitude')
            ->when(in_array($filters['status'], ReportController::STATUSES, true), fn (Builder $query) => $query->where('simulation_status', $filters['status']))
            ->when(in_array($filters['state'], config('nigeria.states'), true), fn (Builder $query) => $query->where('state', $filters['state']))
            ->when($filters['q'] !== '', function (Builder $query) use ($filters) {
                $search = $filters['q'];
                $reportId = preg_match('/TMP-?0*(\d+)/i', $search, $matches) ? (int) $matches[1] : null;

                $query->where(function (Builder $inner) use ($search, $reportId) {
                    if ($reportId !== null) {
                        $inner->orWhere('id', $reportId);
                    }

                    $inner->orWhere('tracking_id', 'like', "%{$search}%")
                        ->orWhere('phone_brand', 'like', "%{$search}%")
                        ->orWhere('phone_model', 'like', "%{$search}%")
                        ->orWhere('current_city', 'like', "%{$search}%")
                        ->orWhereHas('user', function (Builder $userQuery) use ($search) {
                            $userQuery->where('full_name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            })
            ->orderByDesc('last_simulated_at')
            ->paginate(12)
            ->withQueryString();

        return view('admin.sessions.index', [
            'sessions' => $sessions,
            'filters' => $filters,
            'states' => config('nigeria.states'),
        ]);
    }

    public function destroy(PhoneReport $session): RedirectResponse
    {
        $code = $session->report_code;
        $session->delete();

        return back()->with('status', "Tracking session {$code} and its location history were permanently deleted.");
    }
}
