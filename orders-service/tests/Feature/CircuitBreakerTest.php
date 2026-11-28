<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CircuitBreakerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->clearCircuitState();
    }

    protected function tearDown(): void
    {
        $this->clearCircuitState();
        parent::tearDown();
    }

    private function clearCircuitState(): void
    {
        $state = storage_path('framework/circuit-catalog.json');
        if (file_exists($state)) {
            unlink($state);
        }
    }

    public function test_circuit_opens_after_five_failures(): void
    {
        Http::fake(fn () => Http::response(['error' => 'boom'], 500));

        for ($i = 0; $i < 5; $i++) {
            $this->getJson('/api/demo/catalog/20')->assertStatus(502);
        }

        $response = $this->getJson('/api/demo/catalog/20');

        $response->assertStatus(503);
        $this->assertEquals('fallback', $response->json('source'));
    }
}
