<?php

declare(strict_types=1);

use Blackcube\DemoSlim\App;
use Blackcube\Ssr\Interfaces\RouteProviderInterface;
use Blackcube\Ssr\Interfaces\SsrRoutingMiddlewareInterface;
use Blackcube\Ssr\Services\HandlerRegistry;
use Blackcube\Ssr\SlimSsrRoutingMiddleware;
use Blackcube\FileProvider\FileProvider;
use Blackcube\FileProvider\CacheFile;
use Psr\Container\ContainerInterface;
use Psr\Http\Message\ResponseFactoryInterface;
use Slim\Views\Twig;
use Yiisoft\Db\Cache\SchemaCache;
use Yiisoft\Db\Connection\ConnectionInterface;
use Yiisoft\Db\Mysql\Connection;
use Yiisoft\Db\Mysql\Driver;

use function DI\autowire;
use function DI\create;
use function DI\get;

$appEnvironment = App::env();

// Blackcube base definitions
$blackcube = require dirname(__DIR__) . '/vendor/blackcube/ssr/config/slim/definitions.php';

// App-specific overrides
$app = [
    // PSR-17 factories
    ResponseFactoryInterface::class => autowire(\Slim\Psr7\Factory\ResponseFactory::class),
    \Psr\Http\Message\StreamFactoryInterface::class => autowire(\Slim\Psr7\Factory\StreamFactory::class),
    \Psr\Http\Message\UriFactoryInterface::class => autowire(\Slim\Psr7\Factory\UriFactory::class),
    \Psr\Http\Message\ServerRequestFactoryInterface::class => autowire(\Slim\Psr7\Factory\ServerRequestFactory::class),

    // Database
    Driver::class => create()
        ->constructor(
            $appEnvironment->getDbDsn(),
            $appEnvironment->getDbUser(),
            $appEnvironment->getDbPassword(),
        )
        ->method('charset', 'UTF8MB4'),
    SchemaCache::class => autowire()
        ->constructorParameter('psrCache', get(\Yiisoft\Cache\ArrayCache::class)),
    ConnectionInterface::class => autowire(Connection::class)
        ->constructorParameter('driver', get(Driver::class))
        ->constructorParameter('schemaCache', get(SchemaCache::class)),

    // Handler registry
    RouteProviderInterface::class => autowire(HandlerRegistry::class)
        ->constructorParameter('scanAttributes', true)
        ->constructorParameter('scanAliases', [dirname(__DIR__) . '/src/Handlers']),

    // SSR middleware
    SsrRoutingMiddlewareInterface::class => function (ContainerInterface $c) {
        return $c->get(SlimSsrRoutingMiddleware::class)
            ->withExcludedPrefixes('api/')
            ->withXeo()
            ->withMdAlternate();
    },

    // FileProvider
    FileProvider::class => autowire()
        ->constructorParameter('filesystems', [
            '@blfs' => ['type' => 'local', 'path' => dirname(__DIR__) . '/data'],
            '@bltmp' => ['type' => 'local', 'path' => dirname(__DIR__) . '/runtime/tmp'],
        ])
        ->constructorParameter('defaultAlias', '@blfs'),

    // CacheFile
    CacheFile::class => autowire()
        ->constructorParameter('cachePath', dirname(__DIR__) . '/www/assets')
        ->constructorParameter('cacheUrl', '/assets'),

    // Twig
    Twig::class => function () {
        $twig = Twig::create(dirname(__DIR__) . '/templates');
        $twig->getEnvironment()->addExtension(new \Blackcube\DemoSlim\Twig\BlackcubeExtension());
        return $twig;
    },
];

return array_merge($blackcube, $app);
