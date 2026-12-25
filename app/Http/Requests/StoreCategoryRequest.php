<?php

namespace App\Http\Requests;

use App\DTOs\CategoryData;
use App\Services\CategoryService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCategoryRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80', 'unique:categories,name'],
            'icon' => ['nullable', 'string', Rule::in(CategoryService::ICONS)],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ];
    }

    public function toData(): CategoryData
    {
        return new CategoryData(
            trim($this->validated('name')),
            $this->validated('icon'),
            $this->validated('sort_order') !== null ? (int) $this->validated('sort_order') : null,
        );
    }
}
