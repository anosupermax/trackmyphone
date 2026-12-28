@extends('layouts.admin')

@section('title', 'Phone Reports')
@section('header', 'Phone Reports')
@section('subheader', 'Inspect, pause, complete or delete phone reports')

@section('content')
    <div class="space-y-6">
        <form method="GET" action="{{ route('admin.reports.index') }}" class="filter-bar">
            <div class="min-w-0 flex-1">
                <label for="q" class="label">Search reports</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex w-11 items-center justify-center text-slate-400">@include('partials.icon', ['name' => 'search', 'class' => 'h-4 w-4'])</span>
                    <input id="q" name="q" type="search" value="{{ $filters['q'] }}" placeholder="Report ID, user, phone, brand, model or city" class="input pl-11">
                </div>
            </div>
            <div class="sm:w-44">
                <label for="status" class="label">Tracking status</label>
                <select id="status" name="status" class="input">
                    <option value="" @selected($filters['status'] === '')>All statuses</option>
                    <option value="active" @selected($filters['status'] === 'active')>Active</option>
                    <option value="paused" @selected($filters['status'] === 'paused')>Paused</option>
                    <option value="completed" @selected($filters['status'] === 'completed')>Completed</option>
                </select>
            </div>
            <div class="sm:w-56">
                <label for="state" class="label">State</label>
                <select id="state" name="state" class="input">
                    <option value="" @selected($filters['state'] === '')>All states</option>
                    @foreach ($states as $state)
                        <option value="{{ $state }}" @selected($filters['state'] === $state)>{{ $state }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn-navy">
                    @include('partials.icon', ['name' => 'search', 'class' => 'h-4 w-4'])
                    Filter
                </button>
                @if ($filters['q'] !== '' || $filters['status'] !== '' || $filters['state'] !== '')
                    <a href="{{ route('admin.reports.index') }}" class="btn-white">Reset</a>
                @endif
            </div>
        </form>

        <section class="card overflow-hidden">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-mist-100 px-5 py-4 sm:px-6">
                <div>
                    <h2 class="text-base font-extrabold tracking-tight text-navy-900">All submitted reports</h2>
                    <p class="text-xs text-slate-500">{{ $reports->total() }} {{ \Illuminate\Support\Str::plural('report', $reports->total()) }} found &middot; newest first</p>
                </div>
                <span class="demo-badge">Sample data only</span>
            </div>

            @if ($reports->isEmpty())
                <div class="flex flex-col items-center justify-center px-6 py-14 text-center">
                    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'document-text', 'class' => 'h-7 w-7'])</span>
                    <h3 class="mt-4 text-base font-extrabold text-navy-900">No reports found</h3>
                    <p class="mt-1.5 max-w-sm text-sm text-slate-500">Try adjusting your search or filters.</p>
                    @if ($filters['q'] !== '' || $filters['status'] !== '' || $filters['state'] !== '')
                        <a href="{{ route('admin.reports.index') }}" class="btn-white mt-5">Clear filters</a>
                    @endif
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-mist-100">
                        <thead class="bg-mist-50/70">
                            <tr>
                                <th class="table-th">Report</th>
                                <th class="table-th">User</th>
                                <th class="table-th">Phone</th>
                                <th class="table-th">State</th>
                                <th class="table-th">Tracking</th>
                                <th class="table-th">Last update</th>
                                <th class="table-th text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-mist-100">
                            @foreach ($reports as $report)
                                <tr class="transition hover:bg-mist-50/60">
                                    <td class="table-td">
                                        <a href="{{ route('admin.reports.show', $report) }}" class="font-mono text-xs font-bold text-brand-600 hover:text-brand-700">{{ $report->report_code }}</a>
                                        @if ($report->tracking_id)
                                            <span class="mt-0.5 block font-mono text-[11px] font-bold text-navy-900">{{ $report->tracking_id }}</span>
                                        @endif
                                        <span class="mt-0.5 block text-xs text-slate-400">{{ $report->created_at?->format('j M Y, g:i A') }}</span>
                                    </td>
                                    <td class="table-td">
                                        <span class="block font-bold text-navy-900">{{ $report->user?->full_name ?? 'Guest customer' }}</span>
                                        <span class="block text-xs text-slate-400">{{ $report->user?->email ?? $report->notificationEmail() ?? 'No account' }}</span>
                                    </td>
                                    <td class="table-td">
                                        <span class="block font-semibold text-navy-900">{{ $report->device_summary }}</span>
                                        <span class="block font-mono text-xs text-slate-400">{{ $report->tracking_method_label }}: {{ $report->masked_identifier }}</span>
                                    </td>
                                    <td class="table-td">
                                        <span class="block font-semibold text-navy-900">{{ $report->state }}</span>
                                        <span class="block text-xs text-slate-400">{{ $report->current_city ? 'Current: '.$report->current_city : 'No location yet' }}</span>
                                    </td>
                                    <td class="table-td">
                                        <x-status-badge :status="$report->simulation_status" />
                                        <span class="mt-1 block text-xs text-slate-400">{{ $report->location_history_count }} {{ \Illuminate\Support\Str::plural('update', $report->location_history_count) }}</span>
                                    </td>
                                    <td class="table-td whitespace-nowrap">
                                        @if ($report->last_simulated_at)
                                            <span class="block font-semibold text-navy-900">{{ $report->last_simulated_at->format('j M Y') }}</span>
                                            <span class="block text-xs text-slate-400">{{ $report->last_simulated_at->format('g:i A') }}</span>
                                        @else
                                            <span class="text-xs text-slate-400">Never</span>
                                        @endif
                                    </td>
                                    <td class="table-td">
                                        <div class="flex flex-wrap items-center justify-end gap-2">
                                            <a href="{{ route('admin.reports.show', $report) }}" class="btn-white btn-sm">
                                                @include('partials.icon', ['name' => 'eye', 'class' => 'h-3.5 w-3.5'])
                                                View
                                            </a>

                                            @if ($report->simulation_status !== \App\Models\PhoneReport::STATUS_COMPLETED)
                                                <form method="POST" action="{{ route('admin.reports.toggle', $report) }}" data-confirm="{{ $report->simulation_status === \App\Models\PhoneReport::STATUS_ACTIVE ? 'Pause tracking for '.$report->report_code.'?' : 'Activate tracking for '.$report->report_code.'?' }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn-sm {{ $report->simulation_status === \App\Models\PhoneReport::STATUS_ACTIVE ? 'btn-soft-danger' : 'btn-success' }}">
                                                        @include('partials.icon', ['name' => $report->simulation_status === \App\Models\PhoneReport::STATUS_ACTIVE ? 'pause' : 'play', 'class' => 'h-3.5 w-3.5'])
                                                        {{ $report->simulation_status === \App\Models\PhoneReport::STATUS_ACTIVE ? 'Pause' : 'Activate' }}
                                                    </button>
                                                </form>

                                                <form method="POST" action="{{ route('admin.reports.complete', $report) }}" data-confirm="Mark {{ $report->report_code }} as recovered and complete its tracking?">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn-success btn-sm">
                                                        @include('partials.icon', ['name' => 'check-circle', 'class' => 'h-3.5 w-3.5'])
                                                        Complete
                                                    </button>
                                                </form>
                                            @endif

                                            <form method="POST" action="{{ route('admin.reports.destroy', $report) }}" data-confirm="Permanently delete report {{ $report->report_code }} and its entire location history? This cannot be undone.">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-soft-danger btn-sm">
                                                    @include('partials.icon', ['name' => 'trash', 'class' => 'h-3.5 w-3.5'])
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($reports->hasPages())
                    <div class="border-t border-mist-100 px-5 py-4">{{ $reports->links() }}</div>
                @endif
            @endif
        </section>
    </div>
@endsection
