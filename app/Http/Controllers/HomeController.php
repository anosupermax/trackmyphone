<?php

namespace App\Http\Controllers;

use App\Models\DemoLocation;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', [
            'stateCount' => count(config('nigeria.states')),
            'locationCount' => DemoLocation::query()->where('is_active', true)->count(),
            'intervalMinutes' => (int) config('tracking.update_interval_minutes', 30),
            'states' => config('nigeria.states'),
        ]);
    }
}
