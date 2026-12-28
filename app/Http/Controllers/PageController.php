<?php

namespace App\Http\Controllers;

use App\Models\DemoLocation;
use App\Models\PhoneReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        return view('pages.about', $this->shared());
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function startTracking(): View
    {
        return view('pages.start-tracking');
    }

    public function track(Request $request): View|RedirectResponse
    {
        $trackingId = Str::upper(trim((string) $request->query('tracking_id', '')));
        $lookupError = null;

        if ($trackingId !== '') {
            $report = PhoneReport::query()->where('tracking_id', $trackingId)->first();

            if ($report !== null) {
                return redirect()->route('track.show', $report->tracking_id);
            }

            $lookupError = 'No tracking record was found for that tracking ID. Check the ID and try again.';
        }

        return view('pages.track', [
            'trackingId' => $trackingId,
            'lookupError' => $lookupError,
        ]);
    }

    public function faq(): View
    {
        return view('pages.faq', $this->shared());
    }

    private function shared(): array
    {
        return [
            'stateCount' => count(config('nigeria.states')),
            'locationCount' => DemoLocation::query()->where('is_active', true)->count(),
            'intervalMinutes' => (int) config('tracking.update_interval_minutes', 30),
        ];
    }
}
