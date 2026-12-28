<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PhoneReport;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public const STATUSES = [
        PhoneReport::STATUS_ACTIVE,
        PhoneReport::STATUS_PAUSED,
        PhoneReport::STATUS_COMPLETED,
    ];

    public function index(Request $request): View
    {
        $filters = [
            'status' => (string) $request->input('status'),
            'state' => (string) $request->input('state'),
            'q' => trim((string) $request->input('q')),
        ];

        $reports = PhoneReport::query()
            ->with(['user', 'currentDemoLocation'])
            ->withCount('locationHistory')
            ->when(in_array($filters['status'], self::STATUSES, true), fn (Builder $query) => $query->where('simulation_status', $filters['status']))
            ->when(in_array($filters['state'], config('nigeria.states'), true), fn (Builder $query) => $query->where('state', $filters['state']))
            ->when($filters['q'] !== '', fn (Builder $query) => $this->applySearch($query, $filters['q']))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.reports.index', [
            'reports' => $reports,
            'filters' => $filters,
            'states' => config('nigeria.states'),
        ]);
    }

    public function show(PhoneReport $report): View
    {
        $report->load(['user', 'currentDemoLocation']);

        $history = $report->locationHistory()
            ->reorder('update_number', 'desc')
            ->get();

        return view('admin.reports.show', [
            'report' => $report,
            'history' => $history,
            'historyAscending' => $history->reverse()->values(),
            'intervalMinutes' => (int) config('tracking.update_interval_minutes', 30),
        ]);
    }

    public function toggle(PhoneReport $report): RedirectResponse
    {
        if ($report->simulation_status === PhoneReport::STATUS_COMPLETED) {
            return back()->with('error', 'Completed reports cannot be paused or reactivated.');
        }

        if ($report->simulation_status === PhoneReport::STATUS_ACTIVE) {
            $report->forceFill([
                'simulation_status' => PhoneReport::STATUS_PAUSED,
                'next_update_at' => null,
            ])->save();

            return back()->with('status', "Tracking for {$report->report_code} has been paused.");
        }

        $report->forceFill([
            'simulation_status' => PhoneReport::STATUS_ACTIVE,
            'completed_at' => null,
            'next_update_at' => now()->addMinutes((int) config('tracking.update_interval_minutes', 30)),
        ])->save();

        return back()->with('status', "Tracking for {$report->report_code} has been activated.");
    }

    public function complete(PhoneReport $report): RedirectResponse
    {
        if ($report->simulation_status === PhoneReport::STATUS_COMPLETED) {
            return back()->with('status', "{$report->report_code} is already completed.");
        }

        $report->forceFill([
            'simulation_status' => PhoneReport::STATUS_COMPLETED,
            'completed_at' => now(),
            'next_update_at' => null,
        ])->save();

        return back()->with('status', "{$report->report_code} has been marked as recovered and completed.");
    }

    public function destroy(PhoneReport $report): RedirectResponse
    {
        $code = $report->report_code;
        $report->delete();

        return redirect()->route('admin.reports.index')
            ->with('status', "Report {$code} and its location history were permanently deleted.");
    }

    private function applySearch(Builder $query, string $search): void
    {
        $reportId = preg_match('/TMP-?0*(\d+)/i', $search, $matches) ? (int) $matches[1] : null;

        $query->where(function (Builder $inner) use ($search, $reportId) {
            if ($reportId !== null) {
                $inner->orWhere('id', $reportId);
            }

            $inner->orWhere('tracking_id', 'like', "%{$search}%")
                ->orWhere('phone_number', 'like', "%{$search}%")
                ->orWhere('phone_brand', 'like', "%{$search}%")
                ->orWhere('phone_model', 'like', "%{$search}%")
                ->orWhere('city', 'like', "%{$search}%")
                ->orWhereHas('user', function (Builder $userQuery) use ($search) {
                    $userQuery->where('full_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
        });
    }
}
