@extends('layouts.app')

@section('title', 'Start Tracking — Track My Phone')
@section('meta_description', 'Enter your phone details, complete the ₦25,000 payment and start tracking on an interactive map of Nigeria.')

@section('content')
    <section class="relative overflow-hidden bg-navy-950 bg-grid-light py-20 text-white lg:py-28">
        <div class="pointer-events-none absolute -right-24 top-10 h-96 w-96 rounded-full bg-brand-500/20 blur-3xl"></div>

        <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-12 lg:gap-16 lg:px-8">
            <div class="lg:col-span-6">
                <span class="eyebrow-light">
                    @include('partials.icon', ['name' => 'document-text', 'class' => 'h-3.5 w-3.5'])
                    Start tracking
                </span>
                <h1 class="mt-5 text-3xl font-extrabold leading-tight tracking-tight sm:text-4xl">Start Tracking</h1>
                <p class="mt-5 max-w-xl text-base leading-relaxed text-slate-300">
                    Give us the essential details about the phone and where it was stolen. Choose to track using either the phone number or the IMEI — whichever you prefer. The form is short, validated and saved privately to your account. Once you complete the ₦25,000 payment, tracking begins.
                </p>

                <div class="mt-8 grid gap-3 sm:grid-cols-2">
                    @php
                        $needs = [
                            ['icon' => 'phone', 'label' => 'Phone brand & model'],
                            ['icon' => 'identification', 'label' => 'Phone number or IMEI — your choice'],
                            ['icon' => 'map-pin', 'label' => 'State, city or LGA'],
                            ['icon' => 'calendar', 'label' => 'Date the phone was stolen'],
                            ['icon' => 'document-text', 'label' => 'Short description of what happened'],
                        ];
                    @endphp
                    @foreach ($needs as $need)
                        <div class="card-dark flex items-center gap-3 p-3.5">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-brand-500/15 text-brand-300">@include('partials.icon', ['name' => $need['icon'], 'class' => 'h-4 w-4'])</span>
                            <span class="text-sm font-semibold text-slate-200">{{ $need['label'] }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6 flex items-start gap-3 rounded-2xl border border-rose-300/20 bg-rose-400/10 p-4 text-xs leading-relaxed text-rose-100">
                    @include('partials.icon', ['name' => 'shield-check', 'class' => 'mt-0.5 h-4 w-4 shrink-0 text-rose-200'])
                    <p><span class="font-extrabold">We never collect NIN numbers.</span> Do not type any national identification number anywhere on this platform.</p>
                </div>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    @auth
                        <a href="{{ route('reports.create') }}" class="btn-primary btn-lg">
                            Start Tracking
                            @include('partials.icon', ['name' => 'arrow-right', 'class' => 'h-5 w-5'])
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn-primary btn-lg">
                            Create an account to start
                            @include('partials.icon', ['name' => 'arrow-right', 'class' => 'h-5 w-5'])
                        </a>
                        <a href="{{ route('login') }}" class="btn-outline-light btn-lg">Log in</a>
                    @endauth
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="relative mx-auto max-w-lg" aria-hidden="true">
                    <div class="absolute -inset-3 rounded-[2rem] bg-gradient-to-br from-brand-500/30 to-transparent blur-2xl"></div>
                    <div class="relative rounded-3xl border border-white/10 bg-navy-900/80 p-6 shadow-2xl backdrop-blur sm:p-7">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-extrabold text-white">Report preview</p>
                            <span class="demo-badge">Illustration</span>
                        </div>
                        <p class="mt-1 text-xs text-slate-400">This is a static preview of how a report is summarised. It is not a submitted report.</p>

                        <div class="mt-5 space-y-3">
                            @php
                                $preview = [
                                    ['label' => 'Phone', 'value' => 'Samsung Galaxy S24 Ultra'],
                                    ['label' => 'Phone number', 'value' => '0803*****67'],
                                    ['label' => 'State', 'value' => 'Lagos'],
                                    ['label' => 'City / LGA', 'value' => 'Ikeja'],
                                    ['label' => 'Date stolen', 'value' => now()->subDays(2)->format('j M Y')],
                                    ['label' => 'Case reference', 'value' => 'LAG/CR/2026/001'],
                                ];
                            @endphp
                            @foreach ($preview as $row)
                                <div class="flex items-center justify-between gap-4 rounded-xl border border-white/5 bg-white/[0.04] px-4 py-3">
                                    <span class="text-[11px] font-extrabold uppercase tracking-[0.12em] text-slate-400">{{ $row['label'] }}</span>
                                    <span class="truncate text-right text-xs font-bold text-white sm:text-sm">{{ $row['value'] }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-5 flex items-center justify-between rounded-2xl border border-brand-400/20 bg-brand-500/10 px-4 py-3.5">
                            <div class="flex items-center gap-3">
                                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-500 text-white">@include('partials.icon', ['name' => 'signal', 'class' => 'h-4 w-4'])</span>
                                <div>
                                    <p class="text-xs font-extrabold text-white">Tracking starts instantly</p>
                                    <p class="text-[11px] text-slate-400">Tracking begins in Lagos</p>
                                </div>
                            </div>
                            <span class="rounded-full bg-amber-300/15 px-2.5 py-1 text-[9px] font-extrabold uppercase tracking-[0.12em] text-amber-200">Sample</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
