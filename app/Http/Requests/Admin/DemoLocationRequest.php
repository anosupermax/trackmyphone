<?php

namespace App\Http\Requests\Admin;

use App\Models\DemoLocation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class DemoLocationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::guard('admin')->check();
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'state' => trim((string) $this->input('state')),
            'city' => trim(preg_replace('/\s+/', ' ', (string) $this->input('city')) ?? ''),
        ]);
    }

    public function rules(): array
    {
        $location = $this->route('location');
        $locationId = $location instanceof DemoLocation ? $location->id : null;

        return [
            'state' => ['required', 'string', Rule::in(config('nigeria.states'))],
            'city' => [
                'required',
                'string',
                'min:2',
                'max:100',
                Rule::unique('demo_locations', 'city')
                    ->where(fn ($query) => $query->where('state', $this->input('state')))
                    ->ignore($locationId),
            ],
            'latitude' => ['required', 'numeric', 'between:'.config('tracking.nigeria_bounds.lat_min').','.config('tracking.nigeria_bounds.lat_max')],
            'longitude' => ['required', 'numeric', 'between:'.config('tracking.nigeria_bounds.lng_min').','.config('tracking.nigeria_bounds.lng_max')],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'city.unique' => 'This city already exists as a location in the selected state.',
            'latitude.between' => 'Latitude must fall within Nigeria\'s latitude range (4.0 to 14.0).',
            'longitude.between' => 'Longitude must fall within Nigeria\'s longitude range (2.5 to 15.0).',
        ];
    }
}
