<?php

declare(strict_types=1);

namespace Hookfreight\Services;

use Hookfreight\HttpClient;
use Hookfreight\Pagination;

final class DeliveriesService
{
    private HttpClient $http;

    public function __construct(HttpClient $http)
    {
        $this->http = $http;
    }

    public function list(?array $params = null): array
    {
        return $this->unwrap($this->http->get('/deliveries', Pagination::clamp($params, Pagination::MAX_DELIVERIES_LIMIT)));
    }

    public function listByEvent(string $eventId, ?array $params = null): array
    {
        return $this->unwrap($this->http->get('/events/' . $eventId . '/deliveries', Pagination::clamp($params, Pagination::MAX_DELIVERIES_LIMIT)));
    }

    public function retry(string $deliveryId): void
    {
        $this->http->post('/deliveries/' . $deliveryId . '/retry');
    }

    public function queueStats(): array
    {
        return $this->unwrap($this->http->get('/deliveries/queue/stats'));
    }

    private function unwrap(array|string $payload): array
    {
        if (is_array($payload) && array_key_exists('data', $payload) && is_array($payload['data'])) {
            return $payload['data'];
        }
        return is_array($payload) ? $payload : ['raw' => $payload];
    }
}
