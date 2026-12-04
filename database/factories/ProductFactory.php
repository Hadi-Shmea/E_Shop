<?php

namespace Database\Factories;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        // توليد اسم منتج حقيقي ومكون من 3 كلمات بالإنجليزية (مثل: Wireless Bluetooth Headphones)
        $name = $this->faker->unique()->words(3, true);

        return [
            'name' => ucfirst($name),
            'slug' => Str::slug($name), // يعمل بكفاءة لأن البيانات إنجليزية بالكامل

            // توليد رمز مستودعي فريد خاص بالمنتج لمحاكاة كبرى الشركات (مثال: PROD-ABC123)
            'sku' => 'PROD-' . strtoupper($this->faker->unique()->bothify('???###')),

            // توليد وصف غني ومكون من 3 براجرافات لتغذية تفاصيل صفحة المنتج
            'description' => $this->faker->paragraphs(3, true),

            // تحديد سعر أساسي عشوائي للمنتج بين 19 و 799 دولار
            'price' => $this->faker->randomFloat(2, 19.99, 799.99),

            // احتمالية 30% أن يحتوي المنتج على خصم مباشر لتخزينه في الكاش وتسريع الفلترة في الواجهة
            'sale_price' => function (array $attributes) {
                return $this->faker->boolean(30)
                    ? $this->faker->randomFloat(2, 10.00, $attributes['price'] - 5)
                    : null;
            },

            // 🚀 ربط ذكي وآمن يمنع انهيار قاعدة البيانات الفارغة عند أول تثبيت للـ Seeder
            'category_id' => Category::inRandomOrder()->first()?->id ?? Category::factory(),
            'brand_id' => Brand::inRandomOrder()->first()?->id ?? Brand::factory(),

            // ينزل المنتج كمسودة (false) كوضع افتراضي لحمايته إدارياً تماشياً مع تعديل الجدول السابق
            'is_active' => false,

            // احتمالية 15% أن يتم تمييز المنتج ليظهر في قسم "منتجات مميزة" بالصفحة الرئيسية للمتجر
            'is_featured' => $this->faker->boolean(15),
        ];
    }

    /**
     * ⭐ ميزة احترافية (State Helper): تجبر المنتج برمجياً على أن يكون نشطاً وحياً ويظهر في صفحات المتجر فوراً
     */
    public function active(): static
    {
        return $this->state(fn(array $attributes) => [
            'is_active' => true,
        ]);
    }
}
