<?php

declare(strict_types=1);

namespace Micro\Plugin\OAuth2\Client;

use Micro\Framework\Kernel\Boot\DependencyProviderBootLoader;
use Micro\Framework\Kernel\Configuration\ApplicationConfigurationInterface;
use Micro\Framework\Kernel\Configuration\Resolver\PluginConfigurationClassResolver;
use Micro\Framework\Kernel\KernelInterface;
use Micro\Framework\Kernel\Plugin\ConfigurableInterface;
use Micro\Plugin\OAuth2\Client\Provider\OAuth2ClientProviderPluginInterface;

final class OAuth2ClientBootstrap
{
    /** @param list<class-string<OAuth2ClientProviderPluginInterface>> $providers */
    public static function register(
        KernelInterface $kernel,
        ApplicationConfigurationInterface $configuration,
        array $providers,
        ?DependencyProviderBootLoader $dependencies = null,
    ): void {
        $container = $kernel->container();
        if (!$container->has(KernelInterface::class)) {
            $container->register(KernelInterface::class, static fn () => $kernel);
        }

        $dependencies ??= new DependencyProviderBootLoader($container);
        $resolver = new PluginConfigurationClassResolver($configuration);
        foreach (array_unique([OAuth2ClientPlugin::class, ...$providers]) as $pluginClass) {
            $kernel->loadPlugin($pluginClass);
            $plugin = $container->get($pluginClass);
            if ($plugin instanceof ConfigurableInterface) {
                $plugin->setConfiguration($resolver->resolve($pluginClass));
            }
            $dependencies->boot($plugin);
        }
    }
}
