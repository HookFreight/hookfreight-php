<?php

declare(strict_types=1);

namespace Hookfreight\Services;

use Hookfreight\HttpClient;
use Hookfreight\Pagination;

final class EndpointsService
{
    private HttpClient $http;

    public function __construct(HttpClient $http)
    {
        $this->http = $http;
    }

    public function list(string $appId, ?array $params = null): array
    {
        return $this->unwrap($this->http->get('/apps/' . $appId . '/endpoints', Pagination::clamp($params, Pagination::MAX_ENDPOINTS_LIMIT)));
    }

    public function create(array $params): array
    {
        return $this->unwrap($this->http->post('/endpoints', $params));
    }

    public function get(string $endpointId): array
    {
        return $this->unwrap($this->http->get('/endpoints/' . $endpointId));
    }

    public function update(string $endpointId, array $params): array
    {
        return $this->unwrap($this->http->put('/endpoints/' . $endpointId, $params));
    }

    public function delete(string $endpointId): array
    {
        return $this->unwrap($this->http->delete('/endpoints/' . $endpointId));
    }

    private function unwrap(array|string $payload): array
    {
        if (is_array($payload) && array_key_exists('data', $payload) && is_array($payload['data'])) {
            return $payload['data'];
        }
        return is_array($payload) ? $payload : ['raw' => $payload];
    }
}
