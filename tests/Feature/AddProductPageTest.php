<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class AddProductPageTest extends TestCase
{
    public function test_add_product_page_requires_authentication(): void
    {
        $response = $this->get('/admin/products/create');

        $response->assertRedirect('/login');
    }

    public function test_authenticated_user_can_open_add_product_page(): void
    {
        $response = $this->actingAs(User::factory()->create())
            ->get('/admin/products/create');

        $response->assertOk();
        $response->assertViewIs('vue-app');
        $response->assertViewHas('page', 'admin-product-create');
    }
}
