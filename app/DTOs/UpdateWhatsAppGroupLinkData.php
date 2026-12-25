<?php

namespace App\DTOs;

final readonly class UpdateWhatsAppGroupLinkData
{
    public function __construct(public ?string $url) {}
}
