<?php

namespace App\Support;

use Illuminate\Support\Carbon;

class Fmt
{
    public const MONTHS = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];

    public const MONTHS_SHORT = [
        1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
        'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des',
    ];

    private const AVATAR_COLORS = [
        'bg-indigo-100 text-indigo-700',
        'bg-emerald-100 text-emerald-700',
        'bg-amber-100 text-amber-700',
        'bg-rose-100 text-rose-700',
        'bg-sky-100 text-sky-700',
        'bg-violet-100 text-violet-700',
        'bg-teal-100 text-teal-700',
        'bg-orange-100 text-orange-700',
    ];

    public static function month(int $year, int $month): string
    {
        return (self::MONTHS[$month] ?? '').' '.$year;
    }

    public static function monthShort(int $year, int $month): string
    {
        return (self::MONTHS_SHORT[$month] ?? '').' '.substr((string) $year, -2);
    }

    public static function rp($value): string
    {
        return 'Rp '.number_format((int) round($value ?? 0), 0, ',', '.');
    }

    public static function num($value): string
    {
        return number_format((int) round($value ?? 0), 0, ',', '.');
    }

    public static function short($value): string
    {
        $n = (int) round($value ?? 0);
        if ($n >= 1000000) {
            $v = $n / 1000000;

            return (fmod($v, 1.0) === 0.0 ? (int) $v : number_format($v, 1, ',', '.')).'jt';
        }
        if ($n >= 1000) {
            $v = $n / 1000;

            return (fmod($v, 1.0) === 0.0 ? (int) $v : (string) (int) round($v)).'rb';
        }

        return (string) $n;
    }

    private static function toCarbon($value): ?Carbon
    {
        if ($value instanceof \DateTimeInterface) {
            return Carbon::instance(Carbon::parse($value));
        }
        if (empty($value)) {
            return null;
        }

        try {
            return Carbon::parse($value);
        } catch (\Throwable $e) {
            return null;
        }
    }

    public static function date($value): string
    {
        $d = self::toCarbon($value);
        if (! $d) {
            return '-';
        }

        return $d->day.' '.(self::MONTHS_SHORT[$d->month] ?? '').' '.$d->year;
    }

    public static function datetime($value): string
    {
        $d = self::toCarbon($value);
        if (! $d) {
            return '-';
        }

        return $d->day.' '.(self::MONTHS_SHORT[$d->month] ?? '').' '.$d->year.' '.$d->format('H.i');
    }

    public static function rel($value): string
    {
        $d = self::toCarbon($value);
        if (! $d) {
            return '-';
        }

        $min = (int) floor((time() - $d->getTimestamp()) / 60);
        if ($min < 1) {
            return 'baru saja';
        }
        if ($min < 60) {
            return $min.' menit lalu';
        }
        $hr = (int) floor($min / 60);
        if ($hr < 24) {
            return $hr.' jam lalu';
        }
        $day = (int) floor($hr / 24);
        if ($day < 30) {
            return $day.' hari lalu';
        }

        return self::date($d);
    }

    public static function initials(?string $name): string
    {
        $parts = preg_split('/\s+/', trim((string) $name), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        if (count($parts) === 0) {
            return '?';
        }
        if (count($parts) === 1) {
            return strtoupper(substr($parts[0], 0, 2));
        }

        return strtoupper(substr($parts[0], 0, 1).substr($parts[count($parts) - 1], 0, 1));
    }

    public static function color(?string $seed): string
    {
        $seed = (string) $seed;
        $n = 0;
        $len = strlen($seed);
        for ($i = 0; $i < $len; $i++) {
            $n = ($n + ord($seed[$i])) % 997;
        }

        return self::AVATAR_COLORS[$n % count(self::AVATAR_COLORS)];
    }
}
