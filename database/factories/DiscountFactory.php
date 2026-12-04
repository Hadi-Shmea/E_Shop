<?php

namespace Database\Factories;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Discount;
use Illuminate\Database\Eloquent\Factories\Factory;

class DiscountFactory extends Factory
{
    protected $model = Discount::class;

    public function definition(): array
    {
        // ⏳ توليد خط زمني تتابعي ومنطقي 100% لحملة الخصم
        $startsAt = $this->faker->boolean(80) ? $this->faker->dateTimeBetween('-1 month', '+1 month') : null;
        $endsAt = $startsAt ? $this->faker->dateTimeBetween($startsAt, '+6 months') : null; // ينتهي دائماً بعد البداية

        return [
            // توليد أسماء حملات تسويقية رنانة (مثل: Summer Clearance Sale)
            'name' => ucfirst($this->faker->words(2, true)) . ' Sale',

            'type' => $this->faker->randomElement(['percentage', 'fixed']),

            // 💰 تحديد قيمة الخصم بشكل منطقي بناءً على نوعه (المئوي لا يتجاوز 70%، والثابت حتى 100$)
            'value' => function (array $attributes) {
                return $attributes['type'] === 'percentage'
                    ? $this->faker->randomFloat(2, 5, 70)
                    : $this->faker->randomFloat(2, 10, 100);
            },

            // 🚀 ربط ذكي وآمن يمنع انهيار قاعدة البيانات الفارغة عند أول تثبيت للـ Seeder
            'category_id' => $this->faker->boolean(40) ? (Category::inRandomOrder()->first()?->id ?? Category::factory()) : null,
            'brand_id' => $this->faker->boolean(40) ? (Brand::inRandomOrder()->first()?->id ?? Brand::factory()) : null,

            // ينزل الخصم كمسودة (false) كوضع افتراضي تماشياً مع تعديل الجدول السابق
            'is_active' => false,

            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
        ];
    }

    /**
     * ⭐ حالة خاصة (State Helper): تجبر حملة الخصم على أن تكون نشطة وصالحة للاستخدام حالياً في المتجر
     */
    public function active(): static
    {
        return $this->state(fn(array $attributes) => [
            'is_active' => true,
            'starts_at' => now()->subDays(2), // بدأت قبل يومين
            'ends_at' => now()->addDays(30),  // صالحة لمدة شهر قادم
        ]);
    }
}
