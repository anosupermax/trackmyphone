@extends('layouts.flow')

@section('title', 'Start Tracking')
@section('header', 'Start Tracking')
@section('subheader', 'Fill the form, pay ₦25,000, then receive your tracking ID')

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
                                    <p class="text-xs text-slate-500">Choose how you want to track it, then tell us about the phone.</p>
                                </div>
                            </div>
                            <span class="rounded-full bg-brand-50 px-3 py-1 text-[11px] font-extrabold uppercase tracking-wide text-brand-700 ring-1 ring-brand-100">No account needed</span>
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
                        <div data-tracking-field="{{ \App\Models\PhoneReport::METHOD_PHONE_NUMBER }}">
                            <label for="phone_number" class="label">Phone Number <span class="text-rose-500">*</span></label>
                            <input id="phone_number" name="phone_number" type="tel" value="{{ old('phone_number') }}" @required($trackingMethod === \App\Models\PhoneReport::METHOD_PHONE_NUMBER) autocomplete="tel" inputmode="tel" placeholder="e.g. 08031234567" class="input @error('phone_number') input-error @enderror">
                            <p class="field-hint">The number of the stolen phone. Nigerian formats are accepted.</p>
                            <x-field-error name="phone_number" />
                        </div>

                        <div data-tracking-field="{{ \App\Models\PhoneReport::METHOD_IMEI }}">
                            <label for="imei" class="label">IMEI Number <span class="text-rose-500">*</span></label>
                            <input id="imei" name="imei" type="text" value="{{ old('imei') }}" @required($trackingMethod === \App\Models\PhoneReport::METHOD_IMEI) inputmode="numeric" maxlength="20" placeholder="14 to 17 digits" class="input @error('imei') input-error @enderror">
                            <p class="field-hint">Find it on the phone box or dial *#06# on the device. Digits only.</p>
                            <x-field-error name="imei" />
                        </div>

                        <div>
                            <label for="phone_brand" class="label">Phone Brand <span class="text-rose-500">*</span></label>
                            <select id="phone_brand" name="phone_brand" required class="input @error('phone_brand') input-error @enderror">
                                <option value="" disabled @selected(old('phone_brand') === null || old('phone_brand') === '')>Select a brand</option>
                                @foreach ($brands as $brand)
                                    <option value="{{ $brand }}" @selected(old('phone_brand') === $brand)>{{ $brand }}</option>
                                @endforeach
                            </select>
                            <x-field-error name="phone_brand" />
                        </div>

                        <div>
                            <label for="phone_model" class="label">Phone Model <span class="text-rose-500">*</span></label>
                            <input id="phone_model" name="phone_model" type="text" value="{{ old('phone_model') }}" required maxlength="120" placeholder="e.g. Galaxy S24 Ultra" class="input @error('phone_model') input-error @enderror">
                            <x-field-error name="phone_model" />
                        </div>
                    </div>
                </div>

                <div class="border-y border-mist-100 px-5 py-5 sm:px-7">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'map-pin', 'class' => 'h-5 w-5'])</span>
                        <div>
                            <h2 class="text-base font-extrabold tracking-tight text-navy-900">Theft details</h2>
                            <p class="text-xs text-slate-500">Where and when did it happen? This state is used for tracking.</p>
                        </div>
                    </div>
                </div>

                <div class="space-y-5 px-5 py-6 sm:px-7">
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="state" class="label">State Where the Phone Was Stolen <span class="text-rose-500">*</span></label>
                            <select id="state" name="state" required data-city-state class="input @error('state') input-error @enderror">
                                <option value="" disabled @selected(old('state') === null || old('state') === '')>Select a state</option>
                                @foreach ($states as $state)
                                    <option value="{{ $state }}" @selected(old('state') === $state)>{{ $state }}</option>
                                @endforeach
                            </select>
                            <p class="field-hint">All 36 states and the Federal Capital Territory are covered by predefined locations.</p>
                            <x-field-error name="state" />
                        </div>

                        <div>
                            <label for="city" class="label">City or Local Government Area <span class="text-rose-500">*</span></label>
                            <input id="city" name="city" type="text" value="{{ old('city') }}" required maxlength="100" list="city-suggestions" data-city-input autocomplete="off" placeholder="e.g. Ikeja" class="input @error('city') input-error @enderror">
                            <datalist id="city-suggestions"></datalist>
                            <p class="field-hint">Pick a suggested city or type any city/LGA in the selected state.</p>
                            <x-field-error name="city" />
                        </div>

                        <div>
                            <label for="stolen_at" class="label">Date the Phone Was Stolen <span class="text-rose-500">*</span></label>
                            <input id="stolen_at" name="stolen_at" type="date" value="{{ old('stolen_at') }}" required max="{{ now()->toDateString() }}" min="2000-01-01" class="input @error('stolen_at') input-error @enderror">
                            <x-field-error name="stolen_at" />
                        </div>
                    </div>

                    <div>
                        <label for="description" class="label">Additional Description <span class="font-semibold text-slate-400">(optional)</span></label>
                        <textarea id="description" name="description" rows="4" maxlength="2000" placeholder="Briefly describe what happened, distinguishing features of the phone, or any other helpful context." class="input @error('description') input-error @enderror">{{ old('description') }}</textarea>
                        <p class="field-hint">Up to 2,000 characters. Do not include bank details, passwords or identification numbers.</p>
                        <x-field-error name="description" />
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

    <script type="application/json" id="locations-by-state">@json($locationsByState)</script>
@endsection
