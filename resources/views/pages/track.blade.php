@extends('layouts.app')

@section('title', 'Track a Report — Track My Phone')
@section('meta_description', 'Enter your tracking ID to view your phone details, interactive tracking map, current location and full location history.')

@section('content')
    <section class="bg-white py-20 lg:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-center gap-12 lg:grid-cols-12 lg:gap-16">
                <div class="order-2 lg:order-1 lg:col-span-7">
                    <div class="relative">
                        <div class="card overflow-hidden p-2.5">
                            <div class="relative overflow-hidden rounded-[1.15rem]">
                                <div id="home-map" class="h-[340px] w-full sm:h-[440px]" role="img" aria-label="Illustrative map of Nigeria showing a route between several cities"></div>
                                <div class="pointer-events-none absolute left-3 top-3 z-[700] flex flex-col items-start gap-2">
                                    <span class="demo-badge shadow-lg">@include('partials.icon', ['name' => 'exclamation-triangle', 'class' => 'h-3 w-3']) Sample</span>
                                </div>
                            </div>
                        </div>

                        <div class="absolute -bottom-5 right-4 hidden rounded-2xl border border-mist-100 bg-white px-4 py-3 shadow-xl sm:flex sm:items-center sm:gap-3">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-50 text-amber-600">@include('partials.icon', ['name' => 'clock', 'class' => 'h-4 w-4'])</span>
                            <div>
                                <p class="text-[10px] font-extrabold uppercase tracking-[0.12em] text-slate-400">Server-side scheduler</p>
                                <p class="text-xs font-bold text-navy-900">Keeps updating even when your browser is closed</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="order-1 lg:order-2 lg:col-span-5">
                    <span class="eyebrow-dark">
                        @include('partials.icon', ['name' => 'map-pin', 'class' => 'h-3.5 w-3.5'])
                        Track
                    </span>
                    <h1 class="mt-5 text-3xl font-extrabold leading-tight tracking-tight text-navy-900 sm:text-4xl">Track Your Report</h1>
                    <p class="mt-5 text-base leading-relaxed text-slate-600">
                        Enter your tracking ID to open your tracking page: the phone details, an interactive Nigerian map, the current sample location, sample GPS coordinates, the last update time, a live countdown to the next sample move, and the full location history.
                    </p>

                    <form method="GET" action="{{ route('track') }}" class="card mt-7 p-5 sm:p-6">
                        <label for="tracking_id" class="label">Tracking ID</label>
                        <div class="flex flex-col gap-3 sm:flex-row">
                            <input id="tracking_id" name="tracking_id" type="text" value="{{ $trackingId ?? '' }}" required placeholder="e.g. TMP-AB12CD34EF" autocomplete="off" class="input font-mono uppercase tracking-wide sm:flex-1">
                            <button type="submit" class="btn-primary btn-lg shrink-0">
                                @include('partials.icon', ['name' => 'search', 'class' => 'h-5 w-5'])
                                Track
                            </button>
                        </div>
                        @if (! empty($lookupError))
                            <p class="mt-3 flex items-start gap-2 rounded-xl border border-rose-100 bg-rose-50 px-3.5 py-2.5 text-xs font-semibold text-rose-700" role="alert">
                                @include('partials.icon', ['name' => 'exclamation-circle', 'class' => 'mt-0.5 h-4 w-4 shrink-0'])
                                <span>{{ $lookupError }}</span>
                            </p>
                        @endif
                        <p class="field-hint">
                            Your tracking ID is shown after a successful payment.
                            <a href="{{ route('reports.create') }}" class="font-bold text-brand-600 hover:text-brand-700">Start tracking</a> if you don't have one yet.
                        </p>
                    </form>

                    <ul class="mt-7 space-y-3.5 text-sm text-slate-600">
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'check', 'class' => 'h-3.5 w-3.5'])</span>
                            <span><span class="font-bold text-navy-900">Interactive map.</span> Pan, zoom and click markers to inspect each sample location.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'check', 'class' => 'h-3.5 w-3.5'])</span>
                            <span><span class="font-bold text-navy-900">Location history.</span> Every previous location is listed and plotted, with timestamps.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'check', 'class' => 'h-3.5 w-3.5'])</span>
                            <span><span class="font-bold text-navy-900">Always labelled.</span> The SAMPLE status and notices appear everywhere a sample location is shown.</span>
                        </li>
                    </ul>

                    <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                        <a href="{{ route('reports.create') }}" class="btn-white btn-lg">
                            Start Tracking
                            @include('partials.icon', ['name' => 'arrow-right', 'class' => 'h-5 w-5'])
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @php
        $homeMapPoints = [
            ['city' => 'Lagos Island', 'state' => 'Lagos', 'lat' => 6.4541, 'lng' => 3.3947],
            ['city' => 'Ibadan', 'state' => 'Oyo', 'lat' => 7.3775, 'lng' => 3.947],
            ['city' => 'Abuja', 'state' => 'Federal Capital Territory', 'lat' => 9.0765, 'lng' => 7.3986],
            ['city' => 'Jos', 'state' => 'Plateau', 'lat' => 9.8965, 'lng' => 8.8583],
            ['city' => 'Kano', 'state' => 'Kano', 'lat' => 12.0022, 'lng' => 8.592],
        ];
    @endphp

    <script type="application/json" id="home-map-data">@json(['points' => $homeMapPoints])</script>
@endsection
