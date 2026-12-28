<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Track My Phone') — Track My Phone</title>
    <meta name="theme-color" content="#071B33">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-mist-50">
    <a href="#main-content" class="sr-only z-[60] rounded-lg bg-white px-4 py-2 text-sm font-bold text-navy-900 focus:not-sr-only focus:fixed focus:left-4 focus:top-4">Skip to content</a>

    @include('partials.public-nav')

    <main id="main-content" class="flex-1">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
            @include('partials.flash')

            @hasSection('header')
                <div class="mb-6">
                    <h1 class="text-2xl font-extrabold tracking-tight text-navy-900 sm:text-3xl">@yield('header')</h1>
                    @hasSection('subheader')
                        <p class="mt-1 text-sm text-slate-500">@yield('subheader')</p>
                    @endif
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    @include('partials.footer')
    @stack('scripts')
</body>
</html>
