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
            $container->get(ConfigCachePolicyProvider::class),
            $container->get(AttributeCachePolicyProvider::class),
        ]);
    }
}
