<?php

declare(strict_types=1);

namespace Hookfreight\Services;

use Hookfreight\HttpClient;
use Hookfreight\Pagination;

final class EventsService
{
    private HttpClient $http;

    public function __construct(HttpClient $http)
    {
        $this->http = $http;
    }

    public function list(?array $params = null): array
    {
        return $this->unwrap($this->http->get('/events', Pagination::clamp($params, Pagination::MAX_EVENTS_LIMIT)));
    }

    public function get(string $eventId): array
    {
        return $this->unwrap($this->http->get('/events/' . $eventId));
    }

    public function listByEndpoint(string $endpointId, ?array $params = null): array
    {
        return $this->unwrap($this->http->get('/endpoints/' . $endpointId . '/events', Pagination::clamp($params, Pagination::MAX_EVENTS_LIMIT)));
    }

    public function replay(string $eventId): void
    {
        $this->http->post('/events/' . $eventId . '/replay');
    }

    private function unwrap(array|string $payload): array
    {
        if (is_array($payload) && array_key_exists('data', $payload) && is_array($payload['data'])) {
            return $payload['data'];
        }
        return is_array($payload) ? $payload : ['raw' => $payload];
    }
}
