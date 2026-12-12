<?php

declare(strict_types=1);

namespace Componenta\Http\Cache\Internal;

/** @internal */
final class DeltaSeconds
{
    public static function parse(string $value): ?int
    {
        if (preg_match('/^[0-9]+$/D', $value) !== 1) {
            return null;
        }

        $normalized = ltrim($value, '0');

        if ($normalized === '') {
            return 0;
        }

        $max = (string) PHP_INT_MAX;

        if (strlen($normalized) > strlen($max)
            || (strlen($normalized) === strlen($max) && strcmp($normalized, $max) > 0)
        ) {
            return PHP_INT_MAX;
        }

        return (int) $normalized;
    }

    private function __construct() {}
}
