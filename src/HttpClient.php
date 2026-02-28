<?php

declare(strict_types=1);

namespace HookFreight;

use HookFreight\Exceptions\APIException;
use HookFreight\Exceptions\AuthenticationException;
use HookFreight\Exceptions\ConnectionException;
use HookFreight\Exceptions\NotFoundException;
use HookFreight\Exceptions\PermissionException;
use HookFreight\Exceptions\ValidationException;

final class HttpClient
{
    private const SDK_VERSION = '0.1.0';

    private Config $config;

    public function __construct(Config $config)
    {
        $this->config = $config;
    }

    /** @param array<string,mixed>|null $query */
    public function get(string $path, ?array $query = null): array|string
    {
        return $this->request('GET', $path, null, $query);
    }

    /** @param array<string,mixed>|null $body */
    public function post(string $path, ?array $body = null): array|string
    {
        return $this->request('POST', $path, $body, null);
    }

    /** @param array<string,mixed>|null $body */
    public function put(string $path, ?array $body = null): array|string
    {
        return $this->request('PUT', $path, $body, null);
    }

    public function delete(string $path): array|string
    {
        return $this->request('DELETE', $path, null, null);
    }

    /**
     * @param array<string,mixed>|null $body
     * @param array<string,mixed>|null $query
     * @return array<string,mixed>|string
     */
    public function request(string $method, string $path, ?array $body, ?array $query)
    {
        $url = $this->config->baseUrl . '/' . ltrim($path, '/');
        if ($query !== null) {
            $clean = [];
            foreach ($query as $key => $value) {
                if ($value !== null) {
                    $clean[$key] = (string) $value;
                }
            }
            if ($clean !== []) {
                $url .= '?' . http_build_query($clean);
            }
        }

        $ch = curl_init($url);
        if ($ch === false) {
            throw new ConnectionException('Failed to initialize cURL');
        }

        $headers = [
            'Content-Type: application/json',
            'User-Agent: hookfreight-php/' . self::SDK_VERSION,
        ];

        if ($this->config->apiKey !== null && $this->config->apiKey !== '') {
            $headers[] = 'Authorization: Bearer ' . $this->config->apiKey;
        }

        $payload = null;
        if ($body !== null) {
            $payload = json_encode($body, JSON_THROW_ON_ERROR);
        }

        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT_MS => $this->config->timeoutMs,
            CURLOPT_CONNECTTIMEOUT_MS => $this->config->timeoutMs,
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HEADER => true,
        ]);

        $raw = curl_exec($ch);
        if ($raw === false) {
            $message = curl_error($ch);
            curl_close($ch);
            throw new ConnectionException($message !== '' ? $message : 'Network request failed');
        }

        $status = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        $contentType = (string) curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
        curl_close($ch);

        $bodyText = substr($raw, $headerSize);
        $decoded = $this->decodeBody($bodyText, $contentType);

        if ($status < 200 || $status >= 300) {
            throw $this->buildError($status, $decoded);
        }

        return $decoded;
    }

    /** @return array<string,mixed>|string */
    private function decodeBody(string $body, string $contentType)
    {
        if ($body === '') {
            return [];
        }

        if (str_contains(strtolower($contentType), 'application/json')) {
            $decoded = json_decode($body, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return $decoded;
            }
        }

        return $body;
    }

    /** @param mixed $body */
    private function buildError(int $status, $body): APIException
    {
        return match ($status) {
            400 => new ValidationException($body),
            401 => new AuthenticationException($body),
            403 => new PermissionException($body),
            404 => new NotFoundException($body),
            default => new APIException($status, $body),
        };
    }
}
