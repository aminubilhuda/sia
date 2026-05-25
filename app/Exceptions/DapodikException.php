<?php

namespace App\Exceptions;

use Exception;

class DapodikException extends Exception
{
    public function __construct(
        string $message = '',
        protected ?string $entity = null,
        protected ?string $identifier = null,
        int $code = 0,
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, $code, $previous);
    }

    public function getEntity(): ?string
    {
        return $this->entity;
    }

    public function getIdentifier(): ?string
    {
        return $this->identifier;
    }
}
