<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class OrderPlacementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $state = storage_path('framework/circuit-catalog.json');
        if (file_exists($state)) {
            unlink($state);
        }
    }

    private function fakeHappyNeighbors(): void
    {
        Http::fake([
            '*/api/user' => Http::response(['id' => 2, 'name' => 'Mona'], 200),
            '*/api/products/20' => Http::response([
                'id' => 20, 'name' => 'Keyboard', 'price' => 1500, 'stock' => 50,
            ], 200),
            '*/api/products/20/reserve' => Http::response(['reserved' => true], 200),
            '*/api/notifications' => Http::response(['sent' => true], 201),
        ]);
    }

    public function test_order_placed_successfully(): void
    {
        $this->fakeHappyNeighbors();

        $response = $this->postJson('/api/orders', [
            'items' => [['product_id' => 20, 'quantity' => 2]],
        ], ['Authorization' => 'Bearer fake-token']);

        $response->assertCreated();
        $this->assertDatabaseHas('orders', ['user_id' => 2, 'total' => 3000]);

        Http::assertSent(fn ($request) => str_contains($request->url(), '/api/products/20/reserve'));
    }

    public function test_unknown_product_returns_404(): void
    {
        Http::fake([
            '*/api/user' => Http::response(['id' => 2, 'name' => 'Mona'], 200),
            '*/api/products/999' => Http::response(['message' => 'Not found'], 404),
        ]);

        $response = $this->postJson('/api/orders', [
            'items' => [['product_id' => 999, 'quantity' => 1]],
        ], ['Authorization' => 'Bearer fake-token']);

        $response->assertNotFound();
    }
}
