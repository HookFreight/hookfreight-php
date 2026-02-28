<?php

declare(strict_types=1);

namespace Hookfreight\Exceptions;

class APIException extends HookfreightException
{
    public int $status;

    /** @var mixed */
    public $body;

    /** @var string|null */
    public ?string $serverMessage;

    /** @param mixed $body */
    public function __construct(int $status, $body)
    {
        $this->status = $status;
        $this->body = $body;
        $this->serverMessage = null;

        if (is_array($body) && isset($body['message']) && is_string($body['message'])) {
            $this->serverMessage = $body['message'];
        }

        parent::__construct($this->serverMessage ?? "API request failed with status {$status}");
    }
}
