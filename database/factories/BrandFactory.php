<?php

namespace Database\Factories;

use App\Models\Brand;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class BrandFactory extends Factory
{
    protected $model = Brand::class;

    public function definition(): array
    {
        // استخدام unique لمنع تكرار اسم الشركة وتجنب تعارض الـ Unique في قاعدة البيانات
        $name = $this->faker->unique()->company();

        return [
            'name' => $name,

            // حل ذكي: يدعم توليد الروابط اللاتينية والعربية بمرونة دون ترك الحقل فارغاً
            'slug' => Str::slug($name, '-', null) ?: Str::of($name)->replace(' ', '-')->slug(),

            // 🚀 محاكاة الشركات العالمية: توليد صور شعارات حقيقية للمصانع والشركات
            // نستخدم هذا المولد الذكي الذي يمرر رقم عشوائي كنص، مما يجعل الـ Seeder يعمل بسرعة فائقة جداً
            'logo_url' => 'https://loremflickr.com' . $this->faker->numberBetween(1, 1000),

            // مواكبة للتعديل الإداري الذي أضفناه سابقاً لجدول الـ brands
            'is_active' => $this->faker->boolean(90), // 90% من البراندات التجريبية ستكون نشطة وتظهر في المتجر
        ];
    }
}
