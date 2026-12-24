<?php

namespace App\Support;

final class Money
{
    private const SCALE = 2;

    public static function mul(string|int|float $amount, int $quantity): string
    {
        return bcmul((string) $amount, (string) $quantity, self::SCALE);
    }

    public static function add(string|int|float $a, string|int|float $b): string
    {
        return bcadd((string) $a, (string) $b, self::SCALE);
    }

    public static function format(string|int|float $amount): string
    {
        return number_format((float) $amount, self::SCALE);
    }
}
