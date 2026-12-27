@props(['name'])

@error($name)
    <p class="field-error" role="alert">
        <svg class="mt-0.5 h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <circle cx="12" cy="12" r="9" />
            <path d="M12 8v4m0 4h.01" stroke-linecap="round" />
        </svg>
        <span>{{ $message }}</span>
    </p>
@enderror
