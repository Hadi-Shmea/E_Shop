<?php

namespace Database\Factories;

use App\Models\Color;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Size;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProductVariant>
 */
class ProductVariantFactory extends Factory
{
    protected $model = ProductVariant::class;

    public function definition(): array
    {
        // 🚀 حل ذكي يمنع الانهيار: يجلب سجلات عشوائية جاهزة، أو ينشئها فوراً إذا كانت قاعدة البيانات فارغة
        $product = Product::inRandomOrder()->first() ?? Product::factory()->active()->create();
        $color = Color::inRandomOrder()->first() ?? Color::factory()->create();
        $size = Size::inRandomOrder()->first() ?? Size::factory()->create();

        return [
            'product_id' => $product->id,
            'color_id' => $color->id,
            'size_id' => $size->id,

            // توليد رمز مستودعي فريد خاص بكل خيار (مثل: VAR-ABC-123-XYZ) لإدارة المخازن والباركود
            'sku' => 'VAR-' . strtoupper($this->faker->unique()->bothify('???-###-???')),

            // تحديد مخزون عشوائي منطقي لكل خيار بين 5 و 100 قطعة
            'stock' => $this->faker->numberBetween(5, 100),

            // 🧮 معادلة ذكية: تجعل سعر المتغير مرتبطاً بسعر المنتج الأساسي (نفس السعر أو يرتفع قليلاً)
            'price' => function (array $attributes) use ($product) {
                return $product->price + $this->faker->randomElement([0.00, 0.00, 5.00, 10.00]);
            },
        ];
    }
}
