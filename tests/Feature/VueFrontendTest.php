<?php

namespace Tests\Feature;

use Tests\TestCase;

class VueFrontendTest extends TestCase
{
    public function test_storefront_uses_the_vue_blade_mount(): void
    {
        $response = $this->get('/shop');

        $response->assertOk();
        $response->assertViewIs('vue-app');
        $response->assertViewHas('page', 'shop');
        $response->assertSee('vue-app');
    }

    public function test_product_detail_uses_the_vue_blade_mount(): void
    {
        $response = $this->get('/products/42');

        $response->assertOk();
        $response->assertViewIs('vue-app');
        $response->assertViewHas('page', 'product');
        $response->assertViewHas('productId', '42');
    }

    public function test_private_vue_pages_require_authentication(): void
    {
        $response = $this->get('/cart');

        $response->assertRedirect('/login');
    }
}
