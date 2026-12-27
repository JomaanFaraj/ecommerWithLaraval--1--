<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CouponAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_coupon(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.coupons.store'), [
            'code' => 'save10', 'type' => 'percent', 'value' => 10, 'is_active' => 1,
        ])->assertRedirect(route('admin.coupons.index'));

        $this->assertDatabaseHas('coupons', ['code' => 'SAVE10']);
    }

    public function test_percent_over_100_is_rejected(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.coupons.store'), [
            'code' => 'BAD', 'type' => 'percent', 'value' => 150,
        ])->assertSessionHasErrors('value');
    }

    public function test_customer_cannot_manage_coupons(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.coupons.index'))
            ->assertForbidden();
    }
}
