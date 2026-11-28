<?php

namespace App\Services;

class FakeGateway
{
    public function charge(float $amount): array
    {
        // fake provider: declines any amount whose cents are .99
        $cents = (int) round($amount * 100);
        $ok = $cents % 100 !== 99;

        return [
            'status' => $ok ? 'succeeded' : 'failed',
            'ref' => $ok ? 'fake_' . bin2hex(random_bytes(6)) : null,
        ];
    }
}
