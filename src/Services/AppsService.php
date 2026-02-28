<?php

declare(strict_types=1);

namespace Hookfreight\Services;

use Hookfreight\HttpClient;
use Hookfreight\Pagination;

final class AppsService
{
    private HttpClient $http;

    public function __construct(HttpClient $http)
    {
        $this->http = $http;
    }

    public function list(?array $params = null): array
    {
        return $this->unwrap($this->http->get('/apps', Pagination::clamp($params, Pagination::MAX_APPS_LIMIT)));
    }

    public function create(array $params): array
    {
        return $this->unwrap($this->http->post('/apps', $params));
    }

    public function get(string $appId): array
    {
        return $this->unwrap($this->http->get('/apps/' . $appId));
    }

    public function update(string $appId, array $params): array
    {
        return $this->unwrap($this->http->put('/apps/' . $appId, $params));
    }

    public function delete(string $appId): array
    {
        return $this->unwrap($this->http->delete('/apps/' . $appId));
    }

    private function unwrap(array|string $payload): array
    {
        if (is_array($payload) && array_key_exists('data', $payload) && is_array($payload['data'])) {
            return $payload['data'];
        }
        return is_array($payload) ? $payload : ['raw' => $payload];
    }
}
