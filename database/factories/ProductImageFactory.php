<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProductImage>
 */
class ProductImageFactory extends Factory
{
    // تحديد اسم الموديل لربطه بالمصنع بشكل صحيح
    protected $model = ProductImage::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // 🚀 ربط آمن يمنع انهيار قاعدة البيانات النظيفة عند أول تثبيت للـ Seeder
            'product_id' => Product::inRandomOrder()->first()?->id ?? Product::factory(),

            // مولد صور ذكي وسريع يجلب صور منتجات حقيقية ومتنوعة (بأبعاد مربعة 640x640 مثالية للمتاجر)
            // نمرر حقل عشوائي كنص لضمان عدم توقف منفذ الأوامر أو بطئه أثناء التوليد
            'image_path' => 'https://loremflickr.com' . $this->faker->numberBetween(1, 1000),

            // نتركها false كوضع افتراضي (صورة فرعية في المعرض)، وسنتحكم بالغلاف عبر الـ State في الأسفل
            'is_primary' => false,
        ];
    }

    /**
     * ⭐ ميزة احترافية (State Helper): تجبر الصورة برمجياً على أن تكون هي صورة الغلاف الأساسية للمنتج
     */
    public function primary(): static
    {
        return $this->state(fn(array $attributes) => [
            'is_primary' => true,
        ]);
    }
}
