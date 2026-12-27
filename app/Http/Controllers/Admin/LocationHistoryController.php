<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LocationHistory;
use Illuminate\Database\Eloquent\Builder;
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
}
