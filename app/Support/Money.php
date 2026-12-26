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

    public static function sub(string|int|float $a, string|int|float $b): string
    {
        return bcsub((string) $a, (string) $b, self::SCALE);
    }

    /** النسبة المئوية من مبلغ: percent(1000, 10) = 100.00 */
    public static function percent(string|int|float $amount, string|int|float $percent): string
    {
        return bcdiv(bcmul((string) $amount, (string) $percent, 4), '100', self::SCALE);
    }

    /** يرجع -1 أو 0 أو 1 (أصغر / يساوي / أكبر) */
    public static function compare(string|int|float $a, string|int|float $b): int
    {
        return bccomp((string) $a, (string) $b, self::SCALE);
    }

    public static function min(string|int|float $a, string|int|float $b): string
    {
        return self::compare($a, $b) <= 0 ? self::add($a, 0) : self::add($b, 0);
    }
}
