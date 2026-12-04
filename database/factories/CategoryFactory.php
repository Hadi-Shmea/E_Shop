<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition(): array
    {
        // توليد كلمتين باللغة الإنجليزية بشكل فريد (مثل: "Tech Gadgets") لمنع تكرار الـ Slug
        $name = $this->faker->unique()->words(2, true);

        return [
            'name' => ucfirst($name),
            'slug' => Str::slug($name), // تعمل بسلاسة تامة الآن لأن النصوص إنجليزية بالكامل
            'description' => $this->faker->sentence(12), // نص وصفي غني لتغذية الـ SEO في صفحات الأقسام

            // رابط صورة ديناميكي سريع وحقيقي يتناسب مع الأقسام المتنوعة
            'image_url' => 'https://loremflickr.com' . $this->faker->numberBetween(1, 1000),

            'order' => $this->faker->numberBetween(0, 10), // لاختبار ترتيب ظهور الأقسام في القوائم
            'is_active' => $this->faker->boolean(85), // 85% من الأقسام ستكون مفعلة ونشطة تلقائياً
            'parent_id' => null, // القيمة الافتراضية هي قسم رئيسي (Root)
        ];
    }

    /**
     * ⭐ حالة خاصة (State Helper): لتحويل القسم برمجياً إلى قسم فرعي (Sub-category)
     */
    public function subCategory(): static
    {
        return $this->state(fn(array $attributes) => [
            // يربط القسم الفرعي بقسم رئيسي موجود، أو ينشأ له قسم أب فوراً إذا كانت قاعدة البيانات فارغة
            'parent_id' => Category::whereNull('parent_id')->inRandomOrder()->first()?->id ?? Category::factory(),
        ]);
    }
}
