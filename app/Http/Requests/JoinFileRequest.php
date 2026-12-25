<?php

namespace App\Http\Requests;

use App\DTOs\JoinFileData;
use App\Support\PhoneNumber;
use Illuminate\Foundation\Http\FormRequest;

class JoinFileRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'whatsapp' => PhoneNumber::normalize($this->input('whatsapp')),
            'email' => mb_strtolower(trim((string) $this->input('email'))),
        ]);
    }

    public function rules(): array
    {
        return [
            'city' => ['required', 'string', 'exists:cities,name'],
            'business_name' => ['required', 'string', 'max:80'],
            'whatsapp' => ['required', PhoneNumber::RULE],
            'email' => ['required', 'string', 'email:rfc', 'max:254'],
            'consent' => ['accepted'],
            'privacy_policy' => ['accepted'],
            'terms' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'consent.accepted' => 'Please consent to sharing your name and number to join.',
            'privacy_policy.accepted' => 'Please accept the Privacy Policy to join.',
            'terms.accepted' => 'Please accept the Terms of Use to join.',
        ];
    }

    public function toData(): JoinFileData
    {
        return new JoinFileData(
            $this->validated('city'),
            trim($this->validated('business_name')),
            $this->validated('whatsapp'),
            $this->validated('email'),
            (bool) $this->validated('privacy_policy'),
            (bool) $this->validated('terms'),
        );
    }
}
