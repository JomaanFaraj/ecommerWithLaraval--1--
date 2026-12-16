<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Category::factory()
            ->count(5)
            ->create()
            ->each(function ($category) {
                Product::factory()
                    ->count(8)
                    ->for($category)
                    ->create()
                    ->each(function ($product) {
                        ProductImage::factory()->primary()->for($product)->create();
                        ProductImage::factory()->count(2)->for($product)->create();
                    });
            });
    }
}
