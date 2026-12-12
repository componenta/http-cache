<?php

declare(strict_types=1);

namespace Componenta\Http\Cache\Protocol;

use Componenta\Http\Cache\Internal\DeltaSeconds;
use Componenta\Http\HttpToken;

final readonly class CacheControl
{
    /** @var array<string, list<?string>> */
    private array $directives;

    /**
     * @param array<string> $values
     */
    public static function fromValues(array $values): self
    {
        $directives = [];
        $valid = true;

        foreach (HeaderList::split($values) as $part) {
            $segments = explode('=', $part, 2);
            $name = strtolower(trim($segments[0]));

            if (!HttpToken::isValid($name)) {
                $valid = false;
                continue;
            }

            $argument = isset($segments[1]) ? trim($segments[1]) : null;
            if ($argument !== null && (
                (!HttpToken::isValid($argument) && !self::isQuotedString($argument))
                || in_array($name, [
                    'public', 'no-store', 'no-transform', 'only-if-cached',
                    'must-revalidate', 'proxy-revalidate', 'must-understand',
                ], true)
            )) {
                $valid = false;
            }
            $directives[$name][] = $argument;
        }

        return new self($directives, $valid);
    }

    /**
     * @param array<string, list<?string>> $directives
     */
    private function __construct(array $directives, private bool $valid)
    {
        $this->directives = $directives;
    }

    public function isValid(): bool
    {
        return $this->valid;
    }

    private static function isQuotedString(string $value): bool
    {
        return preg_match('/\A"(?:[\x09\x20\x21\x23-\x5B\x5D-\x7E\x80-\xFF]|\\\\[\x09\x20-\x7E\x80-\xFF])*"\z/D', $value) === 1;
    }

    public function has(string $name): bool
    {
        return array_key_exists(strtolower($name), $this->directives);
    }

    public function integer(string $name): int|false|null
    {
        $values = $this->directives[strtolower($name)] ?? null;

        if ($values === null) {
            return null;
        }

        if (count($values) !== 1 || $values[0] === null) {
            return false;
        }

        $value = $values[0];

        if (str_starts_with($value, '"') && str_ends_with($value, '"')) {
            $value = substr($value, 1, -1);
        }

        return DeltaSeconds::parse($value) ?? false;
    }
}
