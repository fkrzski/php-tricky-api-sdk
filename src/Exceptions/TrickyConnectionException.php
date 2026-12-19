<?php

declare(strict_types=1);

namespace Fkrzski\TrickyApiSdk\Exceptions;

use Saloon\Exceptions\Request\FatalRequestException;

final class TrickyConnectionException extends TrickyApiException
{
    /** @internal */
    public static function fromFatalRequest(FatalRequestException $exception): self
    {
        return new self(
            sprintf('Could not reach the %s endpoint: %s', ltrim($exception->getPendingRequest()->getRequest()->resolveEndpoint(), '/'), $exception->getMessage()),
            previous: $exception,
        );
    }
}
