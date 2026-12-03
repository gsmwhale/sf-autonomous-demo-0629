<?php

declare(strict_types=1);

use App\Services\Telemetry\HealthStatusFormatter;

it('formats healthy platform diagnostics accurately', function (): void {
    $formatter = new HealthStatusFormatter();
    $result = $formatter->format([
        'database' => ['status' => 'pass', 'detail' => 'Connected to pgsql'],
        'github_webhook_secret' => ['status' => 'pass', 'detail' => 'HMAC-SHA256 active'],
    ]);

    expect($result['healthy'])->toBeTrue()
        ->and($result['passed'])->toBe(2)
        ->and($result['total'])->toBe(2)
        ->and($result['summary'])->toBe('Software Factory HEALTHY (2/2 checks passed)');
});