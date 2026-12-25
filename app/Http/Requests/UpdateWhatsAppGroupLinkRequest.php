<?php

namespace App\Http\Requests;

use App\DTOs\UpdateWhatsAppGroupLinkData;
use Illuminate\Foundation\Http\FormRequest;

class UpdateWhatsAppGroupLinkRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'whatsapp_group_url' => ['nullable', 'string', 'url', 'max:255'],
        ];
    }

    public function toData(): UpdateWhatsAppGroupLinkData
    {
        return new UpdateWhatsAppGroupLinkData($this->validated('whatsapp_group_url'));
    }
}
