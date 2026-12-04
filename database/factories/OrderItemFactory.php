<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\OrderItem>
 */
class OrderItemFactory extends Factory
{
    protected $model = OrderItem::class;

    public function definition(): array
    {
        // 🚀 حل ذكي يمنع الانهيار: يجلب متغير عشوائي جاهز، أو ينشئه فوراً إذا كانت قاعدة البيانات فارغة
        $productVariant = ProductVariant::inRandomOrder()->first() ?? ProductVariant::factory()->create();

        $price = $productVariant->price;
        // احتمالية 20% أن يحتوي هذا العنصر بالذات على خصم مباشر خاص به (بين 5 و 20 دولار)
        $discount = $this->faker->boolean(20) ? $this->faker->randomFloat(2, 5, 20) : 0.00;

        return [
            // جلب طلب عشوائي موجود، أو إنشاء طلب جديد تماماً لتفادي الانهيار
            'order_id' => Order::inRandomOrder()->first()?->id ?? Order::factory(),

            // ربط المنتج والخيار بشكل متناسق 100% مستخرج من المتغير الأصلي لمنع تضارب البيانات
            'product_id' => $productVariant->product_id,
            'product_variant_id' => $productVariant->id,

            'quantity' => $this->faker->numberBetween(1, 5),
            'price' => $price,
            'discount' => $discount,

            // 🧮 دالة حسابية مرنة تضمن منطقية الحسابات المالية التراكمية في قاعدة البيانات
            'subtotal' => function (array $attributes) {
                return max(0, ($attributes['price'] - $attributes['discount']) * $attributes['quantity']);
            },
        ];
    }
}
