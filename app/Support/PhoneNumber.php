<?php

namespace App\Support;

final class PhoneNumber
{
    public const RULE = 'regex:/^234[789]\d{9}$/';

    /** 0803 000 0000, +234803..., 234803... all become 234803... */
    public static function normalize(?string $raw): string
    {
        $digits = preg_replace('/\D/', '', (string) $raw);
        return str_starts_with($digits, '0') ? '234'.substr($digits, 1) : $digits;
    }
}
