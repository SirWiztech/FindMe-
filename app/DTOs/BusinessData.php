<?php

namespace App\DTOs;

use Illuminate\Http\UploadedFile;

final readonly class BusinessData
{
    public function __construct(
        public string $name, public string $category, public string $services,
        public string $city, public string $address, public string $phone, public ?UploadedFile $photo,
        public ?string $ipAddress = null, public ?string $hostDevice = null, public ?string $timezone = null,
        public array $products = [],
    ) {}
}
