<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'email_verified_at' => now(), // تفعيل البريد تلقائياً لتخطي شاشات حجب Jetstream أثناء الاختبار

            // 🚀 استخدام unique() يحمي رقم الهاتف من التكرار العشوائي وبالتالي حماية الـ Seeder من الانهيار
            'phone' => $this->faker->unique()->phoneNumber(),

            'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og2at2.uheWG/igi', // كود مشفر جاهز لكلمة 'password' (أسرع بكثير للأداء من دالة bcrypt المكررة)

            // توزيع الأدوار بنسب منطقية (معظم الحسابات زبائن، ونسبة قليلة بائعين أو مدراء)
            'role' => $this->faker->randomElement(['customer', 'customer', 'customer', 'vendor', 'admin']),

            // ⚠️ [تم حذف حقلي address و shipping_address تماماً تماشياً مع فصل العناوين في جدول مستقل]

            'remember_token' => Str::random(10),
        ];
    }

    /**
     * ⭐ حالة خاصة (State Helper): لتوليد حساب مدير (Admin) مخصص فوراً عند الحاجة
     */
    public function admin(): static
    {
        return $this->state(fn(array $attributes) => [
            'role' => 'admin',
        ]);
    }

    /**
     * ⭐ حالة خاصة (State Helper): لتوليد حساب بائع (Vendor) مخصص فوراً عند الحاجة
     */
    public function vendor(): static
    {
        return $this->state(fn(array $attributes) => [
            'role' => 'vendor',
        ]);
    }
}
