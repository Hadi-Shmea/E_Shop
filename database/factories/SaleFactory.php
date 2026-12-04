<?php

namespace Database\Factories;

use App\Models\Discount;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Sale;
use Illuminate\Database\Eloquent\Factories\Factory;

class SaleFactory extends Factory
{
    protected $model = Sale::class;

    public function definition(): array
    {
        // 🚀 حل ذكي وبديل يضمن تتابع البيانات المالية المحاسبية بدون أي ثغرات أو انهيارات
        $orderItem = OrderItem::inRandomOrder()->first() ?? OrderItem::factory()->create();

        $product = Product::find($orderItem->product_id);

        // قراءة الـ variant_id من عنصر الطلب الأصلي (قد يكون null إذا كان المنتج بسيطاً)
        $variantId = $orderItem->product_variant_id;

        // ربط الخصم: جلب خصم عشوائي نشط، أو تركه null بنسبة 50%
        $discount = $this->faker->boolean(50) ? (Discount::inRandomOrder()->first() ?? Discount::factory()->active()->create()) : null;

        // حساب قيمة الخصم المالي المطبق على هذه البيعة بالتحديد
        $discountAmount = $discount ? $this->faker->randomFloat(2, 5, 30) : 0.00;

        return [
            'order_item_id' => $orderItem->id,
            'product_id' => $product->id,
            'product_variant_id' => $variantId, // يدعم القيمة الفارغة للمنتجات البسيطة بسلاسة

            'quantity' => $orderItem->quantity,
            'price' => $orderItem->price, // السعر الأصلي للقطعة الواحدة وقت الشراء

            'discount_id' => $discount?->id,
            'discount_amount' => $discountAmount,

            // 🧮 إصلاح المعادلة المحاسبية: الصافي النهائي للمبيعات = (سعر القطعة * الكمية) - إجمالي الخصم
            'final_price' => function (array $attributes) {
                $grossTotal = $attributes['price'] * $attributes['quantity'];
                return max(0.00, $grossTotal - $attributes['discount_amount']);
            },

            // مزامنة تاريخ البيعة مع تاريخ إنشاء الفاتورة الأصلية لتبدو الرسوم البيانية حقيقية ومترابطة زمنياً
            'created_at' => $orderItem->created_at,
            'updated_at' => $orderItem->created_at,
        ];
    }
}
