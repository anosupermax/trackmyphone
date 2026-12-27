@extends('layouts.auth')

@section('title', 'Reset Password')

@section('content')
    <div class="card p-6 sm:p-8">
        <span class="eyebrow-dark">
            @include('partials.icon', ['name' => 'shield-check', 'class' => 'h-3.5 w-3.5'])
            Account security
        </span>
        <h2 class="mt-4 text-2xl font-extrabold tracking-tight text-navy-900 sm:text-3xl">Choose a new password</h2>
        <p class="mt-2 text-sm leading-relaxed text-slate-500">
            Set a strong password with at least 8 characters, including letters and numbers.
        </p>

        <form method="POST" action="{{ route('password.store') }}" class="mt-7 space-y-5" novalidate>
            @csrf
            <input type="hidden" name="token" value="{{ $request->route('token') }}">

            <div>
                <label for="email" class="label">Email Address</label>
                <input id="email" name="email" type="email" value="{{ old('email', $request->email) }}" required autocomplete="email" placeholder="you@example.com" class="input @error('email') input-error @enderror">
                <x-field-error name="email" />
            </div>

            <div>
                <label for="password" class="label">New Password</label>
                <x-password-input name="password" autocomplete="new-password" required />
                <p class="field-hint">At least 8 characters, with letters and numbers.</p>
                <x-field-error name="password" />
            </div>

            <div>
                <label for="password_confirmation" class="label">Confirm New Password</label>
                <x-password-input name="password_confirmation" autocomplete="new-password" required />
                <x-field-error name="password_confirmation" />
            </div>

            <button type="submit" class="btn-primary btn-lg w-full">
                Reset password
                @include('partials.icon', ['name' => 'check', 'class' => 'h-5 w-5'])
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-500">
            <a href="{{ route('login') }}" class="link">Back to login</a>
        </p>
    </div>
@endsection
