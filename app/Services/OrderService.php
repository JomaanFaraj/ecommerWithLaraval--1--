<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function __construct(private CartService $carts) {}

    public function placeOrder(User $user, array $shipping): Order
    {
        return DB::transaction(function () use ($user, $shipping) {
            $cart = $this->carts->getCart($user);
            $cartItems = $cart->items()->get();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'سلتك فارغة.',
                ]);
            }

            // قفل صفوف المنتجات (بترتيب ثابت لتجنب التعطل المتبادل)
            $products = Product::whereIn('id', $cartItems->pluck('product_id'))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $total = 0;
            $lines = [];

            foreach ($cartItems as $item) {
                $product = $products->get($item->product_id);

                if (! $product || ! $product->is_active) {
                    throw ValidationException::withMessages([
                        'cart' => 'أحد المنتجات لم يعد متاحاً، يرجى مراجعة السلة.',
                    ]);
                }

                if ($item->quantity > $product->stock) {
                    throw ValidationException::withMessages([
                        'cart' => "المتوفر من «{$product->name}» هو {$product->stock} فقط.",
                    ]);
                }

                $total += $item->quantity * (float) $product->price;

                $lines[] = [
                    'product' => $product,
                    'quantity' => $item->quantity,
                ];
            }

            $order = Order::create([
                'user_id' => $user->id,
                'number' => $this->generateNumber(),
                'status' => OrderStatus::Pending,
                'total' => round($total, 2),
                'shipping_name' => $shipping['shipping_name'],
                'shipping_phone' => $shipping['shipping_phone'],
                'shipping_address' => $shipping['shipping_address'],
                'notes' => $shipping['notes'] ?? null,
            ]);

            foreach ($lines as $line) {
                $product = $line['product'];

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $line['quantity'],
                ]);

                $product->decrement('stock', $line['quantity']);
            }

            $cart->items()->delete();

            return $order;
        });
    }

    private function generateNumber(): string
    {
        do {
            $number = 'ORD-'.now()->format('Ymd').'-'.Str::upper(Str::random(5));
        } while (Order::where('number', $number)->exists());

        return $number;
    }
}
