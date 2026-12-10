
# Micro Framework Oauth2 client plugin

Micro Framework: OAuth2 client based on "league/oauth2-client"
## Installation

Install plugin with composer

```bash
$ composer require micro/plugin-oauth2-client
```

And install a specific provider(s).

Available providers:
[micro/plugin-oauth2-client-keycloak](https://github.com/Micro-PHP/plugin-oauth2-keycloak)

On Micro 1.6, add the plugins to the list in etc/plugins.php.

```php

$pluginsCommon = [
    //....OTHER PLUGINS ....
    Micro\Plugin\OAuth2\Client\OAuth2ClientPlugin::class,
    Micro\Plugin\OAuth2\Client\Keycloak\OAuth2KeycloakProviderPlugin::class,
];

```
Configure your oauth2 providers

The adapter configuration template usually looks like this `MICRO_OAUTH2_<PROVIDER_NAME>_<PROVIDER_SETTING>`

Default  adapter name "default"


```dotenv
MICRO_OAUTH2_DEFAULT_TYPE=keycloak
MICRO_OAUTH2_DEFAULT_CLIENT_ID=<my-client-id>
MICRO_OAUTH2_DEFAULT_CLIENT_SECRET=<client-secret-key>
MICRO_OAUTH2_DEFAULT_CLIENT_URL_AUTHORIZATION=<auth url>
MICRO_OAUTH2_DEFAULT_CLIENT_URL_REDIRECT=<redirect url>
```


## Подключение к Micro 1.7

Вызовите `OAuth2ClientBootstrap::register()` до `run()`. Метод загружает клиент и перечисленные адаптеры в контейнер ядра и применяет конфигурацию по исходным классам плагинов. Этап регистрации заменяет вызов загрузчиков конфигурации и зависимостей для этих плагинов при запуске ядра. Подготовьте каталог `var/proxy` для прокси ядра.

```php
use Micro\Framework\Kernel\AppModeEnum;
use Micro\Framework\Kernel\Configuration\DefaultApplicationConfiguration;
use Micro\Framework\Kernel\Kernel;
use Micro\Plugin\OAuth2\Client\Keycloak\OAuth2KeycloakProviderPlugin;
use Micro\Plugin\OAuth2\Client\OAuth2ClientBootstrap;

$kernel = new Kernel([], [], AppModeEnum::PROD);
OAuth2ClientBootstrap::register($kernel, new DefaultApplicationConfiguration($settings), [
    OAuth2KeycloakProviderPlugin::class,
]);
$kernel->run();
$container = $kernel->container();
```

Передайте в `$settings` параметры провайдера из примера выше. Если приложение уже создало `DependencyProviderBootLoader` для этого контейнера, передайте его четвёртым аргументом. Ядро 1.7.0 создаёт прокси путём наследования, поэтому класс адаптера должен допускать наследование. Клиент выбирает адаптер по типу и кэширует экземпляр провайдера по имени.

## Usage/Examples

Index document

```php

use Micro\Plugin\OAuth2\Client\Facade\Oauth2ClientFacadeInterface;

/** Unauthorized user */ 
$client = $container->get(Oauth2ClientFacadeInterface::class);
$provider = $client->getProvider('default');

$url = $provider->getAuthorizationUrl();


/*** Response from the authorization server with a code */
$accessToken    = $provider->getAccessToken('authorization_code', [
    'code'  => $_GET['code'],
]);

$owner = $provider->getResourceOwner($accessToken);

$id = $owner->getId();
$ownerData = $owner->toArray(); //Associated data with the user.

```


## Support

For support, email head.trackingsoft@gmail.com.


## Authors

- [@stanislau_komar](https://www.github.com/asisyas)


## License

[MIT](LICENSE)

