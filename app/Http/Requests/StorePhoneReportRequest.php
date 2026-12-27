<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePhoneReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'phone_number' => preg_replace('/[\s\-()]+/', '', (string) $this->input('phone_number')) ?? '',
            'imei' => preg_replace('/[\s\-]+/', '', (string) $this->input('imei')) ?: null,
            'phone_model' => trim((string) $this->input('phone_model')),
            'city' => trim(preg_replace('/\s+/', ' ', (string) $this->input('city')) ?? ''),
            'demo_reference' => trim((string) $this->input('demo_reference')) ?: null,
            'description' => trim((string) $this->input('description')) ?: null,
        ]);
    }

    public function rules(): array
    {
        return [
            'phone_number' => ['required', 'string', 'max:20', 'regex:/^(?:\+?234|0)?[789][01]\d{8}$/'],
            'phone_brand' => ['required', 'string', Rule::in(config('tracking.phone_brands'))],
            'phone_model' => ['required', 'string', 'min:2', 'max:120'],
            'imei' => ['nullable', 'string', 'regex:/^\d{14,17}$/'],
            'demo_reference' => ['nullable', 'string', 'max:100', 'not_regex:/^\d{11}$/'],
            'state' => [
                'required',
                'string',
                Rule::in(config('nigeria.states')),
                Rule::exists('demo_locations', 'state')->where(fn ($query) => $query->where('is_active', true)),
            ],
            'city' => ['required', 'string', 'min:2', 'max:100'],
            'stolen_at' => ['required', 'date', 'after_or_equal:2000-01-01', 'before_or_equal:today'],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone_number.regex' => 'Enter a valid Nigerian phone number, e.g. 08031234567 or +2348031234567.',
            'imei.regex' => 'IMEI should contain 14 to 17 digits, with no letters.',
            'demo_reference.not_regex' => 'Do not enter an 11-digit NIN. Use a police report or case reference instead.',
            'state.exists' => 'Tracking is not available in the selected state yet.',
            'stolen_at.before_or_equal' => 'The theft date cannot be in the future.',
        ];
    }
}
