@extends('layouts.auth')

@section('title', 'Log In')

@section('content')
    <div class="card p-6 sm:p-8">
        <span class="eyebrow-dark">
            @include('partials.icon', ['name' => 'lock-closed', 'class' => 'h-3.5 w-3.5'])
            Welcome back
        </span>
        <h2 class="mt-4 text-2xl font-extrabold tracking-tight text-navy-900 sm:text-3xl">Log in to your account</h2>
        <p class="mt-2 text-sm leading-relaxed text-slate-500">
            Access your dashboard, start tracking and view your sessions.
        </p>

        <form method="POST" action="{{ route('login.store') }}" class="mt-7 space-y-5" novalidate>
            @csrf

            <div>
                <label for="email" class="label">Email Address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="you@example.com" class="input @error('email') input-error @enderror">
                <x-field-error name="email" />
            </div>

            <div>
                <div class="flex items-center justify-between">
                    <label for="password" class="label">Password</label>
                    <a href="{{ route('password.request') }}" class="mb-1.5 text-xs font-bold text-brand-600 transition hover:text-brand-700">Forgot password?</a>
                </div>
                <x-password-input name="password" autocomplete="current-password" required />
                <x-field-error name="password" />
            </div>

            <label class="flex cursor-pointer items-center gap-2.5 text-sm text-slate-600">
                <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-mist-300 text-brand-500 focus:ring-brand-500/30" @checked(old('remember'))>
                <span>Keep me signed in on this device</span>
            </label>

            <button type="submit" class="btn-primary btn-lg w-full">
                Log in
                @include('partials.icon', ['name' => 'arrow-right', 'class' => 'h-5 w-5'])
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-500">
            New to Track My Phone?
            <a href="{{ route('register') }}" class="link">Create an account</a>
        </p>
    </div>

    @if (config('tracking.demo.enabled') && config('tracking.demo.user_password'))
        <div class="alert-info mt-5 text-xs">
            @include('partials.icon', ['name' => 'information-circle', 'class' => 'mt-0.5 h-4 w-4 shrink-0 text-brand-600'])
            <div class="leading-relaxed">
                <p class="font-bold">Sample account for reviewers</p>
                <p class="mt-0.5">Email: <span class="font-mono font-bold">{{ config('tracking.demo.user_email') }}</span><br>Password: <span class="font-mono font-bold">{{ config('tracking.demo.user_password') }}</span></p>
                <p class="mt-1 text-slate-500">This account contains sample reports so you can explore the tracking dashboard immediately.</p>
            </div>
        </div>
    @endif
@endsection
