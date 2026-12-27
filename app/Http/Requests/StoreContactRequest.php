<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim(preg_replace('/\s+/', ' ', (string) $this->input('name')) ?? ''),
            'email' => strtolower(trim((string) $this->input('email'))),
            'subject' => trim(preg_replace('/\s+/', ' ', (string) $this->input('subject')) ?? ''),
            'message' => trim((string) $this->input('message')),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:120', 'regex:/^[\pL][\pL\s\'\-\.]*$/u'],
            'email' => ['required', 'string', 'email:rfc', 'max:255'],
            'subject' => ['required', 'string', 'min:3', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.regex' => 'Full name may only contain letters, spaces, apostrophes, hyphens and periods.',
            'message.min' => 'Please provide a little more detail so we can help (at least 10 characters).',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'full name',
            'email' => 'email address',
        ];
    }

    protected function getRedirectUrl(): string
    {
        return route('contact').'#contact-form';
    }
}
