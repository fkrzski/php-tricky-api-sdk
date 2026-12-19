<?php

declare(strict_types=1);

namespace Fkrzski\TrickyApiSdk\Exceptions;

use RuntimeException;
use Saloon\Exceptions\Request\RequestException;
use Saloon\Http\Response;
use Throwable;

class TrickyApiException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly ?Response $response = null,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, $response?->status() ?? 0, $previous);
    }

    /** @internal */
    public static function fromRequestException(RequestException $exception): self
    {
        return new self(
            sprintf('The %s endpoint answered with HTTP %d.', ltrim($exception->getPendingRequest()->getRequest()->resolveEndpoint(), '/'), $exception->getStatus()),
            $exception->getResponse(),
            $exception,
        );
    }
}
