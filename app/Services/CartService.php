<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use App\Support\Money;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class CartService
{
    public function getCart(User $user): Cart
    {
        return Cart::firstOrCreate(['user_id' => $user->id]);
    }

    public function add(User $user, Product $product, int $quantity = 1): void
    {
        $this->ensureAvailable($product);

        $cart = $this->getCart($user);
        $item = $cart->items()->firstOrNew(['product_id' => $product->id]);

        $newQuantity = ($item->exists ? $item->quantity : 0) + $quantity;

        $this->ensureStock($product, $newQuantity);

        $item->quantity = $newQuantity;
        $item->save();
    }

    public function update(User $user, CartItem $item, int $quantity): void
    {
        $this->ensureOwnedBy($user, $item);

        if ($quantity < 1) {
            $item->delete();

            return;
        }

        $this->ensureStock($item->product, $quantity);

        $item->update(['quantity' => $quantity]);
    }

    public function remove(User $user, CartItem $item): void
    {
        $this->ensureOwnedBy($user, $item);

        $item->delete();
    }

    public function itemsCount(User $user): int
    {
        return (int) $user->cart?->items()->sum('quantity');
    }

    private function ensureOwnedBy(User $user, CartItem $item): void
    {
        abort_unless($item->cart->user_id === $user->id, 403);
    }

    private function ensureAvailable(Product $product): void
    {
        if (! $product->is_active) {
            throw ValidationException::withMessages([
                'cart' => 'هذا المنتج غير متاح حالياً.',
            ]);
        }
    }

    private function ensureStock(Product $product, int $quantity): void
    {
        if ($quantity > $product->stock) {
            throw ValidationException::withMessages([
                'cart' => "المتوفر من «{$product->name}» هو {$product->stock} فقط.",
            ]);
        }
    }

    public function total(Collection $items): string
    {
        return $items->reduce(
            fn (string $carry, CartItem $item) => Money::add($carry, $item->lineTotal()),
            '0.00'
        );
    }
}
