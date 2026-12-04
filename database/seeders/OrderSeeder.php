<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Sale;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        Order::factory()->count(30)->create()->each(function ($order) {
            $items = OrderItem::factory()->count(rand(1, 4))->create([
                'order_id' => $order->id
            ]);

            $order->update([
                'subtotal' => $items->sum('subtotal'),
                'total' => max(0, $items->sum('subtotal') + $order->shipping_price - $order->discount_amount)
            ]);

            foreach ($items as $item) {
                Sale::factory()->create([
                    'order_item_id' => $item->id,
                    'product_id' => $item->product_id,
                    'product_variant_id' => $item->product_variant_id,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'created_at' => $item->created_at,
                    'updated_at' => $item->created_at,
                ]);
            }
        });
    }
}
