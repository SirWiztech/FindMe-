<?php

namespace App\Http\Requests;

use App\DTOs\AddCityData;
use Illuminate\Foundation\Http\FormRequest;

class StoreCityRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $name = $this->input('name');
        $name = is_scalar($name) ? trim((string) $name) : '';

        $this->merge([
            'name' => preg_replace('/\s+/u', ' ', $name),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80', 'unique:cities,name'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.unique' => 'That city already exists.',
        ];
    }

    public function toData(): AddCityData
    {
        return new AddCityData($this->validated('name'));
    }
}
