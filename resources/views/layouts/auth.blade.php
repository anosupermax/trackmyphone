<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Account') — Track My Phone</title>
    <meta name="theme-color" content="#071B33">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-mist-50">
    <div class="grid min-h-screen lg:grid-cols-[minmax(0,1fr)_minmax(0,1.05fr)]">
        <aside class="hero-glow bg-grid-light relative hidden flex-col justify-between overflow-hidden p-10 text-white lg:flex xl:p-14">
            <div class="relative z-10">
                @include('partials.brand')
            </div>

            <div class="relative z-10 max-w-lg">
                <span class="eyebrow-light">
                    @include('partials.icon', ['name' => 'signal', 'class' => 'h-3.5 w-3.5'])
                    Instant tracking demo
                </span>
                <h1 class="mt-5 text-4xl font-extrabold leading-[1.1] tracking-tight xl:text-5xl">
                    Your Instant Tracking <span class="text-gradient-light">Journey</span> Starts Here.
                </h1>
                <p class="mt-5 text-base leading-relaxed text-slate-300">
                    Enter your phone details, pay ₦25,000 to continue tracking, then follow a clearly labelled sample route on an interactive map of Nigeria.
                </p>

                <ul class="mt-8 space-y-3.5 text-sm text-slate-200">
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-500/20 text-brand-300">@include('partials.icon', ['name' => 'check', 'class' => 'h-3.5 w-3.5'])</span>
                        <span><span class="font-bold text-white">36 states + FCT</span> covered by predefined locations</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-500/20 text-brand-300">@include('partials.icon', ['name' => 'check', 'class' => 'h-3.5 w-3.5'])</span>
                        <span><span class="font-bold text-white">Automatic updates</span> every {{ (int) config('tracking.update_interval_minutes', 30) }} minutes, even when your browser is closed</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-500/20 text-brand-300">@include('partials.icon', ['name' => 'check', 'class' => 'h-3.5 w-3.5'])</span>
                        <span><span class="font-bold text-white">Private reports</span> &mdash; only you can see the reports saved to your account</span>
                    </li>
                </ul>
            </div>

            <div class="relative z-10 flex items-start gap-3 rounded-2xl border border-white/10 bg-white/5 p-4 text-xs leading-relaxed text-slate-300 backdrop-blur">
                @include('partials.icon', ['name' => 'information-circle', 'class' => 'mt-0.5 h-4 w-4 shrink-0 text-brand-300'])
                <p>Track My Phone is an instant phone-tracking demo platform. Sample locations are not real device locations and must never be treated as verified coordinates.</p>
            </div>

            <div class="pointer-events-none absolute -right-24 top-1/2 hidden h-[420px] w-[420px] -translate-y-1/2 rounded-full border border-white/10 xl:block"></div>
            <div class="pointer-events-none absolute -right-10 top-1/2 hidden h-[260px] w-[260px] -translate-y-1/2 rounded-full border border-brand-400/20 xl:block"></div>
        </aside>

        <div class="flex flex-col">
            <header class="flex items-center justify-between px-5 py-5 sm:px-8 lg:justify-end">
                <div class="lg:hidden">
                    @include('partials.brand', ['size' => 'h-9 w-9', 'textClass' => 'text-navy-900'])
                </div>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-bold text-slate-600 transition hover:text-brand-600">
                    @include('partials.icon', ['name' => 'arrow-left', 'class' => 'h-4 w-4'])
                    Back to homepage
                </a>
            </header>

            <main class="flex flex-1 items-center justify-center px-5 pb-12 pt-2 sm:px-8">
                <div class="w-full max-w-md">
                    @include('partials.flash')
                    @yield('content')
                </div>
            </main>

            <footer class="px-5 pb-6 text-center text-xs text-slate-400 sm:px-8">
                &copy; {{ date('Y') }} TRACK MY PHONE &mdash; instant phone-tracking demo platform. Sample locations only.
            </footer>
        </div>
    </div>
</body>
</html>
