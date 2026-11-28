<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class UsersClient
{
    private string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('services.users.url');
    }

    private function correlationHeaders(): array
    {
        return ['X-Correlation-ID' => app()->bound('correlation_id') ? app('correlation_id') : ''];
    }

    public function getUser(string $token): ?array
    {
        $response = Http::withToken($token)->withHeaders($this->correlationHeaders())->get("{$this->baseUrl}/api/user");

        if ($response->unauthorized()) {
            return null;
        }

        return $response->json();
    }
}
