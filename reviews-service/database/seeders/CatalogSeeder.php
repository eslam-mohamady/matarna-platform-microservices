<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::factory()->count(4)->create();

        Product::factory()->count(20)->recycle($categories)->create();
    }
}
