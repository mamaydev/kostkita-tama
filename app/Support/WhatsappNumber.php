<?php

namespace App\Support;

final class WhatsappNumber
{
    /**
     * Normalize an Indonesian WhatsApp number to the 62-prefixed digits used
     * by wa.me links. Returns null when the input contains no digits.
     */
    public static function normalize(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $value) ?? '';

        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62'.$digits;
        }

        return $digits;
    }

    public static function isValid(?string $value): bool
    {
        return is_string($value) && preg_match('/\A62[0-9]{8,13}\z/', $value) === 1;
    }
}
