@extends('layouts.flow')

@section('title', 'Start Tracking')
@section('header', 'Start Tracking')

@if ($purchase === null)
    @section('subheader', 'Enter your tracking ID or purchase one with Paystack before filling the form.')
@else
    @section('subheader', 'Tracking ID confirmed. Fill in the phone details to start tracking.')
@endif

@section('content')
    @if ($purchase === null)
        <div class="grid gap-6 lg:grid-cols-2">
            <form method="POST" action="{{ route('reports.access') }}" class="card overflow-hidden" novalidate>
                @csrf

                <div class="border-b border-mist-100 px-5 py-5 sm:px-7">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'identification', 'class' => 'h-5 w-5'])</span>
                        <div>
                            <h2 class="text-base font-extrabold tracking-tight text-navy-900">I have a tracking ID</h2>
                            <p class="text-xs text-slate-500">Enter your tracking ID to continue to the form.</p>
                        </div>
                    </div>
                </div>

                <div class="space-y-5 px-5 py-6 sm:px-7">
                    <div>
                        <label for="tracking_id" class="label">Tracking ID <span class="text-rose-500">*</span></label>
                        <input id="tracking_id" name="tracking_id" type="text" value="{{ old('tracking_id') }}" required maxlength="32" autocomplete="off" placeholder="e.g. TMP-AB12CD34EF" class="input font-mono uppercase tracking-wide @error('tracking_id') input-error @enderror">
                        <p class="field-hint">Use the tracking ID emailed to you after purchasing it.</p>
                        <x-field-error name="tracking_id" />
                    </div>

                    <div class="flex flex-col-reverse gap-3 border-t border-mist-100 pt-6 sm:flex-row sm:items-center sm:justify-between">
                        <a href="{{ route('home') }}" class="btn-white">
                            @include('partials.icon', ['name' => 'arrow-left', 'class' => 'h-4 w-4'])
                            Cancel
                        </a>
                        <button type="submit" class="btn-primary btn-lg">
                            @include('partials.icon', ['name' => 'arrow-right', 'class' => 'h-5 w-5'])
                            Continue
                        </button>
                    </div>
                </div>
            </form>

            <form method="POST" action="{{ route('tracking-purchases.store') }}" class="card overflow-hidden" novalidate>
                @csrf

                <div class="border-b border-mist-100 px-5 py-5 sm:px-7">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'shield-check', 'class' => 'h-5 w-5'])</span>
                        <div>
                            <h2 class="text-base font-extrabold tracking-tight text-navy-900">I don't have a tracking ID</h2>
                            <p class="text-xs text-slate-500">Purchase a tracking ID with Paystack before filling the form.</p>
                        </div>
                    </div>
                </div>

                <div class="space-y-5 px-5 py-6 sm:px-7">
                    <div>
                        <label for="email" class="label">Email Address <span class="text-rose-500">*</span></label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email" placeholder="you@example.com" class="input @error('email') input-error @enderror">
                        <p class="field-hint">We will email your tracking ID to this address once payment is confirmed.</p>
                        <x-field-error name="email" />
                    </div>

                    <p class="rounded-2xl border border-brand-100 bg-brand-50/60 px-4 py-3 text-xs leading-relaxed text-slate-600">
                        You will be taken to Paystack to pay <span class="font-bold text-navy-900">₦{{ number_format(\App\Models\PhoneReport::TRACKING_FEE) }}</span> securely. After payment, you will return here to fill the phone details form.
                    </p>

                    <div class="flex flex-col-reverse gap-3 border-t border-mist-100 pt-6 sm:flex-row sm:items-center sm:justify-between">
                        <span class="text-xs text-slate-500">Secure checkout by Paystack</span>
                        <button type="submit" class="btn-primary btn-lg">
                            @include('partials.icon', ['name' => 'lock-closed', 'class' => 'h-5 w-5'])
                            Purchase Tracking ID — ₦{{ number_format(\App\Models\PhoneReport::TRACKING_FEE) }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    @else
        <div class="mb-6 flex flex-col gap-4 rounded-2xl border border-brand-100 bg-brand-50/70 p-4 sm:flex-row sm:items-center sm:justify-between sm:p-5">
            <div class="flex items-center gap-3">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-500 text-white">@include('partials.icon', ['name' => 'identification', 'class' => 'h-5 w-5'])</span>
                <div>
                    <p class="text-[10px] font-extrabold uppercase tracking-[0.14em] text-brand-700">Your tracking ID</p>
                    <p class="font-mono text-lg font-extrabold tracking-wide text-navy-900">{{ $purchase->tracking_id }}</p>
                </div>
            </div>
            <p class="max-w-sm text-xs leading-relaxed text-slate-600">Payment confirmed for {{ $purchase->email }}. Complete the form below to start tracking.</p>
        </div>

        <div class="grid gap-6 xl:grid-cols-12">
            <div class="xl:col-span-12">
                <form method="POST" action="{{ route('reports.store') }}" class="card overflow-hidden" novalidate>
                    @csrf

                    <div class="border-b border-mist-100 px-5 py-5 sm:px-7">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'phone', 'class' => 'h-5 w-5'])</span>
                                <div>
                                    <h2 class="text-base font-extrabold tracking-tight text-navy-900">Phone details</h2>
                                    <p class="text-xs text-slate-500">Choose how you want to track the phone.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-5 px-5 py-6 sm:px-7">
                        @php
                            $trackingMethod = old('tracking_method', \App\Models\PhoneReport::METHOD_PHONE_NUMBER);
                        @endphp

                        <fieldset>
                            <legend class="label">Track Using <span class="text-rose-500">*</span></legend>
                            <div class="grid gap-3 sm:grid-cols-2">
                                <label class="flex cursor-pointer items-start gap-3 rounded-2xl border-2 border-mist-200 bg-white p-4 transition hover:border-brand-300 has-[:checked]:border-brand-500 has-[:checked]:bg-brand-50/60 has-[:focus-visible]:ring-4 has-[:focus-visible]:ring-brand-500/15">
                                    <input type="radio" name="tracking_method" value="{{ \App\Models\PhoneReport::METHOD_PHONE_NUMBER }}" class="mt-0.5 h-4 w-4 accent-brand-600" @checked($trackingMethod === \App\Models\PhoneReport::METHOD_PHONE_NUMBER)>
                                    <span>
                                        <span class="flex items-center gap-2 text-sm font-extrabold text-navy-900">
                                            @include('partials.icon', ['name' => 'phone', 'class' => 'h-4 w-4 text-brand-600'])
                                            Phone number
                                        </span>
                                        <span class="mt-1 block text-xs leading-relaxed text-slate-500">Track the phone using its SIM phone number.</span>
                                    </span>
                                </label>

                                <label class="flex cursor-pointer items-start gap-3 rounded-2xl border-2 border-mist-200 bg-white p-4 transition hover:border-brand-300 has-[:checked]:border-brand-500 has-[:checked]:bg-brand-50/60 has-[:focus-visible]:ring-4 has-[:focus-visible]:ring-brand-500/15">
                                    <input type="radio" name="tracking_method" value="{{ \App\Models\PhoneReport::METHOD_IMEI }}" class="mt-0.5 h-4 w-4 accent-brand-600" @checked($trackingMethod === \App\Models\PhoneReport::METHOD_IMEI)>
                                    <span>
                                        <span class="flex items-center gap-2 text-sm font-extrabold text-navy-900">
                                            @include('partials.icon', ['name' => 'identification', 'class' => 'h-4 w-4 text-brand-600'])
                                            IMEI
                                        </span>
                                        <span class="mt-1 block text-xs leading-relaxed text-slate-500">Track the phone using its unique IMEI number.</span>
                                    </span>
                                </label>
                            </div>
                            <p class="field-hint">Choose your preferred option. You only need to provide the identifier you select.</p>
                            <x-field-error name="tracking_method" />
                        </fieldset>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div data-tracking-field="{{ \App\Models\PhoneReport::METHOD_PHONE_NUMBER }}" class="{{ $trackingMethod === \App\Models\PhoneReport::METHOD_PHONE_NUMBER ? '' : 'hidden' }}">
                                <label for="phone_number" class="label">Phone Number <span class="text-rose-500">*</span></label>
                                <input id="phone_number" name="phone_number" type="tel" value="{{ old('phone_number') }}" @required($trackingMethod === \App\Models\PhoneReport::METHOD_PHONE_NUMBER) @disabled($trackingMethod !== \App\Models\PhoneReport::METHOD_PHONE_NUMBER) autocomplete="tel" inputmode="tel" placeholder="e.g. 08031234567" class="input @error('phone_number') input-error @enderror">
                                <p class="field-hint">The number of the stolen phone. Nigerian formats are accepted.</p>
                                <x-field-error name="phone_number" />
                            </div>

                            <div data-tracking-field="{{ \App\Models\PhoneReport::METHOD_IMEI }}" class="{{ $trackingMethod === \App\Models\PhoneReport::METHOD_IMEI ? '' : 'hidden' }}">
                                <label for="imei" class="label">IMEI Number <span class="text-rose-500">*</span></label>
                                <input id="imei" name="imei" type="text" value="{{ old('imei') }}" @required($trackingMethod === \App\Models\PhoneReport::METHOD_IMEI) @disabled($trackingMethod !== \App\Models\PhoneReport::METHOD_IMEI) inputmode="numeric" maxlength="20" placeholder="14 to 17 digits" class="input @error('imei') input-error @enderror">
                                <p class="field-hint">Find it on the phone box or dial *#06# on the device. Digits only.</p>
                                <x-field-error name="imei" />
                            </div>

                            <div data-tracking-field="{{ \App\Models\PhoneReport::METHOD_IMEI }}" class="{{ $trackingMethod === \App\Models\PhoneReport::METHOD_IMEI ? '' : 'hidden' }}">
                                <label for="phone_brand" class="label">Phone Brand <span class="text-rose-500">*</span></label>
                                <select id="phone_brand" name="phone_brand" @required($trackingMethod === \App\Models\PhoneReport::METHOD_IMEI) @disabled($trackingMethod !== \App\Models\PhoneReport::METHOD_IMEI) class="input @error('phone_brand') input-error @enderror">
                                    <option value="" disabled @selected(old('phone_brand') === null || old('phone_brand') === '')>Select a brand</option>
                                    @foreach ($brands as $brand)
                                        <option value="{{ $brand }}" @selected(old('phone_brand') === $brand)>{{ $brand }}</option>
                                    @endforeach
                                </select>
                                <x-field-error name="phone_brand" />
                            </div>

                            <div data-tracking-field="{{ \App\Models\PhoneReport::METHOD_IMEI }}" class="{{ $trackingMethod === \App\Models\PhoneReport::METHOD_IMEI ? '' : 'hidden' }}">
                                <label for="phone_model" class="label">Phone Model <span class="text-rose-500">*</span></label>
                                <input id="phone_model" name="phone_model" type="text" value="{{ old('phone_model') }}" @required($trackingMethod === \App\Models\PhoneReport::METHOD_IMEI) @disabled($trackingMethod !== \App\Models\PhoneReport::METHOD_IMEI) maxlength="120" placeholder="e.g. Galaxy S24 Ultra" class="input @error('phone_model') input-error @enderror">
                                <x-field-error name="phone_model" />
                            </div>
                        </div>

                        <div class="flex flex-col-reverse gap-3 border-t border-mist-100 pt-6 sm:flex-row sm:items-center sm:justify-between">
                            <a href="{{ route('track') }}" class="btn-white">
                                @include('partials.icon', ['name' => 'arrow-left', 'class' => 'h-4 w-4'])
                                Track another ID
                            </a>
                            <button type="submit" class="btn-primary btn-lg">
                                @include('partials.icon', ['name' => 'signal', 'class' => 'h-5 w-5'])
                                Start Tracking
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection
