<?php

declare(strict_types=1);

use Fkrzski\TrickyApiSdk\Exceptions\TrickyApiException;

arch('php preset')->preset()->php();

arch('security preset')->preset()->security();

arch('strict preset')->preset()->strict()->ignoring(TrickyApiException::class);
