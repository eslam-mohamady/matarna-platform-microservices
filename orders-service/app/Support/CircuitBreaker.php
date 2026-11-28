<?php

namespace App\Support;

class CircuitBreaker
{
    private string $stateFile;
    private int $failureThreshold = 5;
    private int $cooldownSeconds = 30;

    public function __construct(private string $name)
    {
        $this->stateFile = storage_path("framework/circuit-{$name}.json");
    }

    private function state(): array
    {
        if (! file_exists($this->stateFile)) {
            return ['failures' => 0, 'opened_at' => null];
        }

        return json_decode(file_get_contents($this->stateFile), true);
    }

    private function save(array $state): void
    {
        file_put_contents($this->stateFile, json_encode($state));
    }

    public function isOpen(): bool
    {
        $state = $this->state();

        if ($state['failures'] < $this->failureThreshold) {
            return false; // مغلق: كل حاجة شغالة
        }

        if (time() - $state['opened_at'] >= $this->cooldownSeconds) {
            return false; // نص مفتوح: نجرب طلب واحد
        }

        return true; // مفتوح: نرفض فورًا
    }

    public function recordSuccess(): void
    {
        $this->save(['failures' => 0, 'opened_at' => null]);
    }

    public function recordFailure(): void
    {
        $state = $this->state();
        $state['failures']++;

        if ($state['failures'] >= $this->failureThreshold) {
            $state['opened_at'] = time();
        }

        $this->save($state);
    }
}
