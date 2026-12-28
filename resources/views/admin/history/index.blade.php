@extends('layouts.admin')

@section('title', 'Location History')
@section('header', 'Location History')
@section('subheader', 'Every sample location update saved by the scheduler')

@section('content')
    <div class="space-y-6">
        <form method="GET" action="{{ route('admin.history.index') }}" class="filter-bar">
            <div class="min-w-0 flex-1">
                <label for="q" class="label">Search history</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex w-11 items-center justify-center text-slate-400">@include('partials.icon', ['name' => 'search', 'class' => 'h-4 w-4'])</span>
                    <input id="q" name="q" type="search" value="{{ $filters['q'] }}" placeholder="Report ID, city, phone brand or model" class="input pl-11">
                </div>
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
                @if ($filters['q'] !== '' || $filters['state'] !== '')
                    <a href="{{ route('admin.history.index') }}" class="btn-white">Reset</a>
                @endif
            </div>
        </form>

        <section class="card overflow-hidden">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-mist-100 px-5 py-4 sm:px-6">
                <div>
                    <h2 class="text-base font-extrabold tracking-tight text-navy-900">Sample location updates</h2>
                    <p class="text-xs text-slate-500">{{ $history->total() }} {{ \Illuminate\Support\Str::plural('update', $history->total()) }} found &middot; newest first</p>
                </div>
                <span class="demo-badge">Sample data only</span>
            </div>

            @if ($history->isEmpty())
                <div class="flex flex-col items-center justify-center px-6 py-14 text-center">
                    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'clock', 'class' => 'h-7 w-7'])</span>
                    <h3 class="mt-4 text-base font-extrabold text-navy-900">No sample updates found</h3>
                    <p class="mt-1.5 max-w-sm text-sm text-slate-500">Updates are recorded automatically every time the scheduler runs for an active report.</p>
                    @if ($filters['q'] !== '' || $filters['state'] !== '')
                        <a href="{{ route('admin.history.index') }}" class="btn-white mt-5">Clear filters</a>
                    @endif
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-mist-100">
                        <thead class="bg-mist-50/70">
                            <tr>
                                <th class="table-th">Update</th>
                                <th class="table-th">Report</th>
                                <th class="table-th">User</th>
                                <th class="table-th">City</th>
                                <th class="table-th">Sample coordinates</th>
                                <th class="table-th">Recorded at</th>
                                <th class="table-th text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-mist-100">
                            @foreach ($history as $point)
                                <tr class="transition hover:bg-mist-50/60">
                                    <td class="table-td">
                                        <span class="font-mono text-xs font-bold text-navy-900">#{{ $point->update_number }}</span>
                                        @if ($point->is_initial)
                                            <span class="mt-1 block w-fit rounded-full bg-brand-50 px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wide text-brand-700 ring-1 ring-brand-100">Initial</span>
                                        @endif
                                    </td>
                                    <td class="table-td">
                                        @if ($point->phoneReport)
                                            <a href="{{ route('admin.reports.show', $point->phoneReport) }}" class="font-mono text-xs font-bold text-brand-600 hover:text-brand-700">{{ $point->phoneReport->report_code }}</a>
                                            <span class="mt-0.5 block text-xs text-slate-500">{{ $point->phoneReport->phone_brand }} {{ $point->phoneReport->phone_model }}</span>
                                        @else
                                            <span class="text-xs text-slate-400">Deleted report</span>
                                        @endif
                                    </td>
                                    <td class="table-td">
                                        @if ($point->phoneReport?->user)
                                            <span class="block font-bold text-navy-900">{{ $point->phoneReport->user->full_name }}</span>
                                            <span class="block text-xs text-slate-400">{{ $point->phoneReport->user->email }}</span>
                                        @else
                                            <span class="block text-xs font-semibold text-slate-500">Guest customer</span>
                                            <span class="block text-xs text-slate-400">{{ $point->phoneReport?->tracking_id }}</span>
                                        @endif
                                    </td>
                                    <td class="table-td">
                                        <span class="block font-bold text-navy-900">{{ $point->city }}</span>
                                        <span class="block text-xs text-slate-400">{{ $point->state }}</span>
                                    </td>
                                    <td class="table-td whitespace-nowrap font-mono text-xs">{{ number_format((float) $point->latitude, 5) }}, {{ number_format((float) $point->longitude, 5) }}</td>
                                    <td class="table-td whitespace-nowrap">
                                        <span class="block font-semibold text-navy-900">{{ $point->simulated_at?->format('j M Y') }}</span>
                                        <span class="block text-xs text-slate-400">{{ $point->simulated_at?->format('g:i A') }} &middot; {{ $point->simulated_at?->diffForHumans() }}</span>
                                    </td>
                                    <td class="table-td text-right">
                                        <form method="POST" action="{{ route('admin.history.destroy', $point) }}" data-confirm="Permanently delete location update #{{ $point->update_number }} ({{ $point->city }}, {{ $point->state }})? This cannot be undone.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-soft-danger btn-sm">
                                                @include('partials.icon', ['name' => 'trash', 'class' => 'h-3.5 w-3.5'])
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($history->hasPages())
                    <div class="border-t border-mist-100 px-5 py-4">{{ $history->links() }}</div>
                @endif
            @endif
        </section>
    </div>
@endsection
