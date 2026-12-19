<?php

declare(strict_types=1);

namespace Fkrzski\TrickyApiSdk\Enums;

enum Role: string
{
    case Killer = 'killer';
    case Survivor = 'survivor';
}
