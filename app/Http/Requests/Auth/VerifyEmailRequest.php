<?php

namespace App\Http\Requests\Auth;

use App\DTOs\VerifyEmailData;
use Illuminate\Foundation\Http\FormRequest;

class VerifyEmailRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'digits:6'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Enter the 6-digit code from your email.',
            'code.digits' => 'The verification code must be exactly 6 digits.',
        ];
    }

    public function toData(): VerifyEmailData
    {
        return new VerifyEmailData($this->validated('code'));
    }
}
