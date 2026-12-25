<?php

namespace App\Http\Requests;

use App\DTOs\BusinessData;
use App\Support\PhoneNumber;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class StoreBusinessRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        // the form has one "City and address" field, e.g. "Onitsha, Main Market"
        $address = (string) $this->input('address');
        $this->merge([
            'whatsapp' => PhoneNumber::normalize($this->input('whatsapp')),
            'city' => trim(Str::before($address, ',')),
            'street' => trim(Str::after($address, ',')),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80'],
            'category' => ['required', 'string', 'exists:categories,name'],
            'services' => ['required', 'string', 'max:500'],
            'address' => ['required', 'string', 'max:200'],
            'city' => ['required', 'string', 'max:80'],
            'street' => ['required', 'string'],
            'whatsapp' => ['required', PhoneNumber::RULE],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:2048'],
            'products' => ['nullable', 'array', 'max:6'],
            'products.*.image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:2048'],
            'products.*.path' => ['nullable', 'string', 'max:255'],
            'products.*.amount' => ['nullable', 'string', 'max:61'],
            'timezone' => ['nullable', 'string', 'max:64'],
        ];
    }

    public function messages(): array
    {
        return [
            'category.exists' => 'Please choose a category.',
        ];
    }

    // show city errors under the address field
    protected function failedValidation(Validator $validator)
    {
        if ($validator->errors()->has('city') && ! $validator->errors()->has('address')) {
            $validator->errors()->add('address', $validator->errors()->first('city'));
        }
        parent::failedValidation($validator);
    }

    public function toData(): BusinessData
    {
        return new BusinessData(
            $this->validated('name'), $this->validated('category'), $this->validated('services'),
            $this->validated('city'), $this->validated('street'), $this->validated('whatsapp'), $this->file('photo'),
            $this->ip(), $this->userAgent(), $this->validated('timezone'),
            $this->products(),
        );
    }

    /**
     * @return array<int, array{image: ?UploadedFile, path: ?string, amount: ?string}>
     */
    /** Amounts are stored with the Naira sign, e.g. "₦5,000". */
    private function withNairaSymbol(?string $amount): ?string
    {
        $amount = trim((string) $amount);

        if ($amount === '') {
            return null;
        }

        return Str::startsWith($amount, '₦') ? $amount : '₦'.$amount;
    }

    private function products(): array
    {
        return collect($this->validated('products') ?? [])
            ->map(fn ($row) => [
                'image' => $row['image'] ?? null,
                'path' => $row['path'] ?? null,
                'amount' => $this->withNairaSymbol($row['amount'] ?? null),
            ])
            ->filter(fn ($row) => $row['image'] || $row['path'])
            ->values()
            ->all();
    }
}
