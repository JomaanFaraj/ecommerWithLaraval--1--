<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private CartService $cart) {}

    public function index(Request $request): View
    {
        $cart = $this->cart->getCart($request->user());

        $items = $cart->items()
            ->with(['product.primaryImage'])
            ->get();

        $total = $items->sum(fn ($item) => $item->quantity * (float) $item->product->price);

        return view('cart.index', compact('items', 'total'));
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $this->cart->add($request->user(), $product, $data['quantity'] ?? 1);

        return back()->with('success', 'تمت إضافة المنتج إلى السلة.');
    }

    public function update(Request $request, CartItem $item): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $this->cart->update($request->user(), $item, $data['quantity']);

        return back()->with('success', 'تم تحديث السلة.');
    }

    public function destroy(Request $request, CartItem $item): RedirectResponse
    {
        $this->cart->remove($request->user(), $item);

        return back()->with('success', 'تم حذف المنتج من السلة.');
    }
}
