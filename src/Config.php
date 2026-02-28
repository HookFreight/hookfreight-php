<?php

declare(strict_types=1);

namespace HookFreight;

final class Config
{
    public ?string $apiKey;
    public string $baseUrl;
    public int $timeoutMs;

    public function __construct(
        ?string $apiKey = null,
        string $baseUrl = 'https://api.hookfreight.com/v1',
        int $timeoutMs = 30000
    ) {
        $this->apiKey = $apiKey;
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->timeoutMs = $timeoutMs;
    }
}
