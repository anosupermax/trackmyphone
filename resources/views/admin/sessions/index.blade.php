@extends('layouts.admin')

@section('title', 'Tracking Sessions')
@section('header', 'Tracking Sessions')
@section('subheader', 'Active tracking sessions with a current sample location')

@section('content')
    <div class="space-y-6">
        <form method="GET" action="{{ route('admin.sessions.index') }}" class="filter-bar">
            <div class="min-w-0 flex-1">
                <label for="q" class="label">Search sessions</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex w-11 items-center justify-center text-slate-400">@include('partials.icon', ['name' => 'search', 'class' => 'h-4 w-4'])</span>
                    <input id="q" name="q" type="search" value="{{ $filters['q'] }}" placeholder="Report ID, user, phone, brand, model or current city" class="input pl-11">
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
                    <a href="{{ route('admin.sessions.index') }}" class="btn-white">Reset</a>
                @endif
            </div>
        </form>

        <section class="card overflow-hidden">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-mist-100 px-5 py-4 sm:px-6">
                <div>
                    <h2 class="text-base font-extrabold tracking-tight text-navy-900">Tracking sessions</h2>
                    <p class="text-xs text-slate-500">{{ $sessions->total() }} {{ \Illuminate\Support\Str::plural('session', $sessions->total()) }} with a sample location &middot; most recently updated first</p>
                </div>
                <span class="demo-badge">Sample data only</span>
            </div>

            @if ($sessions->isEmpty())
                <div class="flex flex-col items-center justify-center px-6 py-14 text-center">
                    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'signal', 'class' => 'h-7 w-7'])</span>
                    <h3 class="mt-4 text-base font-extrabold text-navy-900">No tracking sessions found</h3>
                    <p class="mt-1.5 max-w-sm text-sm text-slate-500">Sessions appear here once a report has a sample location.</p>
                    @if ($filters['q'] !== '' || $filters['status'] !== '' || $filters['state'] !== '')
                        <a href="{{ route('admin.sessions.index') }}" class="btn-white mt-5">Clear filters</a>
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
                                <th class="table-th">Current location</th>
                                <th class="table-th">Updates</th>
                                <th class="table-th">Status</th>
                                <th class="table-th">Last / next update</th>
                                <th class="table-th text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-mist-100">
                            @foreach ($sessions as $session)
                                <tr class="transition hover:bg-mist-50/60">
                                    <td class="table-td">
                                        <a href="{{ route('admin.reports.show', $session) }}" class="font-mono text-xs font-bold text-brand-600 hover:text-brand-700">{{ $session->report_code }}</a>
                                        @if ($session->tracking_id)
                                            <span class="mt-0.5 block font-mono text-[11px] font-bold text-navy-900">{{ $session->tracking_id }}</span>
                                        @endif
                                        <span class="mt-0.5 block text-xs text-slate-400">{{ $session->created_at?->format('j M Y') }}</span>
                                    </td>
                                    <td class="table-td">
                                        <span class="block font-bold text-navy-900">{{ $session->user?->full_name ?? 'Guest customer' }}</span>
                                        <span class="block text-xs text-slate-400">{{ $session->user?->email ?? 'No account' }}</span>
                                    </td>
                                    <td class="table-td">
                                        <span class="block font-semibold text-navy-900">{{ $session->phone_brand }} {{ $session->phone_model }}</span>
                                        <span class="block font-mono text-xs text-slate-400">{{ $session->masked_phone }}</span>
                                    </td>
                                    <td class="table-td">
                                        <span class="block font-bold text-navy-900">{{ $session->current_city }}</span>
                                        <span class="block text-xs text-slate-400">{{ $session->state }} &middot; {{ number_format((float) $session->current_latitude, 4) }}, {{ number_format((float) $session->current_longitude, 4) }}</span>
                                    </td>
                                    <td class="table-td">
                                        <span class="font-bold text-navy-900">{{ $session->updates_count }}</span>
                                        <span class="text-xs text-slate-400">{{ \Illuminate\Support\Str::plural('update', $session->updates_count) }}</span>
                                    </td>
                                    <td class="table-td"><x-status-badge :status="$session->simulation_status" /></td>
                                    <td class="table-td whitespace-nowrap">
                                        <span class="block text-xs font-semibold text-navy-900">{{ $session->last_simulated_at ? $session->last_simulated_at->format('j M Y, g:i A') : 'Not yet' }}</span>
                                        @if ($session->simulation_status === \App\Models\PhoneReport::STATUS_ACTIVE && $session->next_update_at)
                                            <span class="block text-xs text-slate-400">Next {{ $session->next_update_at->format('g:i A') }} ({{ $session->next_update_at->diffForHumans() }})</span>
                                        @elseif ($session->simulation_status === \App\Models\PhoneReport::STATUS_PAUSED)
                                            <span class="block text-xs text-amber-600">Paused</span>
                                        @elseif ($session->simulation_status === \App\Models\PhoneReport::STATUS_COMPLETED)
                                            <span class="block text-xs text-slate-400">Completed</span>
                                        @endif
                                    </td>
                                    <td class="table-td">
                                        <div class="flex flex-wrap items-center justify-end gap-2">
                                            <a href="{{ route('admin.reports.show', $session) }}" class="btn-white btn-sm">
                                                @include('partials.icon', ['name' => 'eye', 'class' => 'h-3.5 w-3.5'])
                                                Inspect
                                            </a>
                                            <form method="POST" action="{{ route('admin.sessions.destroy', $session) }}" data-confirm="Permanently delete tracking session {{ $session->report_code }} and its entire location history? This cannot be undone.">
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

                @if ($sessions->hasPages())
                    <div class="border-t border-mist-100 px-5 py-4">{{ $sessions->links() }}</div>
                @endif
            @endif
        </section>
    </div>
@endsection
