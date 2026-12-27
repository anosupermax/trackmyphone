<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Track My Phone — Instant Phone Tracking Demo')</title>
    <meta name="description" content="@yield('meta_description', 'Track My Phone is an instant phone-tracking demo platform showing how a location-tracking dashboard looks on a map across all 36 Nigerian states and the FCT.')">
    <meta name="theme-color" content="#071B33">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-mist-50">
    <a href="#main-content" class="sr-only z-[60] rounded-lg bg-white px-4 py-2 text-sm font-bold text-navy-900 focus:not-sr-only focus:fixed focus:left-4 focus:top-4">Skip to content</a>

    @include('partials.public-nav')

    <main id="main-content" class="flex-1">
        @yield('content')
    </main>

    @include('partials.footer')
</body>
</html>
