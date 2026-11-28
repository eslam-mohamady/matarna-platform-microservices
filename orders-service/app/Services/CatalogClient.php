<?php

namespace App\Services;

use App\Exceptions\CircuitOpenException;
use App\Support\CircuitBreaker;
use Illuminate\Support\Facades\Http;

class CatalogClient
{
    private string $baseUrl;
    private CircuitBreaker $breaker;

    public function __construct()
    {
        $this->baseUrl = config('services.catalog.url');
        $this->breaker = new CircuitBreaker('catalog');
    }

    private function correlationHeaders(): array
    {
        return ['X-Correlation-ID' => app()->bound('correlation_id') ? app('correlation_id') : ''];
    }

    public function getProduct(int $id): ?array
    {
        if ($this->breaker->isOpen()) {
            throw new CircuitOpenException('catalog circuit is open');
        }

        try {
            $response = Http::timeout(2)->withHeaders($this->correlationHeaders())->get("{$this->baseUrl}/api/products/{$id}");
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            $this->breaker->recordFailure();
            throw $e;
        }

        if ($response->serverError()) {
            $this->breaker->recordFailure();
            $response->throw();
        }

        $this->breaker->recordSuccess();

        if ($response->notFound()) {
            return null;
        }

        return $response->json();
    }

    public function reserve(int $id, int $quantity): bool
    {
        $response = Http::withHeaders($this->correlationHeaders())->post("{$this->baseUrl}/api/products/{$id}/reserve", [
            'quantity' => $quantity,
        ]);

        return $response->successful();
    }

    public function restore(int $id, int $quantity): void
    {
        Http::withHeaders($this->correlationHeaders())->post("{$this->baseUrl}/api/products/{$id}/restore", [
            'quantity' => $quantity,
        ]);
    }
}
