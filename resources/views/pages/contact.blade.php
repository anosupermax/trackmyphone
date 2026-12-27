@extends('layouts.app')

@section('title', 'Contact — Track My Phone')
@section('meta_description', 'Contact the Track My Phone support team for help with your account, payments or tracking reports.')

@section('content')
    <section class="hero-glow bg-grid-light relative overflow-hidden py-16 text-white sm:py-20 lg:py-24">
        <div class="pointer-events-none absolute -left-24 top-16 h-80 w-80 rounded-full bg-brand-500/20 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <span class="eyebrow-light">
                @include('partials.icon', ['name' => 'envelope', 'class' => 'h-3.5 w-3.5'])
                Contact
            </span>
            <h1 class="mt-5 max-w-3xl text-4xl font-extrabold leading-[1.08] tracking-tight sm:text-5xl">Contact Us</h1>
            <p class="mt-5 max-w-2xl text-base leading-relaxed text-slate-300 sm:text-lg">
                Questions about your account, a payment or a tracking report? Reach out to the Track My Phone support team and we will get back to you.
            </p>
        </div>
    </section>

    <section class="bg-white py-20 lg:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-6 lg:grid-cols-3">
                <div class="card p-6 sm:p-7">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'envelope', 'class' => 'h-6 w-6'])</span>
                    <h2 class="mt-5 text-lg font-extrabold tracking-tight text-navy-900">Email support</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Send us a message and our support team will reply within one business day.</p>
                    <a href="mailto:{{ config('tracking.support_email') }}" class="mt-4 inline-flex items-center gap-1.5 text-sm font-bold text-brand-600 transition hover:text-brand-700">
                        {{ config('tracking.support_email') }}
                        @include('partials.icon', ['name' => 'arrow-up-right', 'class' => 'h-4 w-4'])
                    </a>
                </div>

                <div class="card p-6 sm:p-7">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'phone', 'class' => 'h-6 w-6'])</span>
                    <h2 class="mt-5 text-lg font-extrabold tracking-tight text-navy-900">Phone support</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Speak with a support agent during working hours.</p>
                    <a href="tel:+2348030000000" class="mt-4 inline-flex items-center gap-1.5 text-sm font-bold text-brand-600 transition hover:text-brand-700">
                        0803 000 0000
                        @include('partials.icon', ['name' => 'arrow-up-right', 'class' => 'h-4 w-4'])
                    </a>
                </div>

                <div class="card p-6 sm:p-7">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'map-pin', 'class' => 'h-6 w-6'])</span>
                    <h2 class="mt-5 text-lg font-extrabold tracking-tight text-navy-900">Office</h2>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Lagos, Nigeria</p>
                    <p class="mt-4 text-sm font-bold text-navy-900">Monday &ndash; Friday</p>
                    <p class="mt-1 flex items-center gap-2 text-sm text-slate-600">
                        @include('partials.icon', ['name' => 'clock', 'class' => 'h-4 w-4 text-brand-600'])
                        9:00 AM &ndash; 5:00 PM (WAT)
                    </p>
                </div>
            </div>

            <div class="mt-10 grid gap-6 lg:grid-cols-2">
                <div class="card p-6 sm:p-8">
                    <h2 class="flex items-center gap-2 text-lg font-extrabold tracking-tight text-navy-900">
                        @include('partials.icon', ['name' => 'shield-check', 'class' => 'h-5 w-5 text-brand-600'])
                        Lost your phone?
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600">
                        Report the theft to the Nigeria Police Force and ask your network provider to block the device and SIM as soon as possible. Keep your report ID and payment reference ready if you contact support about a tracking session.
                    </p>
                </div>

                <div class="card p-6 sm:p-8">
                    <h2 class="flex items-center gap-2 text-lg font-extrabold tracking-tight text-navy-900">
                        @include('partials.icon', ['name' => 'information-circle', 'class' => 'h-5 w-5 text-brand-600'])
                        Common questions
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600">
                        Answers about payments, tracking updates, account privacy and marking a phone as recovered are covered in our frequently asked questions.
                    </p>
                    <a href="{{ route('faq') }}" class="mt-4 inline-flex items-center gap-1.5 text-sm font-bold text-brand-600 transition hover:text-brand-700">
                        Read the FAQ
                        @include('partials.icon', ['name' => 'arrow-right', 'class' => 'h-4 w-4'])
                    </a>
                </div>
            </div>

            <div id="contact-form" class="mt-10 scroll-mt-24">
                @include('partials.flash')

                <form method="POST" action="{{ route('contact.store') }}" class="card overflow-hidden" novalidate>
                    @csrf
                    <input type="text" name="website" value="" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">

                    <div class="border-b border-mist-100 px-5 py-5 sm:px-7">
                        <div class="flex items-center gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'envelope', 'class' => 'h-5 w-5'])</span>
                            <div>
                                <h2 class="text-base font-extrabold tracking-tight text-navy-900">Send us a message</h2>
                                <p class="text-xs text-slate-500">Fill the form and our support team will reply within one business day.</p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-5 px-5 py-6 sm:px-7">
                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="name" class="label">Full Name <span class="text-rose-500">*</span></label>
                                <input id="name" name="name" type="text" value="{{ old('name') }}" required maxlength="120" autocomplete="name" placeholder="e.g. Ada Obi" class="input @error('name') input-error @enderror">
                                <x-field-error name="name" />
                            </div>

                            <div>
                                <label for="email" class="label">Email Address <span class="text-rose-500">*</span></label>
                                <input id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email" placeholder="you@example.com" class="input @error('email') input-error @enderror">
                                <x-field-error name="email" />
                            </div>
                        </div>

                        <div>
                            <label for="subject" class="label">Subject <span class="text-rose-500">*</span></label>
                            <input id="subject" name="subject" type="text" value="{{ old('subject') }}" required maxlength="150" placeholder="e.g. Question about my payment" class="input @error('subject') input-error @enderror">
                            <x-field-error name="subject" />
                        </div>

                        <div>
                            <label for="message" class="label">Message <span class="text-rose-500">*</span></label>
                            <textarea id="message" name="message" rows="6" required maxlength="2000" placeholder="Tell us how we can help." class="input @error('message') input-error @enderror">{{ old('message') }}</textarea>
                            <p class="field-hint">Up to 2,000 characters. Do not include bank details, passwords or identification numbers.</p>
                            <x-field-error name="message" />
                        </div>

                        <div class="flex flex-col-reverse gap-3 border-t border-mist-100 pt-6 sm:flex-row sm:items-center sm:justify-between">
                            <p class="text-xs leading-relaxed text-slate-500">
                                Prefer email? Write to <a href="mailto:{{ config('tracking.support_email') }}" class="font-bold text-brand-600 transition hover:text-brand-700">{{ config('tracking.support_email') }}</a>.
                            </p>
                            <button type="submit" class="btn-primary btn-lg">
                                @include('partials.icon', ['name' => 'envelope', 'class' => 'h-5 w-5'])
                                Send Message
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
