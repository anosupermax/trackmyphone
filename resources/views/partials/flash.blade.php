@if (session('status'))
    <div class="alert-success mb-6" role="status" data-flash>
        @include('partials.icon', ['name' => 'check-circle', 'class' => 'mt-0.5 h-5 w-5 shrink-0 text-emerald-600'])
        <p class="flex-1">{{ session('status') }}</p>
        <button type="button" class="-mr-1 -mt-1 inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-lg text-emerald-700/70 transition hover:bg-emerald-100 hover:text-emerald-900" data-flash-dismiss aria-label="Dismiss notification">
            @include('partials.icon', ['name' => 'x-mark', 'class' => 'h-4 w-4'])
        </button>
    </div>
@endif

@if (session('error'))
    <div class="alert-error mb-6" role="alert" data-flash>
        @include('partials.icon', ['name' => 'exclamation-triangle', 'class' => 'mt-0.5 h-5 w-5 shrink-0 text-rose-600'])
        <p class="flex-1">{{ session('error') }}</p>
        <button type="button" class="-mr-1 -mt-1 inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-lg text-rose-700/70 transition hover:bg-rose-100 hover:text-rose-900" data-flash-dismiss aria-label="Dismiss notification">
            @include('partials.icon', ['name' => 'x-mark', 'class' => 'h-4 w-4'])
        </button>
    </div>
@endif

@if ($errors->any())
    <div class="alert-error mb-6" role="alert" data-flash>
        @include('partials.icon', ['name' => 'exclamation-circle', 'class' => 'mt-0.5 h-5 w-5 shrink-0 text-rose-600'])
        <div class="flex-1">
            <p class="font-bold">Please fix the following before continuing:</p>
            <ul class="mt-1 list-disc space-y-0.5 pl-5 text-xs">
                @foreach (array_slice($errors->all(), 0, 6) as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        </div>
        <button type="button" class="-mr-1 -mt-1 inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-lg text-rose-700/70 transition hover:bg-rose-100 hover:text-rose-900" data-flash-dismiss aria-label="Dismiss notification">
            @include('partials.icon', ['name' => 'x-mark', 'class' => 'h-4 w-4'])
        </button>
    </div>
@endif
