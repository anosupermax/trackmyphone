@php
    $isActive = (bool) old('is_active', $location->is_active);
@endphp

<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <label for="state" class="label">State</label>
        <select id="state" name="state" required class="input @error('state') input-error @enderror">
            <option value="" disabled @selected(old('state', $location->state) === null || old('state', $location->state) === '')>Select a state</option>
            @foreach ($states as $state)
                <option value="{{ $state }}" @selected(old('state', $location->state) === $state)>{{ $state }}</option>
            @endforeach
        </select>
        <p class="field-hint">The city will only be selected for reports whose stolen state matches.</p>
        <x-field-error name="state" />
    </div>

    <div>
        <label for="city" class="label">City / Town</label>
        <input id="city" name="city" type="text" value="{{ old('city', $location->city) }}" required maxlength="100" placeholder="e.g. Uyo" class="input @error('city') input-error @enderror">
        <p class="field-hint">Must be unique within the selected state.</p>
        <x-field-error name="city" />
    </div>
</div>

<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <label for="latitude" class="label">Latitude</label>
        <input id="latitude" name="latitude" type="number" step="0.00001" min="{{ config('tracking.nigeria_bounds.lat_min') }}" max="{{ config('tracking.nigeria_bounds.lat_max') }}" value="{{ old('latitude', $location->latitude) }}" required inputmode="decimal" placeholder="e.g. 5.0378" class="input @error('latitude') input-error @enderror">
        <p class="field-hint">Between {{ config('tracking.nigeria_bounds.lat_min') }} and {{ config('tracking.nigeria_bounds.lat_max') }} (Nigeria's latitude range).</p>
        <x-field-error name="latitude" />
    </div>

    <div>
        <label for="longitude" class="label">Longitude</label>
        <input id="longitude" name="longitude" type="number" step="0.00001" min="{{ config('tracking.nigeria_bounds.lng_min') }}" max="{{ config('tracking.nigeria_bounds.lng_max') }}" value="{{ old('longitude', $location->longitude) }}" required inputmode="decimal" placeholder="e.g. 7.9266" class="input @error('longitude') input-error @enderror">
        <p class="field-hint">Between {{ config('tracking.nigeria_bounds.lng_min') }} and {{ config('tracking.nigeria_bounds.lng_max') }} (Nigeria's longitude range).</p>
        <x-field-error name="longitude" />
    </div>
</div>

<div class="rounded-2xl border border-mist-100 bg-mist-50/60 px-4 py-4">
    <input type="hidden" name="is_active" value="0">
    <label class="flex cursor-pointer items-start gap-3">
        <input type="checkbox" name="is_active" value="1" class="mt-0.5 h-4 w-4 rounded border-mist-300 text-brand-500 focus:ring-brand-500/30" @checked($isActive)>
        <span>
            <span class="block text-sm font-bold text-navy-900">Active location</span>
            <span class="mt-0.5 block text-xs leading-relaxed text-slate-500">Active cities are included when the scheduler selects a new location for reports in this state.</span>
        </span>
    </label>
</div>
