<?php

declare(strict_types=1);

namespace HookFreight\Exceptions;

class PermissionException extends APIException
{
    /** @param mixed $body */
    public function __construct($body)
    {
        parent::__construct(403, $body);
    }
}
