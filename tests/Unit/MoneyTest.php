<?php

namespace Tests\Unit;

use App\Support\Money;
use PHPUnit\Framework\TestCase;

class MoneyTest extends TestCase
{
    public function test_addition_has_no_floating_point_error(): void
    {
        $this->assertSame('0.30', Money::add('0.10', '0.20'));
    }

    public function test_multiplication_is_exact(): void
    {
        $this->assertSame('59.97', Money::mul('19.99', 3));
        $this->assertSame('0.30', Money::mul('0.10', 3));
    }

    public function test_large_amounts_stay_exact(): void
    {
        $this->assertSame('9999999999.99', Money::add('9999999999.98', '0.01'));
    }

    public function test_percent_and_compare(): void
    {
        $this->assertSame('100.00', Money::percent('1000.00', 10));
        $this->assertSame('3.33', Money::percent('33.33', 10));
        $this->assertSame(-1, Money::compare('99.99', '100.00'));
        $this->assertSame('300.00', Money::min('500.00', '300.00'));
    }
}
