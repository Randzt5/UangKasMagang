<?php

namespace App\Support;

class Wa
{
    public static function normalize(?string $raw): string
    {
        $digits = preg_replace('/\D+/', '', (string) $raw);
        if ($digits === '') {
            return '';
        }
        if (str_starts_with($digits, '62')) {
            return $digits;
        }
        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }
        if (str_starts_with($digits, '8')) {
            return '62'.$digits;
        }

        return $digits;
    }

    public static function isValid(?string $raw): bool
    {
        $n = self::normalize($raw);

        return strlen($n) >= 10 && strlen($n) <= 15;
    }

    public static function href(?string $phone, string $message): string
    {
        return 'https://wa.me/'.self::normalize($phone).'?text='.rawurlencode($message);
    }
}
