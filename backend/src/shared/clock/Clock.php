<?php

declare(strict_types=1);

namespace App\shared\clock;

use DateTimeImmutable;

interface Clock
{
    public function now(): DateTimeImmutable;
}
