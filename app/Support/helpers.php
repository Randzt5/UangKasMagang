<?php

use App\Support\Fmt;
use App\Support\Wa;

if (! function_exists('rp')) {
    function rp($value): string
    {
        return Fmt::rp($value);
    }
}

if (! function_exists('num')) {
    function num($value): string
    {
        return Fmt::num($value);
    }
}

if (! function_exists('fshort')) {
    function fshort($value): string
    {
        return Fmt::short($value);
    }
}

if (! function_exists('fdate')) {
    function fdate($value): string
    {
        return Fmt::date($value);
    }
}

if (! function_exists('fdatetime')) {
    function fdatetime($value): string
    {
        return Fmt::datetime($value);
    }
}

if (! function_exists('frel')) {
    function frel($value): string
    {
        return Fmt::rel($value);
    }
}

if (! function_exists('initials')) {
    function initials($name): string
    {
        return Fmt::initials($name);
    }
}

if (! function_exists('avatar_color')) {
    function avatar_color($seed): string
    {
        return Fmt::color((string) $seed);
    }
}

if (! function_exists('wa_href')) {
    function wa_href($phone, string $message): string
    {
        return Wa::href($phone, $message);
    }
}

if (! function_exists('valid_phone')) {
    function valid_phone($phone): bool
    {
        return Wa::isValid($phone);
    }
}
