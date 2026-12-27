<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DemoLocationRequest;
use App\Models\DemoLocation;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DemoLocationController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'state' => (string) $request->input('state'),
            'status' => (string) $request->input('status'),
            'q' => trim((string) $request->input('q')),
        ];

        $locations = DemoLocation::query()
            ->when(in_array($filters['state'], config('nigeria.states'), true), fn (Builder $query) => $query->where('state', $filters['state']))
            ->when(in_array($filters['status'], ['active', 'inactive'], true), fn (Builder $query) => $query->where('is_active', $filters['status'] === 'active'))
            ->when($filters['q'] !== '', fn (Builder $query) => $query->where('city', 'like', "%{$filters['q']}%"))
            ->orderBy('state')
            ->orderBy('city')
            ->paginate(15)
            ->withQueryString();

        $coverageRows = DemoLocation::query()
            ->selectRaw('state, COUNT(*) as total_count, SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active_count')
            ->groupBy('state')
            ->get()
            ->keyBy('state');

        $coverage = collect(config('nigeria.states'))->map(function (string $state) use ($coverageRows) {
            return [
                'state' => $state,
                'total' => (int) ($coverageRows[$state]->total_count ?? 0),
                'active' => (int) ($coverageRows[$state]->active_count ?? 0),
            ];
        });

        return view('admin.locations.index', [
            'locations' => $locations,
            'filters' => $filters,
            'states' => config('nigeria.states'),
            'coverage' => $coverage,
        ]);
    }

    public function create(): View
    {
        return view('admin.locations.create', [
            'location' => new DemoLocation(['is_active' => true]),
            'states' => config('nigeria.states'),
        ]);
    }

    public function store(DemoLocationRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $location = DemoLocation::create([
            'state' => $data['state'],
            'city' => $data['city'],
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.locations.index')
            ->with('status', "Location {$location->city} ({$location->state}) was added.");
    }

    public function edit(DemoLocation $location): View
    {
        return view('admin.locations.edit', [
            'location' => $location,
            'states' => config('nigeria.states'),
        ]);
    }

    public function update(DemoLocationRequest $request, DemoLocation $location): RedirectResponse
    {
        $data = $request->validated();
        $newActive = $request->boolean('is_active');

        $wouldLeaveOldStateEmpty = $location->is_active
            && ($location->state !== $data['state'] || ! $newActive)
            && ! $this->hasAnotherActiveLocation($location);

        if ($wouldLeaveOldStateEmpty) {
            return back()->withInput()->with('error', "At least one active location must remain in {$location->state}.");
        }

        $location->update([
            'state' => $data['state'],
            'city' => $data['city'],
            'latitude' => $data['latitude'],
            'longitude' => $data['longitude'],
            'is_active' => $newActive,
        ]);

        return redirect()->route('admin.locations.index')
            ->with('status', "Location {$location->city} was updated.");
    }

    public function toggle(DemoLocation $location): RedirectResponse
    {
        if ($location->is_active && ! $this->hasAnotherActiveLocation($location)) {
            return back()->with('error', "At least one active location must remain in {$location->state}.");
        }

        $location->forceFill(['is_active' => ! $location->is_active])->save();

        return back()->with('status', $location->is_active
            ? "{$location->city} is now active for tracking."
            : "{$location->city} has been deactivated and will no longer be selected.");
    }

    public function destroy(DemoLocation $location): RedirectResponse
    {
        if ($location->is_active && ! $this->hasAnotherActiveLocation($location)) {
            return back()->with('error', "At least one active location must remain in {$location->state}.");
        }

        $label = "{$location->city} ({$location->state})";
        $location->delete();

        return redirect()->route('admin.locations.index')
            ->with('status', "Location {$label} was deleted.");
    }

    private function hasAnotherActiveLocation(DemoLocation $location): bool
    {
        return DemoLocation::query()
            ->where('state', $location->state)
            ->where('is_active', true)
            ->where('id', '!=', $location->id)
            ->exists();
    }
}
