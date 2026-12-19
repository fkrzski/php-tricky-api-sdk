<?php

declare(strict_types=1);

namespace Fkrzski\TrickyApiSdk\Enums;

enum Gender: string
{
    case Male = 'male';
    case Female = 'female';
    case Multiple = 'multiple';
    case NotHuman = 'nothuman';
}
