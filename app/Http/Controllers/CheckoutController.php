<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private CartService $carts,
        private OrderService $orders,
    ) {}

    public function create(Request $request): View|RedirectResponse
    {
        $items = $this->carts->getCart($request->user())
            ->items()->with('product.primaryImage')->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index');
        }

        $total = $items->sum(fn ($i) => $i->quantity * (float) $i->product->price);

        return view('checkout.create', compact('items', 'total'));
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        $order = $this->orders->placeOrder($request->user(), $request->validated());

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'تم استلام طلبك بنجاح.');
    }
}
