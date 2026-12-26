<?php

namespace App\Services;

use App\Enums\CouponType;
use App\Models\Coupon;
use App\Support\Money;
use Illuminate\Validation\ValidationException;

class CouponService
{
    public function find(string $code): ?Coupon
    {
        return Coupon::where('code', strtoupper(trim($code)))->first();
    }

    /**
     * يتحقق من صلاحية الكوبون لهذا المجموع، ويرمي خطأً برسالة واضحة.
     */
    public function validate(Coupon $coupon, string $subtotal): void
    {
        if (! $coupon->is_active) {
            $this->fail('هذا الكود غير فعّال.');
        }

        if ($coupon->expires_at && $coupon->expires_at->isPast()) {
            $this->fail('انتهت صلاحية هذا الكود.');
        }

        if ($coupon->max_uses !== null && $coupon->used_count >= $coupon->max_uses) {
            $this->fail('تم استهلاك هذا الكود بالكامل.');
        }

        if ($coupon->min_order !== null && Money::compare($subtotal, $coupon->min_order) < 0) {
            $this->fail('الحد الأدنى للطلب لاستخدام هذا الكود هو '.Money::format($coupon->min_order).'.');
        }
    }

    /**
     * قيمة الخصم (نص بخانتين)، لا تتجاوز المجموع أبداً.
     */
    public function discount(Coupon $coupon, string $subtotal): string
    {
        $raw = $coupon->type === CouponType::Percent
            ? Money::percent($subtotal, $coupon->value)
            : $coupon->value;

        return Money::min($raw, $subtotal);
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['coupon' => $message]);
    }
}
