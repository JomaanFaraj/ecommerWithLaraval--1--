<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Events\OrderPlaced;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Notifications\OrderStatusChanged;
use App\Notifications\ProductOutOfStock;
use App\Support\Money;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function __construct(
        private CartService $carts,
        private CouponService $coupons,
    ) {}

    public function placeOrder(User $user, array $shipping, ?string $couponCode = null): Order
    {
        $soldOut = [];

        $order = DB::transaction(function () use ($user, $shipping, $couponCode, &$soldOut) {
            $cart = $this->carts->getCart($user);
            $cartItems = $cart->items()->get();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages(['cart' => 'سلتك فارغة.']);
            }

            $products = Product::whereIn('id', $cartItems->pluck('product_id'))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $subtotal = '0.00';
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

                $subtotal = Money::add($subtotal, Money::mul($product->price, $item->quantity));

                $lines[] = ['product' => $product, 'quantity' => $item->quantity];
            }

            // الكوبون: مرة واحدة بعد الحلقة
            $discount = '0.00';
            $appliedCode = null;

            if ($couponCode) {
                $coupon = Coupon::where('code', strtoupper(trim($couponCode)))
                    ->lockForUpdate()
                    ->first();

                if ($coupon) {
                    $this->coupons->validate($coupon, $subtotal);
                    $discount = $this->coupons->discount($coupon, $subtotal);
                    $appliedCode = $coupon->code;
                    $coupon->increment('used_count');
                }
            }

            $order = Order::create([
                'user_id' => $user->id,
                'number' => $this->generateNumber(),
                'status' => OrderStatus::Pending,
                'coupon_code' => $appliedCode,
                'discount' => $discount,
                'total' => Money::sub($subtotal, $discount),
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

                if ($product->stock <= 0) {
                    $soldOut[] = $product;
                }
            }

            $cart->items()->delete();

            OrderPlaced::dispatch($order);

            return $order;
        });

        if ($soldOut !== []) {
            $admins = User::where('role', 'admin')->get();

            foreach ($soldOut as $product) {
                Notification::send($admins, new ProductOutOfStock($product));
            }
        }

        return $order;
    }

    private function generateNumber(): string
    {
        do {
            $number = 'ORD-'.now()->format('Ymd').'-'.Str::upper(Str::random(5));
        } while (Order::where('number', $number)->exists());
 
        return $number;
    }

    public function changeStatus(Order $order, OrderStatus $next): Order
    {
        $locked = DB::transaction(function () use ($order, $next) {
            $locked = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();

            if (! $locked->status->canTransitionTo($next)) {
                throw ValidationException::withMessages([
                    'status' => "لا يمكن تحويل الطلب من «{$locked->status->label()}» إلى «{$next->label()}».",
                ]);
            }

            if ($next === OrderStatus::Cancelled && $locked->status->restoresStockOnCancel()) {
                $this->restoreStock($locked);
            }

            $locked->update(['status' => $next]);

            return $locked;
        });

        // خارج الـ transaction: بعد نجاحها فقط
        $locked->user->notify(new OrderStatusChanged($locked, $next));

        return $locked;
    }

    private function restoreStock(Order $order): void
    {
        $items = $order->items()->whereNotNull('product_id')->get();

        // ترتيب ثابت لتجنب التعطل المتبادل، كما فعلنا في الشراء
        foreach ($items->sortBy('product_id') as $item) {
            Product::whereKey($item->product_id)
                ->lockForUpdate()
                ->first()
                ?->increment('stock', $item->quantity);
        }
    }
}
