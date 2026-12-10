<?php

declare(strict_types=1);

use Micro\Component\DependencyInjection\Container;
use Micro\Framework\Kernel\AppModeEnum;
use Micro\Framework\Kernel\Boot\ConfigurationProviderBootLoader;
use Micro\Framework\Kernel\Boot\DependencyProviderBootLoader;
use Micro\Framework\Kernel\Configuration\DefaultApplicationConfiguration;
use Micro\Framework\Kernel\Kernel;
use Micro\Framework\Kernel\KernelInterface;
use Micro\Plugin\OAuth2\Client\OAuth2ClientBootstrap;
use Micro\Plugin\OAuth2\Client\OAuth2ClientPlugin;
use Micro\Plugin\OAuth2\Client\Tests\Fixture\ExampleProviderPlugin;

require_once __DIR__ . '/ExampleProviderPlugin.php';

$settings = [
    'MICRO_OAUTH2_PRIMARY_TYPE' => 'eXample',
    'MICRO_OAUTH2_SECONDARY_TYPE' => 'EXAMPLE',
    'MICRO_OAUTH2_MISSING_TYPE' => 'unregistered',
    'MICRO_OAUTH2_INVALID_TYPE' => ['Example'],
];

if (enum_exists(AppModeEnum::class)) {
    $file = tempnam(sys_get_temp_dir(), 'micro-oauth2-');
    try {
        $kernel = new Kernel([], [], AppModeEnum::TEST, 'OAuth2Test' . bin2hex(random_bytes(8)), $file);
        OAuth2ClientBootstrap::register(
            $kernel,
            new DefaultApplicationConfiguration($settings),
            [ExampleProviderPlugin::class],
            new DependencyProviderBootLoader($kernel->container()),
        );
        $kernel->run();

        return $kernel;
    } finally {
        unlink($file);
    }
}

$container = new Container();
$kernel = new Kernel([OAuth2ClientPlugin::class, ExampleProviderPlugin::class], [
    new ConfigurationProviderBootLoader($settings),
    new DependencyProviderBootLoader($container),
], $container);
$container->register(KernelInterface::class, static fn () => $kernel);
$kernel->run();

return $kernel;
