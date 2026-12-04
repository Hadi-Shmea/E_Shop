<?php

namespace Database\Factories;

use App\Models\Address;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        // 🚀 حل ذكي يمنع الانهيار: يجلب مستخدم عشوائي، أو ينشئ مستخدم جديد فوراً إذا كانت قاعدة البيانات فارغة
        $user = User::inRandomOrder()->first() ?? User::factory()->create();

        // جلب عنوان شحن عشوائي تابع لهذا المستخدم بالتحديد، أو إنشاء عنوان جديد له
        $address = Address::where('user_id', $user->id)->inRandomOrder()->first()
            ?? Address::factory()->create(['user_id' => $user->id]);

        return [
            // توليد كود الـ UUID المخصص لحماية الروابط الخارجية وتتبع الشحنات
            'uuid' => $this->faker->uuid(),

            // توليد رقم طلب فريد ومقروء للفواتير والدعم الفني (مثال: ORD-20261016-A8B9C2)
            'order_number' => 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),

            'user_id' => $user->id,
            'address_id' => $address->id,

            // تفاصيل مالية عشوائية ومنطقية للحسابات التراكمية في لوحة التحكم
            'subtotal' => $this->faker->randomFloat(2, 20, 500),
            'discount_amount' => $this->faker->randomFloat(2, 0, 50),
            'shipping_price' => $this->faker->randomElement([0.00, 15.00, 25.00]), // شحن مجاني أو مدفوع

            // حساب الإجمالي النهائي تلقائياً بناءً على الحقول المالية السابقة
            'total' => function (array $attributes) {
                return max(0, $attributes['subtotal'] - $attributes['discount_amount'] + $attributes['shipping_price']);
            },

            // حالات لوجستية منسقة ومنفصلة تماماً ومطابقة لجدول قاعدة البيانات المحدث
            'shipping_status' => $this->faker->randomElement(['pending', 'processing', 'shipped', 'delivered', 'canceled']),
            'payment_status' => $this->faker->randomElement(['unpaid', 'paid', 'failed', 'refunded']),
            'payment_method' => $this->faker->randomElement(['Stripe', 'PayPal', 'COD']),

            // رقم تتبع الشحنة مع شركات التوصيل (يظهر في 40% من الطلبات فقط)
            'tracking_number' => $this->faker->boolean(40) ? 'TRK' . $this->faker->numerify('##########') : null,
            'notes' => $this->faker->boolean(30) ? $this->faker->sentence() : null,
        ];
    }

    /**
     * ⭐ ميزة احترافية (State Helper): تجبر الطلب برمجياً على أن يكون مكتملاً ومدفوعاً بالكامل لغرض التقارير
     */
    public function completed(): static
    {
        return $this->state(fn(array $attributes) => [
            'shipping_status' => 'delivered',
            'payment_status' => 'paid',
        ]);
    }
}
