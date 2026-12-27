<?php

namespace App\Http\Controllers;

use App\Models\DemoLocation;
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

    public function track(): View
    {
        return view('pages.track');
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
