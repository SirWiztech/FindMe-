<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCityWhatsappRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'city' => ['required', 'string', 'exists:cities,name'],
            'whatsapp_group_url' => ['nullable', 'string', 'url', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'whatsapp_group_url.url' => 'Enter a full WhatsApp invite link, e.g. https://chat.whatsapp.com/...',
        ];
    }
}
