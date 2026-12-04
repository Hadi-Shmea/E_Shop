<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Color;
use App\Models\Size;
use App\Models\Discount;
use App\Models\Category;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        Brand::factory()->count(10)->create();
        Color::factory()->count(12)->create();
        
        $standardSizes = ['S', 'M', 'L', 'XL', 'XXL', '38', '40', '42', '44', '128GB', '256GB'];
        foreach ($standardSizes as $sizeName) {
            Size::firstOrCreate(['name' => $sizeName]);
        }

        Discount::factory()->count(5)->active()->create();
        Discount::factory()->count(3)->create(); 

        Category::factory()->count(6)->create();
        Category::factory()->count(12)->subCategory()->create();
    }
}
