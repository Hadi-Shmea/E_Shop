<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::factory()->count(40)->active()->create()->each(function ($product) {
            ProductImage::factory()->primary()->create(['product_id' => $product->id]);
            ProductImage::factory()->count(2)->create(['product_id' => $product->id]);

            ProductVariant::factory()->count(rand(2, 5))->create([
                'product_id' => $product->id
            ]);
        });
    }
}
