<?php

declare(strict_types=1);

namespace Componenta\Http\Cache\Protocol;

final class HeaderList
{
    /**
     * @param array<string> $values
     * @return list<string>
     */
    public static function split(array $values): array
    {
        $parts = [];

        foreach ($values as $value) {
            $length = strlen($value);
            $start = 0;

            if (!str_contains($value, '"')) {
                while (($comma = strpos($value, ',', $start)) !== false) {
                    if ($comma !== $start) {
                        self::append($parts, substr($value, $start, $comma - $start));
                    }
                    $start = $comma + 1;
                }
            } else {
                $quoted = false;
                $escaped = false;

                for ($index = 0; $index < $length; $index++) {
                    $character = $value[$index];

                    if ($escaped) {
                        $escaped = false;
                    } elseif ($quoted && $character === '\\') {
                        $escaped = true;
                    } elseif ($character === '"') {
                        $quoted = !$quoted;
                    } elseif ($character === ',' && !$quoted) {
                        self::append($parts, substr($value, $start, $index - $start));
                        $start = $index + 1;
                    }
                }
            }

            self::append($parts, $start === 0 ? $value : substr($value, $start));
        }

        return $parts;
    }

    /**
     * @param list<string> $parts
     */
    private static function append(array &$parts, string $value): void
    {
        $value = trim($value);

        if ($value !== '') {
            $parts[] = $value;
        }
    }

    private function __construct() {}
}
