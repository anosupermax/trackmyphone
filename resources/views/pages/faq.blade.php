@extends('layouts.app')

@section('title', 'FAQ — Track My Phone')
@section('meta_description', 'Answers to common questions about payments, tracking updates, location history and account privacy on Track My Phone.')

@section('content')
    <section class="bg-mist-50 py-20 lg:py-28">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-12 lg:gap-16">
                <div class="lg:col-span-4">
                    <span class="eyebrow-dark">
                        @include('partials.icon', ['name' => 'information-circle', 'class' => 'h-3.5 w-3.5'])
                        FAQ
                    </span>
                    <h1 class="mt-5 text-3xl font-extrabold leading-tight tracking-tight text-navy-900 sm:text-4xl">Frequently Asked Questions</h1>
                    <p class="mt-4 text-base leading-relaxed text-slate-600">
                        Everything you need to know about how tracking works and how we keep sample data clearly separated from reality.
                    </p>

                    <div class="card mt-8 p-5">
                        <p class="flex items-center gap-2 text-sm font-extrabold text-navy-900">
                            @include('partials.icon', ['name' => 'shield-check', 'class' => 'h-5 w-5 text-brand-600'])
                            Lost your phone in real life?
                        </p>
                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            Report the theft to the nearest police station and ask your network provider to block the device and SIM. Track My Phone only shows sample data and cannot locate real phones.
                        </p>
                    </div>
                </div>

                <div class="lg:col-span-8">
                    <div class="space-y-3.5">
                        @php
                            $faqs = [
                                [
                                    'q' => 'Is Track My Phone a real phone tracking service?',
                                    'a' => 'No. Track My Phone is an instant phone-tracking demo platform. It does not connect to mobile networks, devices or law-enforcement systems. The locations shown are taken from a predefined list of Nigerian places and are clearly labelled as sample data. They are never the actual location of a phone.',
                                ],
                                [
                                    'q' => 'How does the location engine choose a location?',
                                    'a' => 'When you submit a report, the engine selects an active location inside the state you selected. Every update selects another predefined location within that same state, and it never repeats the current one. Coordinates are restricted to Nigeria and can never fall outside the selected state\'s predefined locations.',
                                ],
                                [
                                    'q' => 'How often does the location update, and does it continue if I close my browser?',
                                    'a' => 'A new sample location is recorded every ' . $intervalMinutes . ' minutes. The updates are performed by a Laravel scheduled command on the server, so tracking continues even when you close the browser or switch off your device. When you return, your report shows the latest sample location, and the tracking page automatically refreshes when a new update arrives.',
                                ],
                                [
                                    'q' => 'What details do I need to submit a report?',
                                    'a' => 'You need the phone number, phone brand, phone model, the state and city or LGA where the phone was stolen, and the date of the theft. An IMEI number, a police or case reference and a short description are optional. We deliberately do not ask for your NIN or any other national identification number.',
                                ],
                                [
                                    'q' => 'Can I view previous sample locations?',
                                    'a' => 'Yes. Every sample update is saved in the database against your report. The tracking page lists the full location history with city, state, sample coordinates and timestamps, and plots the points on the map so you can see how the sample route moved.',
                                ],
                                [
                                    'q' => 'Do I need an account to use Track My Phone?',
                                    'a' => 'No. There is no registration or login. Fill the tracking form, complete the payment and you will be given a unique tracking ID. Enter that ID on the Track page to see your phone details and location at any time. Keep your tracking ID private because anyone with it can open your tracking page.',
                                ],
                                [
                                    'q' => 'Can I mark my phone as recovered?',
                                    'a' => 'Yes. From your tracking page you can mark a report as recovered, which completes the tracking session and stops further updates. Administrators can also pause, reactivate or complete tracking sessions, and can remove fraudulent or inappropriate reports.',
                                ],
                                [
                                    'q' => 'Is my data secure?',
                                    'a' => 'Every form is protected with CSRF tokens, all input is validated, database queries use Laravel\'s parameterised query builder and sensitive routes are rate limited. Payments are processed and verified by Paystack before tracking starts. Administrator access uses a separate account and login.',
                                ],
                            ];
                        @endphp

                        @foreach ($faqs as $faq)
                            <details class="group card overflow-hidden" @if ($loop->first) open @endif>
                                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-5 py-4.5 text-left text-sm font-extrabold text-navy-900 transition hover:text-brand-700 sm:px-6 sm:text-base">
                                    <span>{{ $faq['q'] }}</span>
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-mist-50 text-slate-500 transition group-open:rotate-180 group-open:bg-brand-50 group-open:text-brand-600">
                                        @include('partials.icon', ['name' => 'chevron-down', 'class' => 'h-4 w-4'])
                                    </span>
                                </summary>
                                <div class="border-t border-mist-100 px-5 pb-5 pt-4 text-sm leading-relaxed text-slate-600 sm:px-6">
                                    {{ $faq['a'] }}
                                </div>
                            </details>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
