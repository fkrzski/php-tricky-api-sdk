<?php

declare(strict_types=1);

namespace Fkrzski\TrickyApiSdk\Enums;

enum Difficulty: string
{
    case None = 'none';
    case Easy = 'easy';
    case Intermediate = 'intermediate';
    case Hard = 'hard';
    case VeryHard = 'veryhard';
}
