<?php

namespace App\Libraries;

use RuntimeException;

class SpotifyApiException extends RuntimeException
{
    private int $httpStatus;
    private ?string $retryAfter;

    public function __construct(
        string $message,
        int $httpStatus,
        ?string $retryAfter = null
    ) {
        parent::__construct($message);

        $this->httpStatus = $httpStatus;
        $this->retryAfter = $retryAfter;
    }

    public function getHttpStatus(): int
    {
        return $this->httpStatus;
    }

    public function getRetryAfter(): ?string
    {
        return $this->retryAfter;
    }
}
