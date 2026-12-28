@extends('layouts.flow')

@section('title', 'Complete Payment')
@section('header', 'Complete Payment')
@section('subheader', 'Pay ₦5,000 to continue tracking')

@section('content')
    <div class="grid gap-6 xl:grid-cols-12">
        <div class="xl:col-span-12">
            <section class="card overflow-hidden">
                <div class="border-b border-mist-100 px-5 py-5 sm:px-7">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'shield-check', 'class' => 'h-5 w-5'])</span>
                        <div>
                            <h2 class="text-base font-extrabold tracking-tight text-navy-900">Pay ₦{{ number_format($fee) }} to continue tracking</h2>
                            <p class="text-xs text-slate-500">Your details are saved. Complete payment to start tracking this phone.</p>
                        </div>
                    </div>
                </div>

                <div class="space-y-5 px-5 py-6 sm:px-7">
                    <dl class="grid gap-4 sm:grid-cols-2">
                        <div class="rounded-2xl border border-mist-100 bg-mist-50/60 p-4">
                            <dt class="text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-400">Report reference</dt>
                            <dd class="mt-1 text-sm font-bold text-navy-900">{{ $report->report_code }}</dd>
                        </div>
                        <div class="rounded-2xl border border-mist-100 bg-mist-50/60 p-4">
                            <dt class="text-[10px] font-extrabold uppercase tracking-[0.14em] text-slate-400">{{ $report->tracksByImei() ? 'IMEI' : 'Phone number' }}</dt>
                            <dd class="mt-1 text-sm font-bold text-navy-900">{{ $report->tracksByImei() ? $report->imei : $report->phone_number }}</dd>
                        </div>
                    </dl>

                    <p class="rounded-2xl border border-brand-100 bg-brand-50/60 px-4 py-3 text-xs leading-relaxed text-slate-600">
                        Your unique tracking ID will be generated after payment is confirmed and emailed to {{ $report->notificationEmail() ?? 'your email address' }}. Save it to check your phone's location anytime.
                    </p>

                    <form method="POST" action="{{ route('reports.payment.pay', ['token' => $report->access_token]) }}" class="flex flex-col-reverse gap-3 border-t border-mist-100 pt-6 sm:flex-row sm:items-center sm:justify-between">
                        @csrf
                        <a href="{{ route('home') }}" class="btn-white">
                            @include('partials.icon', ['name' => 'arrow-left', 'class' => 'h-4 w-4'])
                            Cancel
                        </a>
                        <button type="submit" class="btn-primary btn-lg">
                            @include('partials.icon', ['name' => 'lock-closed', 'class' => 'h-5 w-5'])
                            Pay ₦{{ number_format($fee) }} with Paystack
                        </button>
                    </form>
                </div>
            </section>
        </div>
    </div>
@endsection
