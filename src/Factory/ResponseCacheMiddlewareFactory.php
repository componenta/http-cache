<?php

declare(strict_types=1);

namespace Componenta\Http\Cache\Factory;

use Componenta\Config\ContainerValue;
use Componenta\Http\Cache\ConfigKey;
use Componenta\Clock\Clock;
use Componenta\Http\Cache\Invalidation\CacheInvalidatorInterface;
use Componenta\Http\Cache\Key\CacheKeyGeneratorInterface;
use Componenta\Http\Cache\Middleware\ResponseCacheMiddleware;
use Componenta\Http\Cache\Policy\CachePolicyProviderInterface;
use Componenta\Http\Cache\Store\ResponseCacheStoreInterface;
use Psr\Clock\ClockInterface;
use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Log\LoggerInterface;
use RuntimeException;

final readonly class ResponseCacheMiddlewareFactory
{
    private const int DEFAULT_MAX_ENTRY_BYTES = 8_388_608;

    public function __invoke(ContainerValue $container): ResponseCacheMiddleware
    {
        $config = $container->config;
        $maxEntryBytes = $config->get(ConfigKey::MAX_ENTRY_BYTES, self::DEFAULT_MAX_ENTRY_BYTES);

        if (!is_int($maxEntryBytes) || $maxEntryBytes <= 0) {
            throw new RuntimeException(sprintf('%s config value must be a positive integer.', ConfigKey::MAX_ENTRY_BYTES));
        }

        return new ResponseCacheMiddleware(
            policies: $container->service(CachePolicyProviderInterface::class),
            keys: $container->service(CacheKeyGeneratorInterface::class),
            store: $container->service(ResponseCacheStoreInterface::class),
            invalidator: $container->service(CacheInvalidatorInterface::class),
            responseFactory: $container->service(ResponseFactoryInterface::class),
            streamFactory: $container->service(StreamFactoryInterface::class),
            debugHeader: $config->bool(ConfigKey::DEBUG_HEADER, false),
            maxEntryBytes: $maxEntryBytes,
            logger: $container->findService(LoggerInterface::class),
            clock: $container->findService(ClockInterface::class) ?? new Clock(),
        );
    }
}
