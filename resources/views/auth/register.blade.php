@extends('layouts.auth')

@section('title', 'Create Account')

@section('content')
    <div class="card p-6 sm:p-8">
        <span class="eyebrow-dark">
            @include('partials.icon', ['name' => 'sparkles', 'class' => 'h-3.5 w-3.5'])
            Get started
        </span>
        <h2 class="mt-4 text-2xl font-extrabold tracking-tight text-navy-900 sm:text-3xl">Create your account</h2>
        <p class="mt-2 text-sm leading-relaxed text-slate-500">
            Register to start tracking a phone and follow its sample tracking journey. It only takes a minute.
        </p>

        <form method="POST" action="{{ route('register.store') }}" class="mt-7 space-y-5" novalidate>
            @csrf

            <div>
                <label for="full_name" class="label">Full Name</label>
                <input id="full_name" name="full_name" type="text" value="{{ old('full_name') }}" required autofocus autocomplete="name" placeholder="e.g. Adaeze Okafor" class="input @error('full_name') input-error @enderror">
                <x-field-error name="full_name" />
            </div>

            <div>
                <label for="phone" class="label">Phone Number</label>
                <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" required autocomplete="tel" inputmode="tel" placeholder="e.g. 08031234567" class="input @error('phone') input-error @enderror">
                <p class="field-hint">Use the phone number you can be reached on. Nigerian formats like 08031234567 or +2348031234567 are accepted.</p>
                <x-field-error name="phone" />
            </div>

            <div>
                <label for="email" class="label">Email Address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" placeholder="you@example.com" class="input @error('email') input-error @enderror">
                <x-field-error name="email" />
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="password" class="label">Password</label>
                    <x-password-input name="password" autocomplete="new-password" required />
                    <p class="field-hint">At least 8 characters, with letters and numbers.</p>
                    <x-field-error name="password" />
                </div>
                <div>
                    <label for="password_confirmation" class="label">Confirm Password</label>
                    <x-password-input name="password_confirmation" autocomplete="new-password" required />
                    <p class="field-hint">Re-enter your password to confirm.</p>
                    <x-field-error name="password_confirmation" />
                </div>
            </div>

            <button type="submit" class="btn-primary btn-lg w-full">
                Create account
                @include('partials.icon', ['name' => 'arrow-right', 'class' => 'h-5 w-5'])
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-500">
            Already have an account?
            <a href="{{ route('login') }}" class="link">Log in</a>
        </p>
    </div>

    <p class="mt-5 flex items-start gap-2 px-1 text-xs leading-relaxed text-slate-500">
        @include('partials.icon', ['name' => 'shield-check', 'class' => 'mt-0.5 h-4 w-4 shrink-0 text-brand-500'])
        <span>Your password is securely hashed and your reports are private to your account. Never enter your NIN or other sensitive identification numbers.</span>
    </p>
@endsection
