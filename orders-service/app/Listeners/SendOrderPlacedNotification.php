<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Http;

class SendOrderPlacedNotification implements ShouldQueue
{
    private function correlationId(OrderPlaced $event): string
    {
        return $event->correlationId ?? (string) \Illuminate\Support\Str::uuid();
    }

    public function handle(OrderPlaced $event): void
    {
        Http::timeout(5)->withHeaders(['X-Correlation-ID' => $this->correlationId($event)])->post(config('services.notifications.url') . '/api/notifications', [
            'user_id' => $event->order->user_id,
            'type' => 'order_placed',
            'payload' => [
                'order_id' => $event->order->id,
                'total' => $event->order->total,
            ],
        ])->throw();
    }
}
