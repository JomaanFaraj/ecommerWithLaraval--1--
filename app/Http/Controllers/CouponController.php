<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use App\Services\CouponService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CouponController extends Controller
{
    public function __construct(
        private CartService $carts,
        private CouponService $coupons,
    ) {}

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:50'],
        ]);

        $coupon = $this->coupons->find($data['code']);

        if (! $coupon) {
            throw ValidationException::withMessages(['coupon' => 'كود الخصم غير صحيح.']);
        }

        $items = $this->carts->getCart($request->user())
            ->items()->with('product')->get();

        $this->coupons->validate($coupon, $this->carts->total($items));

        $request->session()->put('coupon_code', $coupon->code);

        return back()->with('success', 'تم تطبيق كود الخصم.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->session()->forget('coupon_code');

        return back()->with('success', 'تمت إزالة كود الخصم.');
    }
}
