<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Address;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->admin()->create([
            'name' => 'Super Administrator',
            'email' => 'admin@shop.com',
        ]);

        User::factory()->vendor()->create([
            'name' => 'Elite Retail Vendor',
            'email' => 'vendor@shop.com',
        ]);

        User::factory()->count(25)->create();

        // توزيع العناوين تلقائياً فوراً بعد توليد المستخدمين
        User::all()->each(function ($user) {
            if ($user->role !== 'admin') {
                Address::factory()->default()->create(['user_id' => $user->id, 'type' => 'both']);
                Address::factory()->create(['user_id' => $user->id, 'type' => 'shipping', 'is_default' => false]);
            }
        });
    }
}
