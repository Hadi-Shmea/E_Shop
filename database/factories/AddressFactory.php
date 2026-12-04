<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Address;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Address>
 */
class AddressFactory extends Factory
{
    /**
     * اسم الموديل المرتبط بالمصنع (تأكد من مطابقة حالة الأحرف الكبيرة)
     */
    protected $model = Address::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // ربط العنوان بمستخدم عشوائي موجود مسبقاً في قاعدة البيانات
            'user_id' => User::factory(), 
            
            // تفاصيل اسم العنوان وطبيعة الشحن
            'title' => $this->faker->randomElement(['المنزل', 'العمل', 'المستودع الرئيسي', 'منزل العائلة']),
            'receiver_name' => $this->faker->name(),
            'receiver_phone' => $table_phone = $this->faker->phoneNumber(), // رقم هاتف المستلم
            
            // الموقع الجغرافي (توليد بيانات تبدو حقيقية)
            'country' => $this->faker->country(),
            'city' => $this->faker->city(),
            'state' => $this->faker->state(),
            'postal_code' => $this->faker->postcode(),
            'address_line_1' => $this->faker->streetAddress(),
            'address_line_2' => $this->faker->optional(0.7)->secondaryAddress(), // يظهر في 70% من الحالات فقط
            
            // نوع العنوان والحالة الافتراضية
            'type' => $this->faker->randomElement(['shipping', 'billing', 'both']),
            'is_default' => false, // نتركه false افتراضياً، وسنقوم بتحديث عنوان واحد لكل مستخدم لاحقاً
        ];
    }

    /**
     * ميزة احترافية (State): لتوليد عنوان وتحديده كعنوان افتراضي مباشرة عند الحاجة
     */
    public function default(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_default' => true,
        ]);
    }
}
