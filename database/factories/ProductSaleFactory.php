<?php

namespace Database\Factories;

use App\Models\Discount;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class DiscountProductFactory extends Factory
{
    /**
     * ربط المصنع بالموديل الوسيط الصحيح
     */
    protected $model = \Illuminate\Database\Eloquent\Relations\Pivot::class; // أو اسم الموديل إذا قمت بإنشائه يدوياً

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // 🚀 حل ذكي يمنع الانهيار: يجلب خصم ومنتج عشوائيين، أو ينشئهما فوراً إذا كانت قاعدة البيانات فارغة
        $discount = Discount::inRandomOrder()->first() ?? Discount::factory()->create();
        $product = Product::inRandomOrder()->first() ?? Product::factory()->active()->create();

        return [
            // ربط المعرفات بشكل سليم ومتناسق مع الجداول المحدثة
            'discount_id' => $discount->id,
            'product_id' => $product->id,
        ];
    }
}
