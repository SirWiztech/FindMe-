<?php

namespace App\DTOs;

readonly class VerifyEmailData
{
    public function __construct(
        public string $code,
    ) {}
}
