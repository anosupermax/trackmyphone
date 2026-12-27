@extends('layouts.auth')

@section('title', 'Forgot Password')

@section('content')
    <div class="card p-6 sm:p-8">
        <span class="eyebrow-dark">
            @include('partials.icon', ['name' => 'lock-closed', 'class' => 'h-3.5 w-3.5'])
            Password help
        </span>
        <h2 class="mt-4 text-2xl font-extrabold tracking-tight text-navy-900 sm:text-3xl">Forgot your password?</h2>
        <p class="mt-2 text-sm leading-relaxed text-slate-500">
            Enter the email address linked to your account and we will send you a secure link to choose a new password.
        </p>

        <form method="POST" action="{{ route('password.email') }}" class="mt-7 space-y-5" novalidate>
            @csrf

            <div>
                <label for="email" class="label">Email Address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="you@example.com" class="input @error('email') input-error @enderror">
                <x-field-error name="email" />
            </div>

            <button type="submit" class="btn-primary btn-lg w-full">
                Email password reset link
                @include('partials.icon', ['name' => 'envelope', 'class' => 'h-5 w-5'])
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-500">
            Remembered your password?
            <a href="{{ route('login') }}" class="link">Back to login</a>
        </p>
    </div>

    @if (app()->environment('local'))
        <div class="alert-warning mt-5 text-xs">
            @include('partials.icon', ['name' => 'information-circle', 'class' => 'mt-0.5 h-4 w-4 shrink-0 text-amber-600'])
            <p class="leading-relaxed"><span class="font-bold">Local development note:</span> outgoing mail is written to <span class="font-mono font-bold">storage/logs/laravel.log</span> instead of being delivered. Open the log to copy your reset link.</p>
        </div>
    @endif
@endsection
