@props(['status'])

@php
    $variants = [
        'active' => ['label' => 'Active tracking', 'class' => 'badge-active', 'dot' => 'bg-emerald-500'],
        'paused' => ['label' => 'Tracking paused', 'class' => 'badge-paused', 'dot' => 'bg-amber-500'],
        'completed' => ['label' => 'Recovery completed', 'class' => 'badge-completed', 'dot' => 'bg-brand-500'],
    ];
    $variant = $variants[$status] ?? ['label' => ucfirst((string) $status), 'class' => 'badge bg-mist-100 text-slate-600 ring-mist-200', 'dot' => 'bg-slate-400'];
@endphp

<span {{ $attributes->merge(['class' => $variant['class']]) }}>
    <span class="h-1.5 w-1.5 rounded-full {{ $variant['dot'] }}"></span>
    {{ $variant['label'] }}
</span>
