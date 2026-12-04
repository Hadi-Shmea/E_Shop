<?php

namespace Database\Factories;

use App\Models\Color;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Color>
 */
class ColorFactory extends Factory
{
    protected $model = Color::class;

    public function definition(): array
    {
        return [
            // 🚀 استخدام unique() يضمن عدم تكرار اسم اللون إطلاقاً وبالتالي حماية الـ Seeder من الانهيار
            'name' => $this->faker->unique()->colorName(),
            
            // توليد كود الـ Hex المقابل (يأتي تلقائياً مع علامة الهاش # مثل #FF0000) ومتوافق مع شرط الـ 7 خانات
            'hex_code' => $this->faker->hexColor(),
        ];
    }
}
