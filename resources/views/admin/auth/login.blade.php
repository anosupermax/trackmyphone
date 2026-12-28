<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin Login — Track My Phone</title>
    <meta name="theme-color" content="#071B33">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="hero-glow bg-grid-light flex min-h-screen flex-col items-center justify-center px-4 py-10 text-white">
    <div class="w-full max-w-md">
        <div class="mb-8 flex justify-center">
            @include('partials.brand')
        </div>

        <div class="rounded-3xl border border-white/10 bg-white p-6 text-slate-600 shadow-2xl sm:p-8">
            <div class="flex items-center gap-3">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-navy-900 text-white">@include('partials.icon', ['name' => 'shield-check', 'class' => 'h-5 w-5'])</span>
                <div>
                    <h1 class="text-xl font-extrabold tracking-tight text-navy-900">Administrator sign in</h1>
                    <p class="text-xs text-slate-500">Restricted access to the admin console</p>
                </div>
            </div>

            <div class="mt-6">
                @include('partials.flash')
            </div>

            <form method="POST" action="{{ route('admin.login.attempt') }}" class="space-y-5" novalidate>
                @csrf

                <div>
                    <label for="email" class="label">Admin Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="admin@example.com" class="input @error('email') input-error @enderror">
                    <x-field-error name="email" />
                </div>

                <div>
                    <label for="password" class="label">Password</label>
                    <x-password-input name="password" autocomplete="current-password" required />
                    <x-field-error name="password" />
                </div>

                <label class="flex cursor-pointer items-center gap-2.5 text-sm text-slate-600">
                    <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-mist-300 text-brand-500 focus:ring-brand-500/30" @checked(old('remember'))>
                    <span>Keep me signed in on this device</span>
                </label>

                <button type="submit" class="btn-navy btn-lg w-full">
                    @include('partials.icon', ['name' => 'lock-closed', 'class' => 'h-5 w-5'])
                    Sign in to admin console
                </button>
            </form>

            <div class="mt-6 flex items-center justify-between border-t border-mist-100 pt-5 text-xs">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 font-bold text-slate-500 transition hover:text-brand-600">
                    @include('partials.icon', ['name' => 'arrow-left', 'class' => 'h-4 w-4'])
                    Back to website
                </a>
                <a href="{{ route('track') }}" class="font-bold text-slate-500 transition hover:text-brand-600">Track a report</a>
            </div>
        </div>

        <p class="mt-6 text-center text-xs leading-relaxed text-slate-400">
            Authorised administrators only. All activity in the admin console may be monitored.
        </p>
    </div>
</body>
</html>
