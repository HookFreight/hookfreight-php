<?php

declare(strict_types=1);

namespace Hookfreight\Exceptions;

class ValidationException extends APIException
{
    /** @var array<int,mixed> */
    public array $errors;

    /** @param mixed $body */
    public function __construct($body)
    {
        parent::__construct(400, $body);
        $this->errors = [];

        if (is_array($body) && isset($body['errors']) && is_array($body['errors'])) {
            $this->errors = $body['errors'];
        }
    }
}
