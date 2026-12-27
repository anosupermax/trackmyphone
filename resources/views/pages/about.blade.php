@extends('layouts.app')

@section('title', 'About — Track My Phone')
@section('meta_description', 'Learn about Track My Phone, a phone recovery reporting platform covering all 36 Nigerian states and the FCT.')

@section('content')
    <section class="hero-glow bg-grid-light relative overflow-hidden py-16 text-white sm:py-20 lg:py-24">
        <div class="pointer-events-none absolute -left-24 top-16 h-80 w-80 rounded-full bg-brand-500/20 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <span class="eyebrow-light">
                @include('partials.icon', ['name' => 'information-circle', 'class' => 'h-3.5 w-3.5'])
                About
            </span>
            <h1 class="mt-5 max-w-3xl text-4xl font-extrabold leading-[1.08] tracking-tight sm:text-5xl">About Track My Phone</h1>
            <p class="mt-5 max-w-2xl text-base leading-relaxed text-slate-300 sm:text-lg">
                Track My Phone is a phone recovery reporting platform built for Nigeria. Enter the details of a stolen or missing phone, complete a secure payment, and follow a tracking dashboard on an interactive map across all {{ $stateCount }} states and the Federal Capital Territory.
            </p>
            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('start-tracking') }}" class="btn-primary btn-lg">
                    Start Tracking
                    @include('partials.icon', ['name' => 'arrow-right', 'class' => 'h-5 w-5'])
                </a>
                <a href="{{ route('contact') }}" class="btn-outline-light btn-lg">Contact us</a>
            </div>
        </div>
    </section>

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
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'shield-check', 'class' => 'h-5 w-5'])</span>
                <div>
                    <p class="text-2xl font-extrabold tracking-tight text-navy-900">&#8358;25,000</p>
                    <p class="text-xs font-semibold text-slate-500">One-time tracking fee</p>
                </div>
            </div>
        </div>
    </div>

    <section class="bg-white py-20 lg:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-start gap-12 lg:grid-cols-12 lg:gap-16">
                <div class="lg:col-span-5">
                    <span class="eyebrow-dark">
                        @include('partials.icon', ['name' => 'sparkles', 'class' => 'h-3.5 w-3.5'])
                        Our mission
                    </span>
                    <h2 class="mt-5 text-3xl font-extrabold leading-tight tracking-tight text-navy-900 sm:text-4xl">
                        Making phone recovery reporting simple, clear and private.
                    </h2>
                </div>
                <div class="space-y-4 text-base leading-relaxed text-slate-600 lg:col-span-7">
                    <p>
                        Losing a phone is stressful. Track My Phone gives you one place to record what happened, pay for a tracking session and follow every location update on a clear, interactive map of Nigeria.
                    </p>
                    <p>
                        Every report is tied to your account and receives a unique report ID. Once your payment is confirmed, the tracking dashboard begins with a location inside the state you selected and continues to add new locations every {{ $intervalMinutes }} minutes from the server, so updates keep arriving even when your browser is closed.
                    </p>
                    <p>
                        The platform is designed to be straightforward: short forms, honest status labels and no technical knowledge required.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-mist-50 py-20 lg:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <span class="eyebrow-dark">
                    @include('partials.icon', ['name' => 'signal', 'class' => 'h-3.5 w-3.5'])
                    How it works
                </span>
                <h2 class="mt-5 text-3xl font-extrabold leading-tight tracking-tight text-navy-900 sm:text-4xl">Three steps from form to tracking</h2>
            </div>

            <div class="mt-12 grid gap-6 lg:grid-cols-3">
                <div class="card p-6">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'document-text', 'class' => 'h-6 w-6'])</span>
                    <h3 class="mt-5 text-lg font-extrabold tracking-tight text-navy-900">1. Enter phone details</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Tell us the phone number, brand, model, the state and city where the phone was stolen, and the date. An IMEI number and a short description are optional.</p>
                </div>
                <div class="card p-6">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'lock-closed', 'class' => 'h-6 w-6'])</span>
                    <h3 class="mt-5 text-lg font-extrabold tracking-tight text-navy-900">2. Pay securely with Paystack</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Continue to a payment page and complete the one-time &#8358;25,000 tracking fee through Paystack's secure checkout. Tracking starts as soon as payment is confirmed.</p>
                </div>
                <div class="card p-6">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'map-pin', 'class' => 'h-6 w-6'])</span>
                    <h3 class="mt-5 text-lg font-extrabold tracking-tight text-navy-900">3. Follow the tracking dashboard</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">See the current location on the map, check the last update time and review the full location history. A new location is added every {{ $intervalMinutes }} minutes.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-white py-20 lg:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid items-center gap-12 lg:grid-cols-12 lg:gap-16">
                <div class="lg:col-span-6">
                    <span class="eyebrow-dark">
                        @include('partials.icon', ['name' => 'shield-check', 'class' => 'h-3.5 w-3.5'])
                        What we stand for
                    </span>
                    <h2 class="mt-5 text-3xl font-extrabold leading-tight tracking-tight text-navy-900 sm:text-4xl">
                        Privacy, clarity and straightforward reporting.
                    </h2>
                    <ul class="mt-7 space-y-3.5 text-sm text-slate-600">
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-50 text-emerald-600">@include('partials.icon', ['name' => 'check', 'class' => 'h-3.5 w-3.5'])</span>
                            <span><span class="font-bold text-navy-900">Private by design.</span> Reports belong to your account and are visible only to you and site administrators.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-50 text-emerald-600">@include('partials.icon', ['name' => 'check', 'class' => 'h-3.5 w-3.5'])</span>
                            <span><span class="font-bold text-navy-900">No sensitive identifiers.</span> We never ask for your NIN or any other national identification number.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-50 text-emerald-600">@include('partials.icon', ['name' => 'check', 'class' => 'h-3.5 w-3.5'])</span>
                            <span><span class="font-bold text-navy-900">Secure payments.</span> Card and transfer payments are processed by Paystack and verified on our server before tracking begins.</span>
                        </li>
                    </ul>
                </div>

                <div class="lg:col-span-6">
                    <div class="hero-glow bg-grid-light relative overflow-hidden rounded-3xl px-6 py-10 text-white sm:px-10 sm:py-12">
                        <div class="pointer-events-none absolute -right-10 -top-10 h-56 w-56 rounded-full bg-brand-500/30 blur-3xl"></div>
                        <div class="relative">
                            <span class="eyebrow-light">
                                @include('partials.icon', ['name' => 'phone', 'class' => 'h-3.5 w-3.5'])
                                Ready to start?
                            </span>
                            <h3 class="mt-5 text-2xl font-extrabold tracking-tight sm:text-3xl">Start tracking your phone today</h3>
                            <p class="mt-3 text-sm leading-relaxed text-slate-300">Create an account or log in, fill the short form and complete the &#8358;25,000 payment to open your tracking dashboard.</p>
                            <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                                @auth
                                    <a href="{{ route('reports.create') }}" class="btn-primary">Start Tracking @include('partials.icon', ['name' => 'arrow-right', 'class' => 'h-4 w-4'])</a>
                                @else
                                    <a href="{{ route('register') }}" class="btn-primary">Create your account @include('partials.icon', ['name' => 'arrow-right', 'class' => 'h-4 w-4'])</a>
                                    <a href="{{ route('login') }}" class="btn-outline-light">Log in</a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
