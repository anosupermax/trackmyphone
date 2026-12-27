@props(['name', 'id' => null, 'autocomplete' => 'current-password', 'placeholder' => '••••••••'])

@php($fieldId = $id ?? $name)

<div class="relative">
    <input
        id="{{ $fieldId }}"
        name="{{ $name }}"
        type="password"
        autocomplete="{{ $autocomplete }}"
        placeholder="{{ $placeholder }}"
        {{ $attributes->merge(['class' => 'input pr-12'.($errors->has($name) ? ' input-error' : '')]) }}
    >
    <button type="button" class="absolute inset-y-0 right-0 flex w-12 items-center justify-center rounded-r-xl text-slate-400 transition hover:text-brand-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/40" data-password-toggle="{{ $fieldId }}" aria-label="Show password">
        <span data-password-icon="show">@include('partials.icon', ['name' => 'eye', 'class' => 'h-5 w-5'])</span>
        <span data-password-icon="hide" class="hidden">@include('partials.icon', ['name' => 'eye-slash', 'class' => 'h-5 w-5'])</span>
    </button>
</div>
