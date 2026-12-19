<?php

declare(strict_types=1);

namespace Fkrzski\TrickyApiSdk\Enums;

enum Rarity: string
{
    case None = 'none';
    case Common = 'common';
    case Uncommon = 'uncommon';
    case Rare = 'rare';
    case VeryRare = 'veryrare';
    case Visceral = 'visceral';
}
