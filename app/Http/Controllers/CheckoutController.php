<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Services\CartService;
use App\Services\CouponService;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private CartService $carts,
        private OrderService $orders,
        private CouponService $coupons,
    ) {}

    public function create(Request $request): View|RedirectResponse
    {
        $items = $this->carts->getCart($request->user())
            ->items()->with('product.primaryImage')->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index');
        }

        $subtotal = $this->carts->total($items);
        $summary = $this->coupons->summarize(session('coupon_code'), $subtotal);

        return view('checkout.create', compact('items', 'subtotal', 'summary'));
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        $order = $this->orders->placeOrder(
            $request->user(),
            $request->validated(),
            $request->session()->get('coupon_code'),
        );

        $request->session()->forget('coupon_code');

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'تم استلام طلبك بنجاح.');
    }
}
