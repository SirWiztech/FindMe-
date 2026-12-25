<?php

namespace App\DTOs;

final readonly class StartContactFileData
{
    public function __construct(public string $city, public ?int $target) {}
}
