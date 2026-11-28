<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_add_review_for_real_product(): void
    {
        Http::fake([
            '*/api/products/20' => Http::response(['id' => 20, 'name' => 'Aliquam porro saepe', 'price' => 1299.99], 200),
        ]);

        $response = $this->postJson('/api/reviews', [
            'product_id' => 20,
            'user_id' => 2,
            'rating' => 5,
            'comment' => 'ممتاز',
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('reviews', ['product_id' => 20, 'rating' => 5]);
    }

    public function test_reject_review_for_unknown_product(): void
    {
        Http::fake([
            '*/api/products/999' => Http::response(['message' => 'Product not found'], 404),
        ]);

        $response = $this->postJson('/api/reviews', [
            'product_id' => 999,
            'user_id' => 2,
            'rating' => 4,
        ]);

        $response->assertStatus(422);
        $this->assertDatabaseMissing('reviews', ['product_id' => 999]);
    }

    public function test_rating_must_be_between_one_and_five(): void
    {
        Http::fake();

        $response = $this->postJson('/api/reviews', [
            'product_id' => 20,
            'user_id' => 2,
            'rating' => 7,
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors('rating');
    }
}
