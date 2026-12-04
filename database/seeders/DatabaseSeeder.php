<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // استدعاء ملفات التفريغ بالترتيب المحمي والصحيح لمنع أخطاء العلاقات
        $this->call([
            UserSeeder::class,       
            CatalogSeeder::class,    
            ProductSeeder::class,    
            OrderSeeder::class,      
        ]);
    }
}
