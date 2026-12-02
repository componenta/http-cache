<?php

declare(strict_types=1);

namespace Componenta\Http\Cache\Internal;

use Psr\Http\Message\StreamInterface;
use Throwable;

/** @internal */
final class BodySnapshot
{
    public static function read(StreamInterface $body, int $maxBytes): ?string
    {
        if (!$body->isReadable() || !$body->isSeekable() || $maxBytes < 0) {
            return null;
        }

        $size = $body->getSize();
        if ($size !== null && ($size < 0 || $size > $maxBytes)) {
            return null;
        }

        $position = $body->tell();
        $contents = '';
        $readFailure = null;

        try {
            $body->rewind();
            do {
                $remaining = $maxBytes - strlen($contents);
                $requested = $remaining < 8192 ? $remaining + 1 : 8192;
                $chunk = $body->read($requested);
                $eof = $body->eof();
                if ($chunk === '' && !$eof) {
                    return null;
                }
                if (strlen($chunk) > min($remaining, $requested)) {
                    return null;
                }
                $contents .= $chunk;
            } while (!$eof);

            return $size !== null && strlen($contents) !== $size ? null : $contents;
        } catch (Throwable $readFailure) {
            throw $readFailure;
        } finally {
            try {
                $body->seek($position);
            } catch (Throwable $restoreFailure) {
                if ($readFailure === null) {
                    throw $restoreFailure;
                }
            }
        }
    }

    private function __construct() {}
}
