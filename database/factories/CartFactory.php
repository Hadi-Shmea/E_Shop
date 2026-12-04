<?php

namespace Database\Factories;

use App\Models\Cart;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Cart>
 */
class CartFactory extends Factory
{
    protected $model = Cart::class;

    public function definition(): array
    {
        // احتمالية 50% أن تكون السلة تابعة لمستخدم مسجل، و50% أن تكون لزائر مجهول
        $isUserCart = $this->faker->boolean(50);

        return [
            // استخدام الـ factory يمنع انهيار قاعدة البيانات الفارغة عند التثبيت
            'user_id' => $isUserCart ? User::factory() : null,

            // إذا كانت سلة زائر، نولد له كود جلسة فريد (UUID) لمحاكاة تتبع المتصفح
            'session_id' => !$isUserCart ? $this->faker->uuid() : null,

            // تنويع الحالات يمنحك رسوم بيانية واقعية جداً في لوحة تحكم المدير (Dashboard)
            'status' => $this->faker->randomElement(['active', 'converted', 'abandoned']),
        ];
    }

    /**
     * ميزة احترافية (State): لتوليد سلة نشطة لمستخدم مسجل مباشرة عند الحاجة في الاختبارات
     */
    public function activeUser(): static
    {
        return $this->state(fn(array $attributes) => [
            'user_id' => User::factory(),
            'session_id' => null,
            'status' => 'active',
        ]);
    }
}
