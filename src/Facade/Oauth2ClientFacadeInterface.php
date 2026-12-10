<?php

declare(strict_types=1);

/**
 * This file is part of the Micro framework package.
 *
 * (c) Stanislau Komar <head.trackingsoft@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Micro\Plugin\OAuth2\Client\Facade;

use League\OAuth2\Client\Provider\AbstractProvider;
use Micro\Framework\Kernel\Configuration\Exception\InvalidConfigurationException;
use Micro\Plugin\OAuth2\Client\Exception\ProviderAdapterNotRegisteredException;

/**
 * @author Stanislau Komar <head.trackingsoft@gmail.com>
 */
interface Oauth2ClientFacadeInterface
{
    /**
     * @param string $providerName
     *
     * @return AbstractProvider
     *
     * @throws InvalidConfigurationException
     * @throws ProviderAdapterNotRegisteredException
     */
    public function getProvider(string $providerName): AbstractProvider;
}
