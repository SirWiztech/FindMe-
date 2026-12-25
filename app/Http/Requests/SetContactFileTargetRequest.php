<?php

namespace App\Http\Requests;

use App\DTOs\SetContactFileTargetData;
use Illuminate\Foundation\Http\FormRequest;

class SetContactFileTargetRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'city' => ['required', 'string', 'exists:cities,name'],
            'target' => ['required', 'integer', 'min:1', 'max:100000'],
        ];
    }

    public function toData(): SetContactFileTargetData
    {
        return new SetContactFileTargetData($this->validated('city'), (int) $this->validated('target'));
    }
}
