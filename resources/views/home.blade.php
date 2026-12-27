@extends('layouts.app')

@section('title', 'Track My Phone — Your Phone Recovery Journey Starts Here')

@section('content')
    {{-- Hero --}}
    <section class="hero-glow bg-grid-light relative overflow-hidden pb-32 pt-16 text-white sm:pt-20 lg:pb-36 lg:pt-24">
        <div class="pointer-events-none absolute -left-32 top-24 h-96 w-96 rounded-full bg-brand-500/20 blur-3xl"></div>

        <div class="relative mx-auto grid max-w-7xl items-center gap-14 px-4 sm:px-6 lg:grid-cols-12 lg:gap-8 lg:px-8">
            <div class="lg:col-span-6 xl:col-span-6">
                <span class="eyebrow-light fade-up">
                    @include('partials.icon', ['name' => 'signal', 'class' => 'h-3.5 w-3.5'])
                    Phone recovery &amp; tracking platform &middot; Nigeria
                </span>

                <h1 class="fade-up-delay-1 mt-6 text-4xl font-extrabold leading-[1.06] tracking-tight sm:text-5xl xl:text-6xl">
                    Your Phone Recovery <span class="text-gradient-light">Journey</span> Starts Here.
                </h1>

                <p class="fade-up-delay-2 mt-6 max-w-xl text-base leading-relaxed text-slate-300 sm:text-lg">
                    Enter your phone details, then follow a clearly labelled sample route on an interactive map. Every sample movement is chosen from predefined Nigerian locations across all {{ $stateCount }} states and the FCT.
                </p>

                <div class="fade-up-delay-3 mt-8 flex flex-col gap-3 sm:flex-row">
                    @auth
                        <a href="{{ route('reports.create') }}" class="btn-primary btn-lg">
                            Track My Phone
                            @include('partials.icon', ['name' => 'arrow-right', 'class' => 'h-5 w-5'])
                        </a>
                        <a href="{{ route('reports.index') }}" class="btn-outline-light btn-lg">
                            View my reports
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn-primary btn-lg">
                            Start your report
                            @include('partials.icon', ['name' => 'arrow-right', 'class' => 'h-5 w-5'])
                        </a>
                    @endauth
                </div>

                <div class="fade-up-delay-3 mt-9 flex flex-wrap items-center gap-x-6 gap-y-3 text-xs font-semibold text-slate-300">
                    <span class="inline-flex items-center gap-2">
                        <span class="marquee-dot h-2 w-2 rounded-full bg-brand-400"></span>
                        {{ $stateCount }} states + FCT covered
                    </span>
                    <span class="inline-flex items-center gap-2">
                        @include('partials.icon', ['name' => 'clock', 'class' => 'h-4 w-4 text-brand-300'])
                        Auto-updates every {{ $intervalMinutes }} minutes
                    </span>
                    <span class="inline-flex items-center gap-2">
                        @include('partials.icon', ['name' => 'shield-check', 'class' => 'h-4 w-4 text-brand-300'])
                        Clearly labelled sample data
                    </span>
                </div>
            </div>

            {{-- Phone illustration --}}
            <div class="lg:col-span-6 xl:col-span-6" aria-hidden="true">
                <div class="relative mx-auto w-full max-w-[540px]">
                    <div class="absolute left-1/2 top-1/2 h-[380px] w-[380px] -translate-x-1/2 -translate-y-1/2 rounded-full bg-brand-500/25 blur-3xl"></div>

                    <div class="relative flex justify-center py-4">
                        <div class="phone-shell">
                            <div class="phone-notch"></div>
                            <div class="phone-screen flex flex-col">
                                <div class="flex items-center justify-between px-6 pt-3.5 text-[9px] font-bold text-white/80">
                                    <span>9:41</span>
                                    <span class="flex items-center gap-1">
                                        @include('partials.icon', ['name' => 'signal', 'class' => 'h-3 w-3'])
                                        <span class="inline-block h-2 w-4 rounded-[2px] border border-white/60 p-[1px]"><span class="block h-full w-2/3 rounded-[1px] bg-white/80"></span></span>
                                    </span>
                                </div>

                                <div class="px-4 pt-3">
                                    <div class="flex items-center justify-between rounded-2xl border border-white/10 bg-white/5 px-3 py-2.5 backdrop-blur">
                                        <span class="flex items-center gap-1.5 text-[9px] font-extrabold tracking-tight text-white">
                                            <span class="flex h-5 w-5 items-center justify-center rounded-lg bg-brand-500 text-white">@include('partials.icon', ['name' => 'map-pin', 'class' => 'h-3 w-3'])</span>
                                            TRACK MY PHONE
                                        </span>
                                        <span class="rounded-full bg-amber-300/15 px-2 py-0.5 text-[7px] font-extrabold uppercase tracking-[0.12em] text-amber-200">Sample</span>
                                    </div>
                                </div>

                                <div class="relative mx-4 mt-3 flex-1 overflow-hidden rounded-2xl border border-white/10 bg-[#0b2f59]" style="background-image: linear-gradient(rgba(255,255,255,0.06) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.06) 1px, transparent 1px); background-size: 26px 26px;">
                                    <div class="absolute inset-0 bg-[radial-gradient(circle_at_50%_45%,rgba(8,123,255,0.45),transparent_60%)]"></div>
                                    <span class="absolute left-3 top-3 rounded-full bg-navy-950/70 px-2 py-0.5 text-[7px] font-extrabold uppercase tracking-[0.12em] text-brand-200">Sample map</span>
                                    <span class="absolute right-3 top-3 flex items-center gap-1 text-[7px] font-bold text-white/70">@include('partials.icon', ['name' => 'crosshair', 'class' => 'h-2.5 w-2.5']) Locating</span>

                                    <div class="radar-ring" style="width: 70px; height: 70px;"></div>
                                    <div class="radar-ring" style="width: 70px; height: 70px;"></div>
                                    <div class="radar-ring" style="width: 70px; height: 70px;"></div>

                                    <div class="absolute left-1/2 top-[42%] -translate-x-1/2 -translate-y-1/2">
                                        <div class="tmp-pin-wrap">
                                            <span class="tmp-pin-ping"></span>
                                            <span class="tmp-pin"></span>
                                        </div>
                                    </div>

                                    <span class="absolute bottom-3 left-3 rounded-lg bg-navy-950/75 px-2 py-1 text-[7px] font-semibold text-slate-200">Ikeja &middot; Lagos State</span>
                                    <span class="absolute bottom-3 right-3 text-[7px] font-semibold text-brand-200">6.6018&deg; N, 3.3515&deg; E</span>
                                </div>

                                <div class="m-3 rounded-2xl border border-white/10 bg-navy-950/85 p-3.5 backdrop-blur">
                                    <div class="flex items-center justify-between">
                                        <span class="inline-flex items-center gap-1 rounded-full bg-amber-300/15 px-2 py-0.5 text-[7px] font-extrabold uppercase tracking-[0.14em] text-amber-200">
                                            @include('partials.icon', ['name' => 'exclamation-triangle', 'class' => 'h-2.5 w-2.5'])
                                            Tracking
                                        </span>
                                        <span class="text-[8px] font-semibold text-slate-400">Update #4</span>
                                    </div>
                                    <p class="mt-2 text-sm font-extrabold text-white">Ikeja, Lagos</p>
                                    <p class="text-[10px] font-medium text-brand-200">Sample coordinates &middot; 6.6018&deg; N, 3.3515&deg; E</p>
                                    <div class="mt-3 flex items-center justify-between text-[9px] text-slate-400">
                                        <span>Next sample update</span>
                                        <span class="font-bold text-white">29:42</span>
                                    </div>
                                    <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-white/10">
                                        <div class="h-full w-[62%] rounded-full bg-gradient-to-r from-brand-400 to-brand-600"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="float-card absolute right-0 top-8 hidden w-48 rounded-2xl border border-white/10 bg-navy-900/90 p-3.5 text-white shadow-2xl backdrop-blur sm:block lg:-right-2 xl:-right-6">
                            <div class="flex items-center gap-2.5">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-brand-500/20 text-brand-300">@include('partials.icon', ['name' => 'map-pin', 'class' => 'h-4 w-4'])</span>
                                <div class="min-w-0">
                                    <p class="text-[10px] font-extrabold uppercase tracking-[0.12em] text-brand-300">Sample location</p>
                                    <p class="truncate text-xs font-bold text-white">Kano, Kano State</p>
                                </div>
                            </div>
                            <p class="mt-2.5 text-[10px] font-medium text-slate-400">12.0022&deg; N, 8.5920&deg; E</p>
                        </div>

                        <div class="float-card-delay absolute bottom-16 left-0 hidden w-52 rounded-2xl border border-mist-100 bg-white p-3.5 text-navy-900 shadow-2xl sm:block lg:-left-4 xl:-left-8">
                            <div class="flex items-center gap-2.5">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'clock', 'class' => 'h-4 w-4'])</span>
                                <div>
                                    <p class="text-[10px] font-extrabold uppercase tracking-[0.12em] text-slate-400">Auto-updating</p>
                                    <p class="text-xs font-bold text-navy-900">Next sample move in 29:42</p>
                                </div>
                            </div>
                            <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-mist-100">
                                <div class="h-full w-[70%] rounded-full bg-brand-500"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Stats strip --}}
    <div class="relative z-10 mx-auto -mt-16 max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="card grid grid-cols-2 gap-6 p-6 sm:p-8 lg:grid-cols-4">
            <div class="flex items-start gap-3.5">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'globe', 'class' => 'h-5 w-5'])</span>
                <div>
                    <p class="text-2xl font-extrabold tracking-tight text-navy-900">{{ $stateCount }}</p>
                    <p class="text-xs font-semibold text-slate-500">States + FCT covered</p>
                </div>
            </div>
            <div class="flex items-start gap-3.5">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'map-pin', 'class' => 'h-5 w-5'])</span>
                <div>
                    <p class="text-2xl font-extrabold tracking-tight text-navy-900">{{ $locationCount }}</p>
                    <p class="text-xs font-semibold text-slate-500">Predefined locations</p>
                </div>
            </div>
            <div class="flex items-start gap-3.5">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'clock', 'class' => 'h-5 w-5'])</span>
                <div>
                    <p class="text-2xl font-extrabold tracking-tight text-navy-900">{{ $intervalMinutes }} min</p>
                    <p class="text-xs font-semibold text-slate-500">Automatic update interval</p>
                </div>
            </div>
            <div class="flex items-start gap-3.5">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-amber-50 text-amber-600">@include('partials.icon', ['name' => 'exclamation-triangle', 'class' => 'h-5 w-5'])</span>
                <div>
                    <p class="text-2xl font-extrabold tracking-tight text-navy-900">100%</p>
                    <p class="text-xs font-semibold text-slate-500">Clearly labelled sample data</p>
                </div>
            </div>
        </div>
    </div>

    {{-- What is Track My Phone --}}
    <section class="bg-white py-20 lg:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-center gap-12 lg:grid-cols-12 lg:gap-16">
                <div class="lg:col-span-6">
                    <span class="eyebrow-dark">
                        @include('partials.icon', ['name' => 'information-circle', 'class' => 'h-3.5 w-3.5'])
                        What is Track My Phone?
                    </span>
                    <h2 class="mt-5 text-3xl font-extrabold leading-tight tracking-tight text-navy-900 sm:text-4xl">
                        A guided, honest look at how phone recovery reporting works.
                    </h2>
                    <p class="mt-5 text-base leading-relaxed text-slate-600">
                        Track My Phone lets you enter the details of a stolen or missing phone and then watch how a location-tracking dashboard would look in practice. When you fill the form and complete the ₦25,000 payment, our tracking engine picks a predefined place inside the state you selected and plots it on a map.
                    </p>
                    <p class="mt-4 text-base leading-relaxed text-slate-600">
                        Every {{ $intervalMinutes }} minutes tracking moves to another predefined location in the same state and saves the update to your report history &mdash; driven by the server, so it keeps running even after you close your browser.
                    </p>

                    <ul class="mt-7 space-y-3 text-sm text-slate-600">
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-50 text-emerald-600">@include('partials.icon', ['name' => 'check', 'class' => 'h-3.5 w-3.5'])</span>
                            <span><span class="font-bold text-navy-900">Private by design.</span> Reports belong to your account and are visible only to you and site administrators.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-50 text-emerald-600">@include('partials.icon', ['name' => 'check', 'class' => 'h-3.5 w-3.5'])</span>
                            <span><span class="font-bold text-navy-900">No sensitive identifiers.</span> We never ask for your NIN &mdash; use a police report or case reference instead.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-50 text-emerald-600">@include('partials.icon', ['name' => 'check', 'class' => 'h-3.5 w-3.5'])</span>
                            <span><span class="font-bold text-navy-900">Real map experience.</span> Leaflet and OpenStreetMap power the interactive tracking view.</span>
                        </li>
                    </ul>
                </div>

                <div class="lg:col-span-6">
                    <div class="grid gap-4">
                        <div class="card flex items-start gap-4 p-5 transition hover:-translate-y-0.5 sm:p-6">
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'document-text', 'class' => 'h-6 w-6'])</span>
                            <div>
                                <h3 class="text-base font-extrabold text-navy-900">1. Report in minutes</h3>
                                <p class="mt-1.5 text-sm leading-relaxed text-slate-600">Tell us the phone number, brand, model, the state and city where it was stolen, and the date. An IMEI or police report reference is optional.</p>
                            </div>
                        </div>
                        <div class="card flex items-start gap-4 p-5 transition hover:-translate-y-0.5 sm:p-6">
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'signal', 'class' => 'h-6 w-6'])</span>
                            <div>
                                <h3 class="text-base font-extrabold text-navy-900">2. Watch the sample route</h3>
                                <p class="mt-1.5 text-sm leading-relaxed text-slate-600">A clearly labelled SAMPLE ROUTE shows a predefined location within your selected state, with coordinates, a marker on the map and a countdown to the next move.</p>
                            </div>
                        </div>
                        <div class="card flex items-start gap-4 p-5 transition hover:-translate-y-0.5 sm:p-6">
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'clock', 'class' => 'h-6 w-6'])</span>
                            <div>
                                <h3 class="text-base font-extrabold text-navy-900">3. Review the saved history</h3>
                                <p class="mt-1.5 text-sm leading-relaxed text-slate-600">Each sample update is stored against your report, so you can look back at every previous location and see the route on the map.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Final CTA --}}
    <section class="bg-mist-50 py-20 lg:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="hero-glow bg-grid-light relative overflow-hidden rounded-3xl px-6 py-12 text-center text-white sm:px-12 sm:py-16">
                <div class="pointer-events-none absolute left-1/2 top-0 h-64 w-64 -translate-x-1/2 -translate-y-1/2 rounded-full bg-brand-500/30 blur-3xl"></div>
                <div class="relative mx-auto max-w-2xl">
                    <span class="eyebrow-light">
                        @include('partials.icon', ['name' => 'sparkles', 'class' => 'h-3.5 w-3.5'])
                        Ready when you are
                    </span>
                    <h2 class="mt-5 text-3xl font-extrabold tracking-tight sm:text-4xl">See the recovery journey for yourself</h2>
                    <p class="mt-4 text-base leading-relaxed text-slate-300">
                        Create an account, submit a sample report and watch the sample route unfold across Nigeria &mdash; always clearly labelled as sample data.
                    </p>
                    <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                        @auth
                            <a href="{{ route('reports.create') }}" class="btn-primary btn-lg">Track My Phone @include('partials.icon', ['name' => 'arrow-right', 'class' => 'h-5 w-5'])</a>
                            <a href="{{ route('dashboard') }}" class="btn-outline-light btn-lg">Open my dashboard</a>
                        @else
                            <a href="{{ route('register') }}" class="btn-primary btn-lg">Create your account @include('partials.icon', ['name' => 'arrow-right', 'class' => 'h-5 w-5'])</a>
                            <a href="{{ route('login') }}" class="btn-outline-light btn-lg">Log in</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
