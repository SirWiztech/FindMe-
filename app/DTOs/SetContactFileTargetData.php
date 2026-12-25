<?php

namespace App\DTOs;

final readonly class SetContactFileTargetData
{
    public function __construct(public string $city, public int $target) {}
}
