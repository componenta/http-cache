<?php

declare(strict_types=1);

namespace Componenta\Http\Cache\Factory;

use Componenta\Config\ContainerValue;
use Componenta\Http\Cache\Policy\AttributeCachePolicyProvider;
use Componenta\Http\Cache\Policy\CompositeCachePolicyProvider;
use Componenta\Http\Cache\Policy\ConfigCachePolicyProvider;

final readonly class CompositeCachePolicyProviderFactory
{
    public function __invoke(ContainerValue $container): CompositeCachePolicyProvider
    {
        return new CompositeCachePolicyProvider([
            $container->service(ConfigCachePolicyProvider::class),
            $container->service(AttributeCachePolicyProvider::class),
        ]);
    }
}
