<?php

namespace Database\Factories;

use App\Models\Size;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Size>
 */
class SizeFactory extends Factory
{
    protected $model = Size::class;

    public function definition(): array
    {
        return [
            // 🚀 استخدام unique() يضمن عدم تكرار المقاس إطلاقاً ويحمي الـ Seeder من الانهيار
            // قمنا بتوسيع المصفوفة لتشمل مقاسات الملابس والأرقام القياسية للأحذية والجوالات
            'name' => $this->faker->unique()->randomElement([
                'S', 'M', 'L', 'XL', 'XXL', '3XL', '28', '30', '32', '34', '36', '38', '40', '42', '44', '128GB', '256GB'
            ]),
        ];
    }
}
