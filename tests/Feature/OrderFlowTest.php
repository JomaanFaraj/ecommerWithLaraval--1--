<?php

namespace Tests\Feature;

use App\Enums\CouponType;
use App\Enums\OrderStatus;
use App\Events\OrderPlaced;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class OrderFlowTest extends TestCase
{
    use RefreshDatabase;

    private array $shipping = [
        'shipping_name' => 'أحمد',
        'shipping_phone' => '777123456',
        'shipping_address' => 'صنعاء، شارع الزبيري',
    ];

    public function test_placing_order_creates_order_reduces_stock_and_clears_cart(): void
    {
        Event::fake([OrderPlaced::class]);

        $user = User::factory()->create();
        $product = Product::factory()->create(['stock' => 10, 'price' => 100, 'is_active' => true]);

        app(CartService::class)->add($user, $product, 3);

        $order = app(OrderService::class)->placeOrder($user, $this->shipping);

        $this->assertSame(OrderStatus::Pending, $order->status);
        $this->assertEquals(300, $order->total);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_name' => $product->name,
            'quantity' => 3,
        ]);
        $this->assertSame(7, $product->fresh()->stock);
        $this->assertSame(0, app(CartService::class)->itemsCount($user));

        Event::assertDispatched(OrderPlaced::class);
    }

    public function test_order_is_rejected_when_stock_is_insufficient(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['stock' => 5, 'is_active' => true]);

        app(CartService::class)->add($user, $product, 4);
        $product->update(['stock' => 2]); // المخزون نقص بعد الإضافة للسلة

        try {
            app(OrderService::class)->placeOrder($user, $this->shipping);
            $this->fail('كان يجب رفض الطلب');
        } catch (ValidationException) {
            // المتوقع
        }

        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(2, $product->fresh()->stock);
    }

    public function test_cancelling_pending_order_restores_stock(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['stock' => 10, 'is_active' => true]);

        app(CartService::class)->add($user, $product, 4);
        $order = app(OrderService::class)->placeOrder($user, $this->shipping);
        $this->assertSame(6, $product->fresh()->stock);

        app(OrderService::class)->changeStatus($order, OrderStatus::Cancelled);

        $this->assertSame(10, $product->fresh()->stock);
        $this->assertSame(OrderStatus::Cancelled, $order->fresh()->status);
    }

    public function test_invalid_status_transition_is_rejected(): void
    {
        $order = Order::factory()->create(['status' => OrderStatus::Delivered]);

        $this->expectException(ValidationException::class);

        app(OrderService::class)->changeStatus($order, OrderStatus::Pending);
    }

    public function test_customer_cannot_view_another_customers_order(): void
    {
        $order = Order::factory()->create();
        $stranger = User::factory()->create();

        $this->actingAs($stranger)
            ->get(route('orders.show', $order))
            ->assertForbidden();
    }

    public function test_unverified_user_cannot_checkout(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->get(route('checkout.create'))
            ->assertRedirect(route('verification.notice'));
    }

    public function test_verified_user_can_open_checkout(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['stock' => 5, 'is_active' => true]);
        app(CartService::class)->add($user, $product, 1);

        $this->actingAs($user)
            ->get(route('checkout.create'))
            ->assertOk();
    }

    public function test_cannot_exceed_five_images_when_updating_product(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create();
        ProductImage::factory()->count(5)->for($product)->create();

        $this->actingAs($admin)
            ->put(route('admin.products.update', $product), [
                'category_id' => $product->category_id,
                'name' => $product->name,
                'slug' => $product->slug,
                'description' => 'x',
                'price' => 10,
                'stock' => 1,
                'is_active' => 1,
                'images' => [UploadedFile::fake()->image('a.jpg')],
            ])
            ->assertSessionHasErrors('images');

        $this->assertSame(5, $product->images()->count());
    }

    public function test_coupon_is_applied_and_usage_counted(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['stock' => 5, 'price' => 100, 'is_active' => true]);
        $coupon = Coupon::create(['code' => 'SAVE10', 'type' => CouponType::Percent, 'value' => 10, 'max_uses' => 1]);

        app(CartService::class)->add($user, $product, 2);
        $order = app(OrderService::class)->placeOrder($user, $this->shipping, 'SAVE10');

        $this->assertSame('20.00', (string) $order->discount);
        $this->assertSame('180.00', (string) $order->total);
        $this->assertSame(1, $coupon->fresh()->used_count);
    }
}
