@extends('layouts.admin')

@section('title', 'Locations')
@section('header', 'Locations')
@section('subheader', 'Manage the predefined Nigerian cities used for sample phone locations')

@section('content')
    @php
        $statesWithActive = $coverage->where('active', '>', 0)->count();
        $totalActive = $coverage->sum('active');
        $totalAll = $coverage->sum('total');
    @endphp

    <div class="space-y-6">
        {{-- Summary --}}
        <section class="grid gap-4 sm:grid-cols-3">
            <div class="card flex items-center gap-4 p-5">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'map-pin', 'class' => 'h-5 w-5'])</span>
                <div>
                    <p class="text-2xl font-extrabold tracking-tight text-navy-900">{{ $totalActive }} <span class="text-sm font-bold text-slate-400">/ {{ $totalAll }}</span></p>
                    <p class="text-xs font-semibold text-slate-500">Active locations</p>
                </div>
            </div>
            <div class="card flex items-center gap-4 p-5">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'globe', 'class' => 'h-5 w-5'])</span>
                <div>
                    <p class="text-2xl font-extrabold tracking-tight text-navy-900">{{ $statesWithActive }} <span class="text-sm font-bold text-slate-400">/ {{ $coverage->count() }}</span></p>
                    <p class="text-xs font-semibold text-slate-500">States with active coverage</p>
                </div>
            </div>
            <div class="card flex items-center justify-between gap-4 p-5">
                <div>
                    <p class="text-sm font-extrabold tracking-tight text-navy-900">Need a new city?</p>
                    <p class="mt-0.5 text-xs text-slate-500">Add a predefined city and its coordinates.</p>
                </div>
                <a href="{{ route('admin.locations.create') }}" class="btn-primary btn-sm shrink-0">
                    @include('partials.icon', ['name' => 'plus', 'class' => 'h-4 w-4'])
                    Add
                </a>
            </div>
        </section>

        {{-- Coverage by state --}}
        <details class="card group overflow-hidden">
            <summary class="flex cursor-pointer list-none items-center justify-between gap-3 px-5 py-4 transition hover:bg-mist-50/60 sm:px-6">
                <div>
                    <h2 class="text-base font-extrabold tracking-tight text-navy-900">Coverage by state</h2>
                    <p class="text-xs text-slate-500">{{ $statesWithActive }} of {{ $coverage->count() }} states have at least one active location</p>
                </div>
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-mist-50 text-slate-500 transition group-open:rotate-180">@include('partials.icon', ['name' => 'chevron-down', 'class' => 'h-4 w-4']) </span>
            </summary>
            <div class="grid grid-cols-2 gap-2 border-t border-mist-100 p-4 sm:grid-cols-3 sm:p-5 lg:grid-cols-4 2xl:grid-cols-5">
                @foreach ($coverage as $row)
                    <div class="flex items-center justify-between gap-2 rounded-xl border px-3 py-2.5 text-xs {{ $row['active'] > 0 ? 'border-mist-100 bg-white' : 'border-amber-200 bg-amber-50' }}">
                        <span class="truncate font-bold {{ $row['active'] > 0 ? 'text-navy-900' : 'text-amber-800' }}">{{ $row['state'] }}</span>
                        <span class="shrink-0 rounded-full px-2 py-0.5 text-[10px] font-extrabold {{ $row['active'] > 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-100 text-amber-800' }}">{{ $row['active'] }}/{{ $row['total'] }}</span>
                    </div>
                @endforeach
            </div>
        </details>

        {{-- Filters --}}
        <form method="GET" action="{{ route('admin.locations.index') }}" class="filter-bar">
            <div class="min-w-0 flex-1">
                <label for="q" class="label">Search city</label>
                <div class="relative">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex w-11 items-center justify-center text-slate-400">@include('partials.icon', ['name' => 'search', 'class' => 'h-4 w-4'])</span>
                    <input id="q" name="q" type="search" value="{{ $filters['q'] }}" placeholder="City name" class="input pl-11">
                </div>
            </div>
            <div class="sm:w-52">
                <label for="state" class="label">State</label>
                <select id="state" name="state" class="input">
                    <option value="" @selected($filters['state'] === '')>All states</option>
                    @foreach ($states as $state)
                        <option value="{{ $state }}" @selected($filters['state'] === $state)>{{ $state }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:w-40">
                <label for="status" class="label">Status</label>
                <select id="status" name="status" class="input">
                    <option value="" @selected($filters['status'] === '')>All statuses</option>
                    <option value="active" @selected($filters['status'] === 'active')>Active</option>
                    <option value="inactive" @selected($filters['status'] === 'inactive')>Inactive</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="btn-navy">
                    @include('partials.icon', ['name' => 'search', 'class' => 'h-4 w-4'])
                    Filter
                </button>
                @if ($filters['q'] !== '' || $filters['state'] !== '' || $filters['status'] !== '')
                    <a href="{{ route('admin.locations.index') }}" class="btn-white">Reset</a>
                @endif
            </div>
        </form>

        {{-- Table --}}
        <section class="card overflow-hidden">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-mist-100 px-5 py-4 sm:px-6">
                <div>
                    <h2 class="text-base font-extrabold tracking-tight text-navy-900">Predefined cities</h2>
                    <p class="text-xs text-slate-500">{{ $locations->total() }} {{ \Illuminate\Support\Str::plural('location', $locations->total()) }} found &middot; ordered by state then city</p>
                </div>
                <span class="demo-badge">Sample data only</span>
            </div>

            @if ($locations->isEmpty())
                <div class="flex flex-col items-center justify-center px-6 py-14 text-center">
                    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'map-pin', 'class' => 'h-7 w-7'])</span>
                    <h3 class="mt-4 text-base font-extrabold text-navy-900">No locations found</h3>
                    <p class="mt-1.5 max-w-sm text-sm text-slate-500">Try adjusting your search or filters, or add a new city.</p>
                    <div class="mt-5 flex flex-wrap justify-center gap-2">
                        @if ($filters['q'] !== '' || $filters['state'] !== '' || $filters['status'] !== '')
                            <a href="{{ route('admin.locations.index') }}" class="btn-white">Clear filters</a>
                        @endif
                        <a href="{{ route('admin.locations.create') }}" class="btn-primary">@include('partials.icon', ['name' => 'plus', 'class' => 'h-4 w-4']) Add location</a>
                    </div>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-mist-100">
                        <thead class="bg-mist-50/70">
                            <tr>
                                <th class="table-th">City</th>
                                <th class="table-th">State</th>
                                <th class="table-th">Coordinates</th>
                                <th class="table-th">Status</th>
                                <th class="table-th">Added</th>
                                <th class="table-th text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-mist-100">
                            @foreach ($locations as $location)
                                <tr class="transition hover:bg-mist-50/60">
                                    <td class="table-td font-bold text-navy-900">{{ $location->city }}</td>
                                    <td class="table-td">{{ $location->state }}</td>
                                    <td class="table-td whitespace-nowrap font-mono text-xs">{{ number_format((float) $location->latitude, 5) }}, {{ number_format((float) $location->longitude, 5) }}</td>
                                    <td class="table-td">
                                        @if ($location->is_active)
                                            <span class="badge-active"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>Active</span>
                                        @else
                                            <span class="badge bg-slate-100 text-slate-600 ring-slate-200"><span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>Inactive</span>
                                        @endif
                                    </td>
                                    <td class="table-td whitespace-nowrap text-xs text-slate-500">{{ $location->created_at?->format('j M Y') }}</td>
                                    <td class="table-td">
                                        <div class="flex flex-wrap items-center justify-end gap-2">
                                            <a href="{{ route('admin.locations.edit', $location) }}" class="btn-white btn-sm">
                                                @include('partials.icon', ['name' => 'pencil-square', 'class' => 'h-3.5 w-3.5'])
                                                Edit
                                            </a>
                                            <form method="POST" action="{{ route('admin.locations.toggle', $location) }}" data-confirm="{{ $location->is_active ? 'Deactivate '.$location->city.'? It will no longer be selected for new sample locations.' : 'Activate '.$location->city.' for tracking?' }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn-sm {{ $location->is_active ? 'btn-soft-danger' : 'btn-success' }}">
                                                    @include('partials.icon', ['name' => $location->is_active ? 'pause' : 'play', 'class' => 'h-3.5 w-3.5'])
                                                    {{ $location->is_active ? 'Deactivate' : 'Activate' }}
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.locations.destroy', $location) }}" data-confirm="Permanently delete the location {{ $location->city }} ({{ $location->state }})? Existing location history that references it is kept.">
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

                @if ($locations->hasPages())
                    <div class="border-t border-mist-100 px-5 py-4">{{ $locations->links() }}</div>
                @endif
            @endif
        </section>

        <div class="demo-banner">
            @include('partials.icon', ['name' => 'information-circle', 'class' => 'mt-0.5 h-5 w-5 shrink-0 text-amber-600'])
            <p class="leading-relaxed">Each state must keep at least one active location so sample updates always have a valid city to choose from. Deactivating or deleting the last active city in a state is blocked.</p>
        </div>
    </div>
@endsection
