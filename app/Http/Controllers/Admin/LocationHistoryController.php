<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LocationHistory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LocationHistoryController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'state' => (string) $request->input('state'),
            'q' => trim((string) $request->input('q')),
        ];

        $history = LocationHistory::query()
            ->with(['phoneReport.user'])
            ->when(in_array($filters['state'], config('nigeria.states'), true), fn (Builder $query) => $query->where('state', $filters['state']))
            ->when($filters['q'] !== '', function (Builder $query) use ($filters) {
                $search = $filters['q'];
                $reportId = preg_match('/TMP-?0*(\d+)/i', $search, $matches) ? (int) $matches[1] : null;

                $query->where(function (Builder $inner) use ($search, $reportId) {
                    if ($reportId !== null) {
                        $inner->orWhere('phone_report_id', $reportId);
                    }

                    $inner->orWhere('city', 'like', "%{$search}%")
                        ->orWhereHas('phoneReport', function (Builder $reportQuery) use ($search) {
                            $reportQuery->where('phone_brand', 'like', "%{$search}%")
                                ->orWhere('phone_model', 'like', "%{$search}%");
                        });
                });
            })
            ->orderByDesc('simulated_at')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.history.index', [
            'history' => $history,
            'filters' => $filters,
            'states' => config('nigeria.states'),
        ]);
    }

    public function destroy(LocationHistory $history): RedirectResponse
    {
        $updateNumber = $history->update_number;
        $report = $history->phoneReport;

        $history->delete();

        if ($report !== null) {
            $latest = $report->locationHistory()
                ->reorder('update_number', 'desc')
                ->first();

            if ($latest !== null) {
                $report->forceFill([
                    'current_demo_location_id' => $latest->demo_location_id,
                    'current_city' => $latest->city,
                    'current_latitude' => $latest->latitude,
                    'current_longitude' => $latest->longitude,
                    'last_simulated_at' => $latest->simulated_at,
                ])->save();
            } else {
                $report->forceFill([
                    'current_demo_location_id' => null,
                    'current_city' => null,
                    'current_latitude' => null,
                    'current_longitude' => null,
                    'last_simulated_at' => null,
                ])->save();
            }
        }

        return back()->with('status', "Location update #{$updateNumber} was permanently deleted.");
    }
}
