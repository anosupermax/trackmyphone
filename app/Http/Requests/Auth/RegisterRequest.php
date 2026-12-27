<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'full_name' => trim(preg_replace('/\s+/', ' ', (string) $this->input('full_name')) ?? ''),
            'email' => strtolower(trim((string) $this->input('email'))),
            'phone' => preg_replace('/[\s\-()]+/', '', (string) $this->input('phone')) ?? '',
        ]);
    }

    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'min:3', 'max:120', 'regex:/^[\pL][\pL\s\'\-\.]*$/u'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^(?:\+?234|0)?[789][01]\d{8}$/'],
            'email' => ['required', 'string', 'email:rfc', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)->letters()->numbers()],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Enter a valid Nigerian phone number, e.g. 08031234567 or +2348031234567.',
            'full_name.regex' => 'Full name may only contain letters, spaces, apostrophes, hyphens and periods.',
        ];
    }
}
