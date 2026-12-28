@extends('layouts.flow')

@section('title', $report->tracking_id.' — Tracking')

@section('header', 'Tracking '.$report->tracking_id)
@section('subheader', $report->phone_brand.' '.$report->phone_model.' · reported '.$report->created_at?->format('j M Y'))

@section('content')
    @php
        $lat = $report->current_latitude;
        $lng = $report->current_longitude;
        $hasLocation = $lat !== null && $lng !== null;
        $coords = $hasLocation
            ? number_format($lat, 5).'&deg; '.($lat >= 0 ? 'N' : 'S').', '.number_format($lng, 5).'&deg; '.($lng >= 0 ? 'E' : 'W')
            : 'Not available';
        $currentNumber = (int) ($history->max('update_number') ?? 0);
        $latestHistoryId = (int) ($history->max('id') ?? 0);
        $isActive = $report->simulation_status === \App\Models\PhoneReport::STATUS_ACTIVE;
        $isCompleted = $report->simulation_status === \App\Models\PhoneReport::STATUS_COMPLETED;

        $mapPoints = $historyAscending->map(fn ($point) => [
            'id' => $point->id,
            'number' => $point->update_number,
            'city' => $point->city,
            'state' => $point->state,
            'lat' => $point->latitude,
            'lng' => $point->longitude,
            'initial' => (bool) $point->is_initial,
            'time' => $point->simulated_at?->format('j M Y, g:i A'),
            'simulated_at' => $point->simulated_at?->toIso8601String(),
        ])->values();
    @endphp

    {{-- Tracking ID banner --}}
    <div class="mb-6 flex flex-col gap-4 rounded-2xl border border-brand-100 bg-brand-50/70 p-4 sm:flex-row sm:items-center sm:justify-between sm:p-5">
        <div class="flex items-center gap-3">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-500 text-white">@include('partials.icon', ['name' => 'identification', 'class' => 'h-5 w-5'])</span>
            <div>
                <p class="text-[10px] font-extrabold uppercase tracking-[0.14em] text-brand-700">Your tracking ID</p>
                <p class="font-mono text-lg font-extrabold tracking-wide text-navy-900">{{ $report->tracking_id }}</p>
            </div>
        </div>
        <p class="max-w-sm text-xs leading-relaxed text-slate-600">Save this ID. Enter it on the Track page at any time to reopen this report, see the details and follow the latest location.</p>
    </div>

    {{-- Header actions --}}
    <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('track') }}" class="btn-white btn-sm">
                @include('partials.icon', ['name' => 'arrow-left', 'class' => 'h-4 w-4'])
                Track another ID
            </a>
            <x-status-badge :status="$report->simulation_status" />
        </div>

        @unless ($isCompleted)
            <form method="POST" action="{{ route('reports.complete', $report->tracking_id) }}" data-confirm="Mark this report as recovered? Tracking will be completed and stop updating.">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn-success btn-sm">
                    @include('partials.icon', ['name' => 'check-circle', 'class' => 'h-4 w-4'])
                    Mark as recovered
                </button>
            </form>
        @endunless
    </div>

    <div class="grid gap-6 xl:grid-cols-12">
        {{-- Map --}}
        <section class="card overflow-hidden xl:col-span-8">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-mist-100 px-5 py-4">
                <div>
                    <h2 class="flex items-center gap-2 text-base font-extrabold tracking-tight text-navy-900">
                        @include('partials.icon', ['name' => 'map', 'class' => 'h-5 w-5 text-brand-600'])
                        Interactive tracking map
                    </h2>
                    <p class="mt-0.5 text-xs text-slate-500">State of {{ $report->state }} &middot; Leaflet + OpenStreetMap</p>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" class="btn-white btn-sm" data-map-fit>
                        @include('partials.icon', ['name' => 'globe', 'class' => 'h-3.5 w-3.5'])
                        Fit all points
                    </button>
                    <button type="button" class="btn-white btn-sm" data-map-latest>
                        @include('partials.icon', ['name' => 'crosshair', 'class' => 'h-3.5 w-3.5'])
                        Center latest
                    </button>
                </div>
            </div>

            <div class="relative">
                <div
                    id="tracking-map"
                    class="tmp-map z-0 h-[420px] w-full sm:h-[500px] lg:h-[560px]"
                    data-tracking-map
                    data-lat="{{ $hasLocation ? $lat : '' }}"
                    data-lng="{{ $hasLocation ? $lng : '' }}"
                    data-city="{{ $report->current_city }}"
                    data-state="{{ $report->state }}"
                    data-status="{{ $report->simulation_status }}"
                    data-current-number="{{ $currentNumber }}"
                    data-current-history-id="{{ $latestHistoryId }}"
                    @if ($isActive)
                        data-tracking-url="{{ route('reports.tracking-data', $report->tracking_id) }}"
                    @endif
                    role="application"
                    aria-label="Map showing the location in {{ $report->state }}, Nigeria"
                ></div>

                <div class="pointer-events-none absolute left-3 top-3 z-[700] flex flex-col items-start gap-2">
                    @if ($hasLocation)
                        <span class="rounded-full bg-white/95 px-3 py-1 text-[11px] font-extrabold text-navy-900 shadow">{{ $report->current_city }}, {{ $report->state }}</span>
                    @endif
                </div>
            </div>

            <div class="flex flex-col gap-2 border-t border-mist-100 bg-mist-50/60 px-5 py-3.5 text-[11px] text-slate-500 sm:flex-row sm:items-center sm:justify-between">
                <span class="flex items-center gap-4">
                    <span class="inline-flex items-center gap-1.5"><span class="inline-block h-2.5 w-2.5 rounded-full bg-brand-500 ring-2 ring-white shadow"></span> Current point</span>
                    <span class="inline-flex items-center gap-1.5"><span class="inline-block h-2.5 w-2.5 rounded-full bg-navy-900 ring-2 ring-white shadow"></span> Earlier points</span>
                </span>
                <span>Map data &copy; OpenStreetMap contributors.</span>
            </div>
        </section>

        {{-- Current location panel --}}
        <aside class="space-y-6 xl:col-span-4">
            <section class="card overflow-hidden">
                <div class="hero-glow bg-grid-light relative px-5 py-5 text-white">
                    <span class="eyebrow-light">Current location</span>
                    @if ($hasLocation)
                        <p class="mt-4 text-2xl font-extrabold tracking-tight">{{ $report->current_city }}</p>
                        <p class="mt-0.5 text-sm font-semibold text-brand-200">{{ $report->state }}, Nigeria</p>
                    @else
                        <p class="mt-4 text-xl font-extrabold tracking-tight">No location yet</p>
                        <p class="mt-0.5 text-sm text-slate-300">This report does not have a location recorded yet.</p>
                    @endif
                </div>

                <div class="divide-y divide-mist-100 px-5">
                    <div class="py-4">
                        <p class="meta-label">GPS coordinates</p>
                        <p class="mt-1.5 font-mono text-sm font-bold text-navy-900">{!! $coords !!}</p>
                    </div>

                    <div class="py-4">
                        <p class="meta-label">Last update</p>
                        <p class="mt-1.5 text-sm font-bold text-navy-900">
                            {{ $report->last_simulated_at ? $report->last_simulated_at->format('j M Y, g:i A') : 'Not yet recorded' }}
                        </p>
                        @if ($report->last_simulated_at)
                            <p class="mt-0.5 text-[11px] text-slate-400">Update #{{ $currentNumber }} &middot; {{ $report->last_simulated_at->diffForHumans() }}</p>
                        @endif
                    </div>

                    <div class="py-4">
                        <p class="meta-label">Tracking status</p>
                        <div class="mt-2 flex flex-wrap items-center gap-2">
                            <x-status-badge :status="$report->simulation_status" />
                        </div>
                    </div>
                </div>

                @unless ($isCompleted)
                    <div class="border-t border-mist-100 bg-mist-50/60 px-5 py-4">
                        <form method="POST" action="{{ route('reports.complete', $report->tracking_id) }}" data-confirm="Mark this report as recovered? Tracking will be completed and stop updating.">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-success w-full">
                                @include('partials.icon', ['name' => 'check-circle', 'class' => 'h-4 w-4'])
                                Mark as recovered
                            </button>
                        </form>
                    </div>
                @endunless
            </section>
        </aside>

        {{-- History --}}
        <section class="card overflow-hidden xl:col-span-8">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-mist-100 px-5 py-4">
                <div>
                    <h2 class="flex items-center gap-2 text-base font-extrabold tracking-tight text-navy-900">
                        @include('partials.icon', ['name' => 'clock', 'class' => 'h-5 w-5 text-brand-600'])
                        Location history
                    </h2>
                    <p class="mt-0.5 text-xs text-slate-500">{{ $history->count() }} saved {{ \Illuminate\Support\Str::plural('update', $history->count()) }} &middot; newest first</p>
                </div>
            </div>

            @if ($history->isEmpty())
                <div class="px-6 py-12 text-center text-sm text-slate-500">No updates have been recorded for this report yet.</div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-mist-100">
                        <thead class="bg-mist-50/70">
                            <tr>
                                <th class="table-th">Update</th>
                                <th class="table-th">City</th>
                                <th class="table-th">Coordinates</th>
                                <th class="table-th">Recorded at</th>
                                <th class="table-th text-right">Map</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-mist-100">
                            @foreach ($history as $point)
                                <tr class="transition hover:bg-mist-50/60">
                                    <td class="table-td">
                                        <span class="font-mono text-xs font-bold text-navy-900">#{{ $point->update_number }}</span>
                                        @if ($point->is_initial)
                                            <span class="ml-1.5 rounded-full bg-brand-50 px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wide text-brand-700 ring-1 ring-brand-100">Initial</span>
                                        @endif
                                        @if ($point->update_number === $currentNumber)
                                            <span class="ml-1.5 rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wide text-emerald-700 ring-1 ring-emerald-100">Latest</span>
                                        @endif
                                    </td>
                                    <td class="table-td">
                                        <span class="block font-bold text-navy-900">{{ $point->city }}</span>
                                        <span class="block text-xs text-slate-400">{{ $point->state }}</span>
                                    </td>
                                    <td class="table-td font-mono text-xs">{{ number_format($point->latitude, 5) }}, {{ number_format($point->longitude, 5) }}</td>
                                    <td class="table-td whitespace-nowrap">
                                        <span class="block font-semibold text-navy-900">{{ $point->simulated_at?->format('j M Y') }}</span>
                                        <span class="block text-xs text-slate-400">{{ $point->simulated_at?->format('g:i A') }}</span>
                                    </td>
                                    <td class="table-td text-right">
                                        <button type="button" class="btn-white btn-sm" data-map-point="{{ $point->id }}" data-map-number="{{ $point->update_number }}">
                                            @include('partials.icon', ['name' => 'map-pin', 'class' => 'h-3.5 w-3.5'])
                                            View
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        {{-- Report details --}}
        <aside class="xl:col-span-4">
            <section class="card overflow-hidden">
                <div class="border-b border-mist-100 px-5 py-4">
                    <h2 class="flex items-center gap-2 text-base font-extrabold tracking-tight text-navy-900">
                        @include('partials.icon', ['name' => 'document-text', 'class' => 'h-5 w-5 text-brand-600'])
                        Report details
                    </h2>
                    <p class="mt-0.5 font-mono text-xs font-bold text-slate-400">{{ $report->tracking_id }}</p>
                </div>

                <dl class="divide-y divide-mist-100 px-5 text-sm">
                    <div class="flex items-start justify-between gap-4 py-3.5">
                        <dt class="text-xs font-bold uppercase tracking-wide text-slate-400">Tracking ID</dt>
                        <dd class="text-right font-mono text-xs font-bold text-navy-900">{{ $report->tracking_id }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-4 py-3.5">
                        <dt class="text-xs font-bold uppercase tracking-wide text-slate-400">Phone</dt>
                        <dd class="text-right font-bold text-navy-900">{{ $report->phone_brand }} {{ $report->phone_model }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-4 py-3.5">
                        <dt class="text-xs font-bold uppercase tracking-wide text-slate-400">Tracked by</dt>
                        <dd class="text-right text-xs font-bold text-navy-900">{{ $report->tracking_method_label }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-4 py-3.5">
                        <dt class="text-xs font-bold uppercase tracking-wide text-slate-400">Phone number</dt>
                        <dd class="text-right font-mono text-xs font-bold text-navy-900">{{ $report->phone_number ?: 'Not provided' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-4 py-3.5">
                        <dt class="text-xs font-bold uppercase tracking-wide text-slate-400">IMEI</dt>
                        <dd class="text-right font-mono text-xs font-bold text-navy-900">{{ $report->imei ?: 'Not provided' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-4 py-3.5">
                        <dt class="text-xs font-bold uppercase tracking-wide text-slate-400">Police / case reference</dt>
                        <dd class="text-right text-xs font-bold text-navy-900">{{ $report->demo_reference ?: 'Not provided' }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-4 py-3.5">
                        <dt class="text-xs font-bold uppercase tracking-wide text-slate-400">Stolen in</dt>
                        <dd class="text-right text-xs font-bold text-navy-900">{{ $report->city }}, {{ $report->state }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-4 py-3.5">
                        <dt class="text-xs font-bold uppercase tracking-wide text-slate-400">Date stolen</dt>
                        <dd class="text-right text-xs font-bold text-navy-900">{{ $report->stolen_at?->format('j M Y') }}</dd>
                    </div>
                    <div class="flex items-start justify-between gap-4 py-3.5">
                        <dt class="text-xs font-bold uppercase tracking-wide text-slate-400">Reported on</dt>
                        <dd class="text-right text-xs font-bold text-navy-900">{{ $report->created_at?->format('j M Y, g:i A') }}</dd>
                    </div>
                </dl>

                @if ($report->description)
                    <div class="border-t border-mist-100 px-5 py-4">
                        <p class="meta-label">Additional description</p>
                        <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-600">{{ $report->description }}</p>
                    </div>
                @endif
            </section>
        </aside>
    </div>

    <script type="application/json" id="tracking-map-data">@json(['points' => $mapPoints])</script>
@endsection
