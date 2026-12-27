@extends('layouts.app')

@section('title', 'Track a Report — Track My Phone')
@section('meta_description', 'Open any report to view its interactive tracking map, current location, update time and full location history.')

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
                        Open any report to see its tracking interface: an interactive Nigerian map, the current sample location, sample GPS coordinates, the last update time, a live countdown to the next sample move, and the full location history.
                    </p>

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

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        @auth
                            <a href="{{ route('reports.index') }}" class="btn-primary btn-lg">
                                Go to My Reports
                                @include('partials.icon', ['name' => 'arrow-right', 'class' => 'h-5 w-5'])
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn-primary btn-lg">
                                Log in to track your report
                                @include('partials.icon', ['name' => 'arrow-right', 'class' => 'h-5 w-5'])
                            </a>
                            <a href="{{ route('register') }}" class="btn-white btn-lg">Create account</a>
                        @endauth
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
