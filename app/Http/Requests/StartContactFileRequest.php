<?php

namespace App\Http\Requests;

use App\DTOs\StartContactFileData;
use Illuminate\Foundation\Http\FormRequest;

class StartContactFileRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'city' => ['required', 'string', 'exists:cities,name'],
            'target' => ['nullable', 'integer', 'min:1', 'max:100000'],
        ];
    }

    public function toData(): StartContactFileData
    {
        return new StartContactFileData(
            $this->validated('city'),
            $this->validated('target') !== null ? (int) $this->validated('target') : null,
        );
    }
}
