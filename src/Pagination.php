<?php

declare(strict_types=1);

namespace HookFreight;

final class Pagination
{
    public const MAX_APPS_LIMIT = 1000;
    public const MAX_ENDPOINTS_LIMIT = 1000;
    public const MAX_EVENTS_LIMIT = 50;
    public const MAX_DELIVERIES_LIMIT = 1000;

    private function __construct()
    {
    }

    /**
     * @param array<string,mixed>|null $params
     * @return array<string,mixed>|null
     */
    public static function clamp(?array $params, int $maxLimit): ?array
    {
        if ($params === null) {
            return null;
        }

        if (array_key_exists('limit', $params) && is_numeric($params['limit'])) {
            $limit = (int) $params['limit'];
            if ($limit < 1) {
                $limit = 1;
            }
            if ($limit > $maxLimit) {
                $limit = $maxLimit;
            }
            $params['limit'] = $limit;
        }

        if (array_key_exists('offset', $params) && is_numeric($params['offset'])) {
            $offset = (int) $params['offset'];
            if ($offset < 0) {
                $offset = 0;
            }
            $params['offset'] = $offset;
        }

        return $params;
    }
}
