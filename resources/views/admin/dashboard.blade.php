@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('header', 'Admin Dashboard')
@section('subheader', 'Website statistics and recent activity across Track My Phone')

@section('content')
    <div class="space-y-6">
        {{-- Primary stats --}}
        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Website statistics">
            <div class="card p-5">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="meta-label">Registered users</p>
                        <p class="mt-2 text-3xl font-extrabold tracking-tight text-navy-900">{{ $stats['total_users'] }}</p>
                    </div>
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'users', 'class' => 'h-5 w-5'])</span>
                </div>
                <p class="mt-3 text-xs text-slate-500"><span class="font-bold text-emerald-600">{{ $stats['active_users'] }}</span> active &middot; {{ $stats['total_users'] - $stats['active_users'] }} deactivated</p>
            </div>

            <div class="card p-5">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="meta-label">Phone reports</p>
                        <p class="mt-2 text-3xl font-extrabold tracking-tight text-navy-900">{{ $stats['total_reports'] }}</p>
                    </div>
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-navy-900 text-white">@include('partials.icon', ['name' => 'document-text', 'class' => 'h-5 w-5'])</span>
                </div>
                <p class="mt-3 text-xs text-slate-500"><span class="font-bold text-brand-600">{{ $stats['reports_last_7_days'] }}</span> submitted in the last 7 days</p>
            </div>

            <div class="card p-5">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="meta-label">Active tracking</p>
                        <p class="mt-2 text-3xl font-extrabold tracking-tight text-navy-900">{{ $stats['active_simulations'] }}</p>
                    </div>
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">@include('partials.icon', ['name' => 'signal', 'class' => 'h-5 w-5'])</span>
                </div>
                <p class="mt-3 text-xs text-slate-500"><span class="font-bold text-amber-600">{{ $stats['paused_simulations'] }}</span> paused &middot; <span class="font-bold text-slate-700">{{ $stats['completed_reports'] }}</span> completed</p>
            </div>

            <div class="card p-5">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="meta-label">Tracking history</p>
                        <p class="mt-2 text-3xl font-extrabold tracking-tight text-navy-900">{{ $stats['total_updates'] }}</p>
                    </div>
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-amber-50 text-amber-600">@include('partials.icon', ['name' => 'clock', 'class' => 'h-5 w-5'])</span>
                </div>
                <p class="mt-3 text-xs text-slate-500">Saved location updates</p>
            </div>
        </section>

        {{-- Secondary stats --}}
        <section class="card grid grid-cols-2 gap-4 p-5 sm:grid-cols-3 xl:grid-cols-5" aria-label="Coverage statistics">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'map-pin', 'class' => 'h-5 w-5'])</span>
                <div>
                    <p class="text-xl font-extrabold tracking-tight text-navy-900">{{ $stats['active_locations'] }} <span class="text-sm font-bold text-slate-400">/ {{ $stats['total_locations'] }}</span></p>
                    <p class="text-[11px] font-semibold text-slate-500">Active locations</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'globe', 'class' => 'h-5 w-5'])</span>
                <div>
                    <p class="text-xl font-extrabold tracking-tight text-navy-900">{{ $stats['states_covered'] }} <span class="text-sm font-bold text-slate-400">/ {{ count(config('nigeria.states')) }}</span></p>
                    <p class="text-[11px] font-semibold text-slate-500">States covered</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'pause', 'class' => 'h-5 w-5'])</span>
                <div>
                    <p class="text-xl font-extrabold tracking-tight text-navy-900">{{ $stats['paused_simulations'] }}</p>
                    <p class="text-[11px] font-semibold text-slate-500">Paused tracking</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'shield-check', 'class' => 'h-5 w-5'])</span>
                <div>
                    <p class="text-xl font-extrabold tracking-tight text-navy-900">{{ $stats['total_admins'] }}</p>
                    <p class="text-[11px] font-semibold text-slate-500">Administrator accounts</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'eye', 'class' => 'h-5 w-5'])</span>
                <div>
                    <p class="text-xl font-extrabold tracking-tight text-navy-900">{{ number_format($stats['visitors_today']) }}</p>
                    <p class="text-[11px] font-semibold text-slate-500">Visitors today</p>
                    <p class="text-[10px] font-semibold text-slate-400">{{ number_format($stats['total_visits']) }} total visits</p>
                </div>
            </div>
        </section>

        {{-- Quick actions --}}
        <section class="flex flex-wrap gap-2.5">
            <a href="{{ route('admin.reports.index') }}" class="btn-navy btn-sm">@include('partials.icon', ['name' => 'document-text', 'class' => 'h-4 w-4']) All phone reports</a>
            <a href="{{ route('admin.users.index') }}" class="btn-white btn-sm">@include('partials.icon', ['name' => 'users', 'class' => 'h-4 w-4']) Manage users</a>
            <a href="{{ route('admin.sessions.index') }}" class="btn-white btn-sm">@include('partials.icon', ['name' => 'signal', 'class' => 'h-4 w-4']) Tracking sessions</a>
            <a href="{{ route('admin.history.index') }}" class="btn-white btn-sm">@include('partials.icon', ['name' => 'clock', 'class' => 'h-4 w-4']) Location history</a>
            <a href="{{ route('admin.locations.index') }}" class="btn-white btn-sm">@include('partials.icon', ['name' => 'map-pin', 'class' => 'h-4 w-4']) Locations</a>
        </section>

        <div class="grid gap-6 xl:grid-cols-12">
            {{-- Recent reports --}}
            <section class="card overflow-hidden xl:col-span-8">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-mist-100 px-5 py-4 sm:px-6">
                    <div>
                        <h2 class="text-base font-extrabold tracking-tight text-navy-900">Recent phone reports</h2>
                        <p class="text-xs text-slate-500">Latest reports submitted by users</p>
                    </div>
                    <a href="{{ route('admin.reports.index') }}" class="btn-white btn-sm">View all @include('partials.icon', ['name' => 'arrow-right', 'class' => 'h-3.5 w-3.5'])</a>
                </div>

                @if ($recentReports->isEmpty())
                    <div class="px-6 py-12 text-center text-sm text-slate-500">No phone reports have been submitted yet.</div>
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
                                    <th class="table-th text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-mist-100">
                                @foreach ($recentReports as $report)
                                    <tr class="transition hover:bg-mist-50/60">
                                        <td class="table-td">
                                            <span class="font-mono text-xs font-bold text-navy-900">{{ $report->report_code }}</span>
                                            <span class="mt-0.5 block text-xs text-slate-400">{{ $report->created_at?->diffForHumans() }}</span>
                                        </td>
                                        <td class="table-td">
                                            <span class="block font-bold text-navy-900">{{ $report->user?->full_name ?? 'Guest customer' }}</span>
                                            <span class="block text-xs text-slate-400">{{ $report->user?->email ?? 'No account' }}</span>
                                        </td>
                                        <td class="table-td">
                                            <span class="block font-semibold text-navy-900">{{ $report->phone_brand }} {{ $report->phone_model }}</span>
                                            <span class="block text-xs text-slate-400">{{ $report->location_history_count }} updates</span>
                                        </td>
                                        <td class="table-td">{{ $report->state }}</td>
                                        <td class="table-td"><x-status-badge :status="$report->simulation_status" /></td>
                                        <td class="table-td">
                                            <div class="flex flex-wrap items-center justify-end gap-2">
                                                <a href="{{ route('admin.reports.show', $report) }}" class="btn-white btn-sm">Inspect</a>
                                                <form method="POST" action="{{ route('admin.reports.destroy', $report) }}" data-confirm="Permanently delete report {{ $report->report_code }} and its entire location history? This cannot be undone.">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn-soft-danger btn-sm">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>

            <div class="space-y-6 xl:col-span-4">
                {{-- Recent users --}}
                <section class="card overflow-hidden">
                    <div class="flex items-center justify-between gap-3 border-b border-mist-100 px-5 py-4">
                        <h2 class="text-base font-extrabold tracking-tight text-navy-900">Newest users</h2>
                        <a href="{{ route('admin.users.index') }}" class="text-xs font-bold text-brand-600 hover:text-brand-700">Manage</a>
                    </div>
                    @if ($recentUsers->isEmpty())
                        <div class="px-5 py-8 text-center text-sm text-slate-500">No users yet.</div>
                    @else
                        <ul class="divide-y divide-mist-100">
                            @foreach ($recentUsers as $user)
                                <li class="flex items-center gap-3 px-5 py-3.5">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-navy-900 text-xs font-extrabold text-white">{{ $user->initials }}</span>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-bold text-navy-900">{{ $user->full_name }}</p>
                                        <p class="truncate text-xs text-slate-400">{{ $user->email }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-xs font-extrabold text-navy-900">{{ $user->phone_reports_count }}</p>
                                        <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">{{ \Illuminate\Support\Str::plural('report', $user->phone_reports_count) }}</p>
                                    </div>
                                    <span class="h-2 w-2 shrink-0 rounded-full {{ $user->is_active ? 'bg-emerald-500' : 'bg-rose-500' }}" title="{{ $user->is_active ? 'Active' : 'Deactivated' }}"></span>
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" data-confirm="Permanently delete {{ $user->full_name }} and all {{ $user->phone_reports_count }} of their reports? This cannot be undone.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-soft-danger btn-sm" aria-label="Delete {{ $user->full_name }}" title="Delete user">
                                            @include('partials.icon', ['name' => 'trash', 'class' => 'h-3.5 w-3.5'])
                                        </button>
                                    </form>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>

                {{-- Latest sample updates --}}
                <section class="card overflow-hidden">
                    <div class="flex items-center justify-between gap-3 border-b border-mist-100 px-5 py-4">
                        <h2 class="text-base font-extrabold tracking-tight text-navy-900">Latest sample updates</h2>
                        <a href="{{ route('admin.history.index') }}" class="text-xs font-bold text-brand-600 hover:text-brand-700">History</a>
                    </div>
                    @if ($recentUpdates->isEmpty())
                        <div class="px-5 py-8 text-center text-sm text-slate-500">No sample updates recorded yet.</div>
                    @else
                        <ul class="divide-y divide-mist-100">
                            @foreach ($recentUpdates as $update)
                                <li class="flex items-start gap-3 px-5 py-3.5">
                                    <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'map-pin', 'class' => 'h-4 w-4']) </span>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-bold text-navy-900">{{ $update->city }}, {{ $update->state }}</p>
                                        <p class="truncate text-xs text-slate-400">
                                            @if ($update->phoneReport)
                                                <a href="{{ route('admin.reports.show', $update->phoneReport) }}" class="font-bold text-brand-600 hover:text-brand-700">{{ $update->phoneReport->report_code }}</a> &middot;
                                                {{ $update->phoneReport->phone_brand }} {{ $update->phoneReport->phone_model }}
                                            @else
                                                Deleted report
                                            @endif
                                        </p>
                                    </div>
                                    <span class="whitespace-nowrap text-[11px] font-semibold text-slate-400">{{ $update->simulated_at?->diffForHumans(short: true) }}</span>
                                    <form method="POST" action="{{ route('admin.history.destroy', $update) }}" data-confirm="Permanently delete location update #{{ $update->update_number }} ({{ $update->city }}, {{ $update->state }})? This cannot be undone.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-soft-danger btn-sm" aria-label="Delete location update {{ $update->update_number }}" title="Delete update">
                                            @include('partials.icon', ['name' => 'trash', 'class' => 'h-3.5 w-3.5'])
                                        </button>
                                    </form>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            </div>
        </div>
    </div>
@endsection
