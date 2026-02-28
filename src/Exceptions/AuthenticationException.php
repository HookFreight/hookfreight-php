<?php

declare(strict_types=1);

namespace Hookfreight\Exceptions;

class AuthenticationException extends APIException
{
    /** @param mixed $body */
    public function __construct($body)
    {
        parent::__construct(401, $body);
    }
}
