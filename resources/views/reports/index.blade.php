@extends('layouts.dashboard')

@section('title', 'My Reports')
@section('header', 'My Reports')
@section('subheader', 'All phone reports saved to your account')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-extrabold tracking-tight text-navy-900">Submitted reports</h2>
                <p class="mt-1 text-sm text-slate-500">Open any report to view its interactive map, sample location and saved history.</p>
            </div>
            <a href="{{ route('reports.create') }}" class="btn-primary shrink-0">
                @include('partials.icon', ['name' => 'plus', 'class' => 'h-4 w-4'])
                TRACK MY PHONE
            </a>
        </div>

        {{-- Status tabs --}}
        <div class="flex flex-wrap gap-2" role="tablist" aria-label="Filter reports by tracking status">
            @php
                $tabs = [
                    ['key' => null, 'label' => 'All reports', 'count' => $counts['all']],
                    ['key' => 'active', 'label' => 'Active tracking', 'count' => $counts['active']],
                    ['key' => 'paused', 'label' => 'Paused', 'count' => $counts['paused']],
                    ['key' => 'completed', 'label' => 'Completed', 'count' => $counts['completed']],
                ];
            @endphp
            @foreach ($tabs as $tab)
                <a href="{{ route('reports.index', $tab['key'] ? ['status' => $tab['key']] : []) }}"
                   class="inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-bold transition {{ $status === $tab['key'] ? 'bg-navy-900 text-white shadow-lg shadow-navy-900/15' : 'border border-mist-200 bg-white text-slate-600 hover:border-brand-200 hover:text-brand-700' }}"
                   @if ($status === $tab['key']) aria-current="page" @endif>
                    {{ $tab['label'] }}
                    <span class="rounded-full px-2 py-0.5 text-[11px] font-extrabold {{ $status === $tab['key'] ? 'bg-white/15 text-white' : 'bg-mist-100 text-slate-500' }}">{{ $tab['count'] }}</span>
                </a>
            @endforeach
        </div>

        <div class="demo-banner">
            @include('partials.icon', ['name' => 'exclamation-triangle', 'class' => 'mt-0.5 h-5 w-5 shrink-0 text-amber-600'])
            <p class="leading-relaxed">
                <span class="font-extrabold">Sample data notice:</span> every status and location shown here belongs to a sample tracking session. Sample coordinates never represent the actual location of a phone.
            </p>
        </div>

        <section class="card overflow-hidden">
            @if ($reports->isEmpty())
                <div class="flex flex-col items-center justify-center px-6 py-16 text-center">
                    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'queue-list', 'class' => 'h-7 w-7'])</span>
                    @if ($status !== null)
                        <h3 class="mt-4 text-base font-extrabold text-navy-900">No reports with this status</h3>
                        <p class="mt-1.5 max-w-sm text-sm leading-relaxed text-slate-500">You don't have any reports matching this filter right now.</p>
                        <a href="{{ route('reports.index') }}" class="btn-white mt-5">Show all reports</a>
                    @else
                        <h3 class="mt-4 text-base font-extrabold text-navy-900">You haven't reported a phone yet</h3>
                        <p class="mt-1.5 max-w-sm text-sm leading-relaxed text-slate-500">Submit your first report to start a sample tracking session and see sample locations on the map.</p>
                        <a href="{{ route('reports.create') }}" class="btn-primary mt-5">
                            @include('partials.icon', ['name' => 'plus', 'class' => 'h-4 w-4'])
                            TRACK MY PHONE
                        </a>
                    @endif
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-mist-100">
                        <thead class="bg-mist-50/70">
                            <tr>
                                <th class="table-th">Report ID</th>
                                <th class="table-th">Phone brand</th>
                                <th class="table-th">Phone model</th>
                                <th class="table-th">Identifier</th>
                                <th class="table-th">State reported stolen</th>
                                <th class="table-th">Date reported</th>
                                <th class="table-th">Tracking status</th>
                                <th class="table-th text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-mist-100">
                            @foreach ($reports as $report)
                                <tr class="transition hover:bg-mist-50/60">
                                    <td class="table-td">
                                        <span class="font-mono text-xs font-bold text-navy-900">{{ $report->report_code }}</span>
                                    </td>
                                    <td class="table-td font-bold text-navy-900">{{ $report->phone_brand }}</td>
                                    <td class="table-td">{{ $report->phone_model }}</td>
                                    <td class="table-td">
                                        <span class="block font-mono text-xs text-navy-900">{{ $report->masked_identifier }}</span>
                                        <span class="block text-[11px] text-slate-400">{{ $report->tracking_method_label }}</span>
                                    </td>
                                    <td class="table-td">
                                        <span class="block font-semibold text-navy-900">{{ $report->state }}</span>
                                        <span class="block text-xs text-slate-400">{{ $report->city }}</span>
                                    </td>
                                    <td class="table-td whitespace-nowrap">{{ $report->created_at?->format('j M Y') }}</td>
                                    <td class="table-td"><x-status-badge :status="$report->simulation_status" /></td>
                                    <td class="table-td text-right">
                                        <a href="{{ route('reports.show', $report) }}" class="btn-primary btn-sm">
                                            View tracking
                                            @include('partials.icon', ['name' => 'arrow-right', 'class' => 'h-3.5 w-3.5'])
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($reports->hasPages())
                    <div class="border-t border-mist-100 px-5 py-4">
                        {{ $reports->links() }}
                    </div>
                @endif
            @endif
        </section>
    </div>
@endsection
