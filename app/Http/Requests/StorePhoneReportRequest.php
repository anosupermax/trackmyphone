<?php

namespace App\Http\Requests;

use App\Models\PhoneReport;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePhoneReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $phoneNumber = preg_replace('/[\s\-()]+/', '', (string) $this->input('phone_number')) ?? '';
        $imei = preg_replace('/[\s\-]+/', '', (string) $this->input('imei')) ?? '';

        $this->merge([
            'tracking_method' => (string) $this->input('tracking_method') ?: PhoneReport::METHOD_PHONE_NUMBER,
            'customer_email' => strtolower(trim((string) $this->input('customer_email'))),
            'phone_number' => $phoneNumber !== '' ? $phoneNumber : null,
            'imei' => $imei !== '' ? $imei : null,
            'phone_brand' => trim((string) $this->input('phone_brand')) ?: null,
            'phone_model' => trim((string) $this->input('phone_model')) ?: null,
            'demo_reference' => trim((string) $this->input('demo_reference')) ?: null,
        ]);
    }

    public function rules(): array
    {
        return [
            'tracking_method' => ['required', 'string', Rule::in([PhoneReport::METHOD_PHONE_NUMBER, PhoneReport::METHOD_IMEI])],
            'customer_email' => ['required', 'string', 'email:rfc', 'max:255'],
            'phone_number' => ['nullable', 'required_if:tracking_method,'.PhoneReport::METHOD_PHONE_NUMBER, 'string', 'max:20', 'regex:/^(?:\+?234|0)?[789][01]\d{8}$/'],
            'phone_brand' => [
                'exclude_unless:tracking_method,'.PhoneReport::METHOD_IMEI,
                'required',
                'string',
                Rule::in(config('tracking.phone_brands')),
            ],
            'phone_model' => [
                'exclude_unless:tracking_method,'.PhoneReport::METHOD_IMEI,
                'required',
                'string',
                'min:2',
                'max:120',
            ],
            'imei' => ['nullable', 'required_if:tracking_method,'.PhoneReport::METHOD_IMEI, 'string', 'regex:/^\d{14,17}$/'],
            'demo_reference' => ['nullable', 'string', 'max:100', 'not_regex:/^\d{11}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'tracking_method.in' => 'Choose whether to track by phone number or IMEI.',
            'customer_email.required' => 'Enter the email address where we should send your tracking ID.',
            'customer_email.email' => 'Enter a valid email address, e.g. name@example.com.',
            'phone_number.required_if' => 'Enter the phone number to track this phone, or choose IMEI instead.',
            'phone_number.regex' => 'Enter a valid Nigerian phone number, e.g. 08031234567 or +2348031234567.',
            'imei.required_if' => 'Enter the IMEI number to track this phone, or choose Phone number instead.',
            'imei.regex' => 'IMEI should contain 14 to 17 digits, with no letters.',
            'demo_reference.not_regex' => 'Do not enter an 11-digit NIN. Use a police report or case reference instead.',
        ];
    }
}
