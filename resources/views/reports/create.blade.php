@extends('layouts.flow')

@section('title', 'Start Tracking')
@section('header', 'Start Tracking')
@section('subheader', 'Fill the form, pay ₦5,000, then receive your tracking ID')

@section('content')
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

                    <div>
                        <label for="customer_email" class="label">Email Address <span class="text-rose-500">*</span></label>
                        <input id="customer_email" name="customer_email" type="email" value="{{ old('customer_email') }}" required maxlength="255" autocomplete="email" placeholder="you@example.com" class="input @error('customer_email') input-error @enderror">
                        <p class="field-hint">We will email your tracking ID to this address once payment is confirmed.</p>
                        <x-field-error name="customer_email" />
                    </div>

                    <div class="flex flex-col-reverse gap-3 border-t border-mist-100 pt-6 sm:flex-row sm:items-center sm:justify-between">
                        <a href="{{ route('home') }}" class="btn-white">
                            @include('partials.icon', ['name' => 'arrow-left', 'class' => 'h-4 w-4'])
                            Cancel
                        </a>
                        <button type="submit" class="btn-primary btn-lg">
                            @include('partials.icon', ['name' => 'signal', 'class' => 'h-5 w-5'])
                            Continue
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
