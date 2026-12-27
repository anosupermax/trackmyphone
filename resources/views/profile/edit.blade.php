@extends('layouts.dashboard')

@section('title', 'Profile')
@section('header', 'Profile')
@section('subheader', 'Manage your account details and password')

@section('content')
    <div class="grid gap-6 xl:grid-cols-12">
        <div class="space-y-6 xl:col-span-7">
            <section class="card overflow-hidden">
                <div class="flex items-center gap-3 border-b border-mist-100 px-5 py-5 sm:px-6">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'user', 'class' => 'h-5 w-5'])</span>
                    <div>
                        <h2 class="text-base font-extrabold tracking-tight text-navy-900">Profile details</h2>
                        <p class="text-xs text-slate-500">Update the name, phone number and email address on your account.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('profile.update') }}" class="space-y-5 px-5 py-6 sm:px-6" novalidate>
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="full_name" class="label">Full Name</label>
                        <input id="full_name" name="full_name" type="text" value="{{ old('full_name', $user->full_name) }}" required autocomplete="name" class="input @error('full_name') input-error @enderror">
                        <x-field-error name="full_name" />
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="phone" class="label">Phone Number</label>
                            <input id="phone" name="phone" type="tel" value="{{ old('phone', $user->phone) }}" required autocomplete="tel" inputmode="tel" placeholder="e.g. 08031234567" class="input @error('phone') input-error @enderror">
                            <x-field-error name="phone" />
                        </div>
                        <div>
                            <label for="email" class="label">Email Address</label>
                            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="email" class="input @error('email') input-error @enderror">
                            <x-field-error name="email" />
                        </div>
                    </div>

                    <div class="flex justify-end border-t border-mist-100 pt-5">
                        <button type="submit" class="btn-primary">
                            @include('partials.icon', ['name' => 'check', 'class' => 'h-4 w-4'])
                            Save profile changes
                        </button>
                    </div>
                </form>
            </section>

            <section class="card overflow-hidden">
                <div class="flex items-center gap-3 border-b border-mist-100 px-5 py-5 sm:px-6">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'lock-closed', 'class' => 'h-5 w-5'])</span>
                    <div>
                        <h2 class="text-base font-extrabold tracking-tight text-navy-900">Change password</h2>
                        <p class="text-xs text-slate-500">Use at least 8 characters with a mix of letters and numbers.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('profile.password') }}" class="space-y-5 px-5 py-6 sm:px-6" novalidate>
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="current_password" class="label">Current Password</label>
                        <x-password-input name="current_password" autocomplete="current-password" required />
                        <x-field-error name="current_password" />
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="password" class="label">New Password</label>
                            <x-password-input name="password" autocomplete="new-password" required />
                            <x-field-error name="password" />
                        </div>
                        <div>
                            <label for="password_confirmation" class="label">Confirm New Password</label>
                            <x-password-input name="password_confirmation" autocomplete="new-password" required />
                            <x-field-error name="password_confirmation" />
                        </div>
                    </div>

                    <div class="flex justify-end border-t border-mist-100 pt-5">
                        <button type="submit" class="btn-navy">
                            @include('partials.icon', ['name' => 'shield-check', 'class' => 'h-4 w-4'])
                            Update password
                        </button>
                    </div>
                </form>
            </section>
        </div>

        <aside class="space-y-6 xl:col-span-5">
            <section class="hero-glow bg-grid-light relative overflow-hidden rounded-3xl p-6 text-white">
                <div class="flex items-center gap-4">
                    <span class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-brand-400 to-brand-600 text-xl font-extrabold text-white shadow-lg shadow-brand-500/30">{{ $user->initials }}</span>
                    <div class="min-w-0">
                        <p class="truncate text-lg font-extrabold tracking-tight">{{ $user->full_name }}</p>
                        <p class="truncate text-sm text-slate-300">{{ $user->email }}</p>
                    </div>
                </div>

                <dl class="mt-6 grid grid-cols-2 gap-3">
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                        <dt class="text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-400">Reports submitted</dt>
                        <dd class="mt-1.5 text-2xl font-extrabold">{{ $user->phoneReports()->count() }}</dd>
                    </div>
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                        <dt class="text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-400">Member since</dt>
                        <dd class="mt-1.5 text-lg font-extrabold">{{ $user->created_at?->format('M Y') }}</dd>
                    </div>
                </dl>

                <div class="mt-5 flex flex-wrap gap-2">
                    <a href="{{ route('reports.index') }}" class="btn-outline-light btn-sm">MY REPORTS</a>
                    <a href="{{ route('reports.create') }}" class="btn-primary btn-sm">TRACK MY PHONE</a>
                </div>
            </section>

            <section class="card p-5 sm:p-6">
                <h3 class="flex items-center gap-2 text-sm font-extrabold text-navy-900">
                    @include('partials.icon', ['name' => 'shield-check', 'class' => 'h-5 w-5 text-brand-600'])
                    Account security
                </h3>
                <ul class="mt-3 space-y-2.5 text-xs leading-relaxed text-slate-600">
                    <li class="flex items-start gap-2"><span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-500"></span>Your password is stored as a secure one-way hash and is never shown back to you.</li>
                    <li class="flex items-start gap-2"><span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-500"></span>Changing your password signs out other sessions and keeps your current session active.</li>
                    <li class="flex items-start gap-2"><span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-500"></span>Never reuse the password from another website.</li>
                </ul>
            </section>

            <section class="demo-banner">
                @include('partials.icon', ['name' => 'information-circle', 'class' => 'mt-0.5 h-5 w-5 shrink-0 text-amber-600'])
                <p class="leading-relaxed"><span class="font-extrabold">Privacy note:</span> your profile only stores your name, phone number and email address. We do not collect NIN numbers or other sensitive identification data.</p>
            </section>
        </aside>
    </div>
@endsection
