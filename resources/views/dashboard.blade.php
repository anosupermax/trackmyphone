@extends('layouts.dashboard')

@section('title', 'Dashboard')
@section('header', 'Dashboard')
@section('subheader', 'Overview of your phone reports and tracking activity')

@section('content')
    <div class="space-y-6">
        {{-- Welcome panel --}}
        <section class="hero-glow bg-grid-light relative overflow-hidden rounded-3xl p-6 text-white sm:p-8">
            <div class="pointer-events-none absolute -right-10 -top-16 h-64 w-64 rounded-full bg-brand-500/30 blur-3xl"></div>

            <div class="relative flex flex-col gap-6 xl:flex-row xl:items-start xl:justify-between">
                <div class="max-w-2xl">
                    <span class="eyebrow-light">
                        @include('partials.icon', ['name' => 'home', 'class' => 'h-3.5 w-3.5'])
                        Your dashboard
                    </span>
                    <h2 class="mt-4 text-2xl font-extrabold tracking-tight sm:text-3xl">
                        Welcome back, {{ $user->full_name }}.
                    </h2>
                    <p class="mt-2.5 text-sm leading-relaxed text-slate-300 sm:text-base">
                        Track your reported phones through clearly labelled sample routes. Every location comes from predefined Nigerian places &mdash; never a real device position.
                    </p>
                </div>

                <div class="flex shrink-0 items-center gap-3 rounded-2xl border border-white/10 bg-white/5 p-3 pr-5 backdrop-blur">
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-brand-400 to-brand-600 text-base font-extrabold text-white shadow-lg shadow-brand-500/30">{{ $user->initials }}</span>
                    <div class="leading-tight">
                        <p class="text-sm font-bold text-white">{{ $user->full_name }}</p>
                        <p class="text-xs text-slate-400">Member since {{ $user->created_at?->format('M Y') }}</p>
                    </div>
                </div>
            </div>

            <div class="relative mt-7 flex flex-wrap gap-2.5">
                <a href="{{ route('reports.create') }}" class="btn-primary">
                    @include('partials.icon', ['name' => 'phone', 'class' => 'h-4 w-4'])
                    TRACK MY PHONE
                </a>
                <a href="{{ route('reports.index') }}" class="btn-outline-light">
                    @include('partials.icon', ['name' => 'queue-list', 'class' => 'h-4 w-4'])
                    MY REPORTS
                </a>
                <a href="{{ route('profile.edit') }}" class="btn-outline-light">
                    @include('partials.icon', ['name' => 'user', 'class' => 'h-4 w-4'])
                    PROFILE
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-outline-light">
                        @include('partials.icon', ['name' => 'logout', 'class' => 'h-4 w-4'])
                        LOGOUT
                    </button>
                </form>
            </div>
        </section>

        {{-- Stats --}}
        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3" aria-label="Account statistics">
            <div class="card p-5">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="meta-label">Total phones reported</p>
                        <p class="mt-2 text-3xl font-extrabold tracking-tight text-navy-900">{{ $stats['total_reports'] }}</p>
                    </div>
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'phone', 'class' => 'h-5 w-5'])</span>
                </div>
                <p class="mt-3 text-xs text-slate-500">Reports saved to your account</p>
            </div>

            <div class="card p-5">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="meta-label">Active tracking sessions</p>
                        <p class="mt-2 text-3xl font-extrabold tracking-tight text-navy-900">{{ $stats['active_demos'] }}</p>
                    </div>
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">@include('partials.icon', ['name' => 'signal', 'class' => 'h-5 w-5'])</span>
                </div>
                <p class="mt-3 text-xs text-slate-500">Tracking sessions currently updating</p>
            </div>

            <div class="card p-5">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="meta-label">Completed reports</p>
                        <p class="mt-2 text-3xl font-extrabold tracking-tight text-navy-900">{{ $stats['completed_reports'] }}</p>
                    </div>
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'check-circle', 'class' => 'h-5 w-5'])</span>
                </div>
                <p class="mt-3 text-xs text-slate-500">Marked as recovered</p>
            </div>
        </section>

        {{-- Recent reports --}}
        <section class="card overflow-hidden">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-mist-100 px-5 py-4 sm:px-6">
                    <div>
                        <h3 class="text-base font-extrabold tracking-tight text-navy-900">Recent reports</h3>
                        <p class="text-xs text-slate-500">Your latest submitted phone reports</p>
                    </div>
                    <a href="{{ route('reports.index') }}" class="btn-white btn-sm">
                        View all
                        @include('partials.icon', ['name' => 'arrow-right', 'class' => 'h-3.5 w-3.5'])
                    </a>
                </div>

                @if ($recentReports->isEmpty())
                    <div class="flex flex-col items-center justify-center px-6 py-14 text-center">
                        <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'phone', 'class' => 'h-7 w-7'])</span>
                        <h4 class="mt-4 text-base font-extrabold text-navy-900">No reports yet</h4>
                        <p class="mt-1.5 max-w-sm text-sm leading-relaxed text-slate-500">Submit your first report to start a sample tracking session and see it on the map.</p>
                        <a href="{{ route('reports.create') }}" class="btn-primary mt-5">
                            @include('partials.icon', ['name' => 'plus', 'class' => 'h-4 w-4'])
                            TRACK MY PHONE
                        </a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-mist-100">
                            <thead class="bg-mist-50/70">
                                <tr>
                                    <th class="table-th">Report</th>
                                    <th class="table-th">Phone</th>
                                    <th class="table-th">State</th>
                                    <th class="table-th">Tracking</th>
                                    <th class="table-th text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-mist-100">
                                @foreach ($recentReports as $report)
                                    <tr class="transition hover:bg-mist-50/60">
                                        <td class="table-td">
                                            <span class="font-mono text-xs font-bold text-navy-900">{{ $report->report_code }}</span>
                                            <span class="mt-0.5 block text-xs text-slate-400">{{ $report->created_at?->format('j M Y') }}</span>
                                        </td>
                                        <td class="table-td">
                                            <span class="block font-bold text-navy-900">{{ $report->phone_brand }} {{ $report->phone_model }}</span>
                                            <span class="block text-xs text-slate-400">{{ $report->tracking_method_label }}: {{ $report->masked_identifier }}</span>
                                        </td>
                                        <td class="table-td">
                                            <span class="block font-semibold text-navy-900">{{ $report->state }}</span>
                                            @if ($report->current_city)
                                                <span class="block text-xs text-slate-400">Current: {{ $report->current_city }}</span>
                                            @endif
                                        </td>
                                        <td class="table-td"><x-status-badge :status="$report->simulation_status" /></td>
                                        <td class="table-td text-right">
                                            <a href="{{ route('reports.show', $report) }}" class="btn-white btn-sm">
                                                View tracking
                                                @include('partials.icon', ['name' => 'arrow-right', 'class' => 'h-3.5 w-3.5'])
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
    </div>
@endsection
