<?php

namespace Database\Factories;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\CartItem>
 */
class CartItemFactory extends Factory
{
    protected $model = CartItem::class;

    public function definition(): array
    {
        // حل ذكي: يحاول جلب متغير عشوائي جاهز، وإذا كانت قاعدة البيانات فارغة تماماً يقوم بإنشائه فوراً
        $productVariant = ProductVariant::inRandomOrder()->first() ?? ProductVariant::factory()->create();

        return [
            // جلب سلة عشوائية موجودة، أو إنشاء سلة جديدة تماماً لتفادي الانهيار
            'cart_id' => Cart::inRandomOrder()->first()?->id ?? Cart::factory(),

            // ربط المنتج والخيار بشكل متناسق 100% مستخرج من المتغير الأصلي
            'product_id' => $productVariant->product_id,
            'product_variant_id' => $productVariant->id,

            // تحديد كمية عشوائية منطقية بين قطعة و5 قطع لكل عنصر في السلة
            'quantity' => $this->faker->numberBetween(1, 5),

            // ⚠️ [تم حذف حقل price تماماً تماشياً مع الهيكلة المحترفة والمحدثة لجدول قاعدة البيانات]
        ];
    }
}
