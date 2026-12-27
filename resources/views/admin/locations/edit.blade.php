@extends('layouts.admin')

@section('title', 'Edit Location')
@section('header', 'Edit Location')
@section('subheader', $location->city.', '.$location->state)

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <div>
            <a href="{{ route('admin.locations.index') }}" class="btn-white btn-sm">
                @include('partials.icon', ['name' => 'arrow-left', 'class' => 'h-4 w-4'])
                Back to locations
            </a>
        </div>

        <section class="card overflow-hidden">
            <div class="flex items-center gap-3 border-b border-mist-100 px-5 py-5 sm:px-6">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'pencil-square', 'class' => 'h-5 w-5'])</span>
                <div>
                    <h2 class="text-base font-extrabold tracking-tight text-navy-900">{{ $location->city }}, {{ $location->state }}</h2>
                    <p class="text-xs text-slate-500">Changes apply to future sample updates. Existing history entries keep the city and coordinates recorded at the time.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.locations.update', $location) }}" class="space-y-5 px-5 py-6 sm:px-6" novalidate>
                @csrf
                @method('PUT')

                @include('admin.locations._form')

                <div class="flex flex-wrap items-center justify-between gap-2.5 border-t border-mist-100 pt-5">
                    <span class="text-[11px] text-slate-400">Added {{ $location->created_at?->format('j M Y, g:i A') }}</span>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <a href="{{ route('admin.locations.index') }}" class="btn-white">Cancel</a>
                        <button type="submit" class="btn-primary">
                            @include('partials.icon', ['name' => 'check', 'class' => 'h-4 w-4'])
                            Save changes
                        </button>
                    </div>
                </div>
            </form>
        </section>

        <section class="card overflow-hidden">
            <div class="border-b border-mist-100 px-5 py-4 sm:px-6">
                <h3 class="text-sm font-extrabold text-navy-900">Danger zone</h3>
                <p class="mt-0.5 text-xs text-slate-500">Deleting a location cannot be undone. At least one active location must remain in each state.</p>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 sm:px-6">
                <p class="text-xs text-slate-500">Deleting <span class="font-bold text-navy-900">{{ $location->city }} ({{ $location->state }})</span> removes it from future sample updates.</p>
                <form method="POST" action="{{ route('admin.locations.destroy', $location) }}" data-confirm="Permanently delete the location {{ $location->city }} ({{ $location->state }})? Existing location history that references it is kept.">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-soft-danger btn-sm">
                        @include('partials.icon', ['name' => 'trash', 'class' => 'h-3.5 w-3.5'])
                        Delete location
                    </button>
                </form>
            </div>
        </section>
    </div>
@endsection
