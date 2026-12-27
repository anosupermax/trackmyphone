@php
    $size = $size ?? 'h-10 w-10';
    $textClass = $textClass ?? 'text-white';
@endphp
<a href="{{ route('home') }}" class="group inline-flex items-center gap-3">
    <span class="relative inline-flex {{ $size }} shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-gradient-to-br from-brand-400 via-brand-500 to-brand-700 shadow-lg shadow-brand-500/30">
        <span class="absolute inset-0 bg-[radial-gradient(circle_at_30%_20%,rgba(255,255,255,0.4),transparent_55%)]"></span>
        @include('partials.icon', ['name' => 'map-pin', 'class' => 'relative h-1/2 w-1/2 text-white'])
    </span>
    <span class="text-base font-extrabold tracking-tight {{ $textClass }} sm:text-lg">TRACK MY <span class="text-brand-400">PHONE</span></span>
</a>
