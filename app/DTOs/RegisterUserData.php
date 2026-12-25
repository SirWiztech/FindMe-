<?php

namespace App\DTOs;

final readonly class RegisterUserData
{
    public function __construct(
        public string $name,
        public string $email,
        public string $password,
        public string $turnstileToken,
        public ?string $ipAddress = null,
    ) {}
}
