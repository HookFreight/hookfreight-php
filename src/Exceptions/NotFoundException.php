<?php

declare(strict_types=1);

namespace Hookfreight\Exceptions;

class NotFoundException extends APIException
{
    /** @param mixed $body */
    public function __construct($body)
    {
        parent::__construct(404, $body);
    }
}
