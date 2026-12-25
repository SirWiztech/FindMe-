<?php

namespace App\DTOs;

final readonly class JoinFileData
{
    public function __construct(
        public string $city,
        public string $businessName,
        public string $phone,
        public string $email,
        public bool $privacyPolicyAccepted,
        public bool $termsAccepted,
    ) {}
}
