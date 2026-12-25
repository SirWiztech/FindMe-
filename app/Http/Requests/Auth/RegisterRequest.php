<?php

namespace App\Http\Requests\Auth;

use App\DTOs\RegisterUserData;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'terms' => ['accepted'],
            'privacy_policy' => ['accepted'],
            'turnstile' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'terms.accepted' => 'Please agree to the Terms of Use to create an account.',
            'privacy_policy.accepted' => 'Please accept the Privacy Policy to create an account.',
            'turnstile.required' => 'Please complete the human verification check.',
        ];
    }

    public function toData(): RegisterUserData
    {
        return new RegisterUserData(
            $this->validated('name'),
            $this->validated('email'),
            $this->validated('password'),
            $this->validated('turnstile'),
            $this->ip(),
        );
    }
}
