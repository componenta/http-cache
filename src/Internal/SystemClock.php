<?php

declare(strict_types=1);

namespace Componenta\Http\Cache\Internal;

use Componenta\Clock\Clock;
use DateTimeImmutable;
use Psr\Clock\ClockInterface;

/** @internal Compatibility adapter; new code uses Componenta Clock directly. */
final readonly class SystemClock implements ClockInterface
{
    private Clock $clock;

    public function __construct()
    {
        $this->clock = new Clock();
    }

    public function now(): DateTimeImmutable
    {
        return $this->clock->now();
    }
}
