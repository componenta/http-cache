<?php

declare(strict_types=1);

namespace Componenta\Http\Cache\Factory;

use Componenta\Config\ContainerValue;
use Componenta\Http\Cache\ConfigKey;
use Componenta\Http\Cache\Policy\ConfigCachePolicyProvider;
use RuntimeException;

final readonly class ConfigCachePolicyProviderFactory
{
    public function __invoke(ContainerValue $container): ConfigCachePolicyProvider
    {
        $policies = $container->config->get(ConfigKey::POLICIES, []);

        if (!is_array($policies)) {
            throw new RuntimeException(sprintf('%s config value must be an array.', ConfigKey::POLICIES));
        }

        return new ConfigCachePolicyProvider($policies);
    }
}
