<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CityFileRequest extends FormRequest
{
    public function rules(): array
    {
        return ['city' => ['required', 'string', 'exists:cities,name']];
    }
}
