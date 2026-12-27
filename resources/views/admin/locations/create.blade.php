@extends('layouts.admin')

@section('title', 'Add Location')
@section('header', 'Add Location')
@section('subheader', 'Create a predefined Nigerian city for sample phone locations')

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
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600">@include('partials.icon', ['name' => 'map-pin', 'class' => 'h-5 w-5'])</span>
                <div>
                    <h2 class="text-base font-extrabold tracking-tight text-navy-900">New location</h2>
                    <p class="text-xs text-slate-500">The city and coordinates are sample data only &mdash; they are not linked to any real device.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.locations.store') }}" class="space-y-5 px-5 py-6 sm:px-6" novalidate>
                @csrf

                @include('admin.locations._form')

                <div class="flex flex-wrap items-center justify-end gap-2.5 border-t border-mist-100 pt-5">
                    <a href="{{ route('admin.locations.index') }}" class="btn-white">Cancel</a>
                    <button type="submit" class="btn-primary">
                        @include('partials.icon', ['name' => 'plus', 'class' => 'h-4 w-4'])
                        Add location
                    </button>
                </div>
            </form>
        </section>

        <div class="demo-banner">
            @include('partials.icon', ['name' => 'information-circle', 'class' => 'mt-0.5 h-5 w-5 shrink-0 text-amber-600'])
            <p class="leading-relaxed">Tip: you can find a town's coordinates by right-clicking it on OpenStreetMap or Google Maps and copying the latitude and longitude. Make sure they fall inside Nigeria.</p>
        </div>
    </div>
@endsection
