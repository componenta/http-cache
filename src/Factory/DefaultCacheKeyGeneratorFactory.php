<?php

declare(strict_types=1);

namespace Componenta\Http\Cache\Factory;

use Componenta\Config\ContainerValue;
use Componenta\Http\Cache\ConfigKey;
use Componenta\Http\Cache\Invalidation\TagVersionStoreInterface;
use Componenta\Http\Cache\Key\DefaultCacheKeyGenerator;

final readonly class DefaultCacheKeyGeneratorFactory
{
    public function __invoke(ContainerValue $container): DefaultCacheKeyGenerator
    {
        return new DefaultCacheKeyGenerator(
            tags: $container->service(TagVersionStoreInterface::class),
            prefix: $container->config->string(ConfigKey::KEY_PREFIX, 'http-cache'),
        );
    }
}
