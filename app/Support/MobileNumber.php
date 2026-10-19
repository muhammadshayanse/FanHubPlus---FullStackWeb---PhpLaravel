<?php

namespace App\Support;

final class MobileNumber
{
    /** Return Pakistan mobile numbers in one canonical 11-digit local format. */
    public static function normalize(string $input): ?string
    {
        if (! preg_match('/^\+?[0-9\s().-]+$/', trim($input))) {
            return null;
        }

        $digits = preg_replace('/\D/', '', $input);

        if (strlen($digits) === 14 && str_starts_with($digits, '0092')) {
            $digits = '0'.substr($digits, 4);
        } elseif (strlen($digits) === 12 && str_starts_with($digits, '92')) {
            $digits = '0'.substr($digits, 2);
        } elseif (strlen($digits) === 10 && str_starts_with($digits, '3')) {
            $digits = '0'.$digits;
        }

        return preg_match('/^03[0-9]{9}$/', $digits) ? $digits : null;
    }

    /** Common legacy/international spellings for querying older stored values. */
    public static function variants(string $canonical): array
    {
        if (! preg_match('/^03[0-9]{9}$/', $canonical)) return [];

        return array_values(array_unique([
            $canonical,
            '92'.substr($canonical, 1),
            '+92'.substr($canonical, 1),
            substr($canonical, 1),
        ]));
    }
}
