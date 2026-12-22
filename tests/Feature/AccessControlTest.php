<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_cart(): void
    {
        $this->get('/cart')->assertRedirect('/login');
    }

    public function test_guest_is_redirected_from_admin(): void
    {
        $this->get('/admin/products')->assertRedirect('/login');
    }

    public function test_customer_cannot_access_admin_panel(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)
            ->get('/admin/products')
            ->assertForbidden();
    }

    public function test_admin_can_access_admin_panel(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/products')
            ->assertOk();
    }
}
