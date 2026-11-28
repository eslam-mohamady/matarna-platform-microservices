<?php

namespace Database\Seeders;

use App\Models\Review;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed some reviews so the endpoints have data to show.
     * product_id 1..3 هي منتجات من catalog-service، مش شرط تكون موجودة هنا.
     */
    public function run(): void
    {
        $reviews = [
            ['product_id' => 1, 'user_id' => 1, 'rating' => 5, 'comment' => 'منتج ممتاز والتوصيل كان سريع'],
            ['product_id' => 1, 'user_id' => 2, 'rating' => 4, 'comment' => 'كويس بس السعر شوية عالي'],
            ['product_id' => 2, 'user_id' => 1, 'rating' => 3, 'comment' => 'عادي، مش وحش'],
            ['product_id' => 3, 'user_id' => 3, 'rating' => 5, 'comment' => 'أحسن حاجة جبتها من المتجر'],
            ['product_id' => 3, 'user_id' => 2, 'rating' => 4, 'comment' => 'تستاهل'],
        ];

        foreach ($reviews as $review) {
            Review::create($review);
        }
    }
}
