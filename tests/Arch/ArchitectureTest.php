<?php

declare(strict_types=1);

use Fkrzski\TrickyApiSdk\Exceptions\TrickyApiException;
use Fkrzski\TrickyApiSdk\TrickyConfig;
use Fkrzski\TrickyApiSdk\TrickyConnector;
use Saloon\Http\Connector;
use Saloon\Http\Request;

arch('DTOs are final readonly classes')
    ->expect('Fkrzski\TrickyApiSdk\Dto')
    ->toBeClasses()
    ->toBeFinal()
    ->toBeReadonly();

arch('enums are backed enums')
    ->expect('Fkrzski\TrickyApiSdk\Enums')
    ->toBeEnums()
    ->toImplement(BackedEnum::class);

arch('requests are final Saloon requests')
    ->expect('Fkrzski\TrickyApiSdk\Http\Requests')
    ->toBeFinal()
    ->toExtend(Request::class)
    ->toHaveSuffix('Request');

arch('exceptions extend the SDK root exception')
    ->expect('Fkrzski\TrickyApiSdk\Exceptions')
    ->classes()
    ->toExtend(TrickyApiException::class)
    ->ignoring(TrickyApiException::class);

arch('the root exception is a runtime exception')
    ->expect(TrickyApiException::class)
    ->toExtend(RuntimeException::class);

arch('the connector is a final Saloon connector')
    ->expect(TrickyConnector::class)
    ->toBeFinal()
    ->toExtend(Connector::class);

arch('the config is a final readonly class')
    ->expect(TrickyConfig::class)
    ->toBeFinal()
    ->toBeReadonly();
