<?php

declare(strict_types=1);

use Blackcube\DemoSlim\App;
use Blackcube\Dcore\Interfaces\JsonLdBuilderInterface;
use Blackcube\Dcore\Services\JsonLdBuilder;
use Blackcube\FileProvider\CacheFile;
use Blackcube\FileProvider\FileProvider;
use Blackcube\FileProvider\Interfaces\FileProviderInterface;
use Blackcube\Ssr\Interfaces\RouteProviderInterface;
use Blackcube\Ssr\Interfaces\SsrRoutingMiddlewareInterface;
use Blackcube\Ssr\Services\HandlerRegistry;
use Blackcube\Ssr\SlimSsrRoutingMiddleware;
use Psr\Container\ContainerInterface;
use Psr\Http\Message\ResponseFactoryInterface;
use Slim\Views\Twig;
use Yiisoft\Aliases\Aliases;
use Yiisoft\Cache\ArrayCache;
use Yiisoft\Cache\Cache;
use Yiisoft\Cache\CacheInterface;
use Yiisoft\Db\Cache\SchemaCache;
use Yiisoft\Db\Connection\ConnectionInterface;
use Yiisoft\Db\Mysql\Connection;
use Yiisoft\Db\Mysql\Driver;
use Yiisoft\Injector\Injector;

return [
    // PSR-17 factories
    ResponseFactoryInterface::class => function () {
        return new \Slim\Psr7\Factory\ResponseFactory();
    },
    \Psr\Http\Message\StreamFactoryInterface::class => function () {
        return new \Slim\Psr7\Factory\StreamFactory();
    },
    \Psr\Http\Message\UriFactoryInterface::class => function () {
        return new \Slim\Psr7\Factory\UriFactory();
    },
    \Psr\Http\Message\ServerRequestFactoryInterface::class => function () {
        return new \Slim\Psr7\Factory\ServerRequestFactory();
    },

    // Aliases
    Aliases::class => function () {
        return new Aliases([
            '@root' => dirname(__DIR__),
            '@src' => '@root/src',
            '@handlers' => '@src/Handlers',
            '@public' => '@root/www',
            '@assets' => '@public/assets',
            '@assetsUrl' => '/assets',
            '@runtime' => '@root/runtime',
        ]);
    },

    // Database
    ConnectionInterface::class => function () {
        $dsn = sprintf(
            '%s:host=%s;dbname=%s;port=%d',
            App::env()->getDbDriver(),
            App::env()->getDbHost(),
            App::env()->getDbDatabase(),
            App::env()->getDbPort(),
        );

        $pdoDriver = new Driver($dsn, App::env()->getDbUser(), App::env()->getDbPassword());
        $pdoDriver->charset('UTF8MB4');

        return new Connection($pdoDriver, new SchemaCache(new ArrayCache()));
    },

    // Cache
    CacheInterface::class => function () {
        return new Cache(new ArrayCache());
    },

    // Injector (for handler dispatch)
    Injector::class => function (ContainerInterface $c) {
        return new Injector($c);
    },

    // JSON-LD builder
    JsonLdBuilderInterface::class => function () {
        return new JsonLdBuilder();
    },

    // Route provider (handler registry)
    RouteProviderInterface::class => function (ContainerInterface $c) {
        return new HandlerRegistry(
            aliases: $c->get(Aliases::class),
            cache: $c->get(CacheInterface::class),
            scanAttributes: true,
            scanAliases: ['@handlers'],
        );
    },

    // SSR routing middleware
    SsrRoutingMiddlewareInterface::class => function (ContainerInterface $c) {
        return (new SlimSsrRoutingMiddleware(
            $c->get(Injector::class),
            $c->get(RouteProviderInterface::class),
            $c->get(JsonLdBuilderInterface::class),
        ))
        ->withExcludedPrefixes('api/')
        ->withXeo()
        ->withMdAlternate();
    },

    // FileProvider
    FileProvider::class => function (ContainerInterface $c) {
        return new FileProvider(
            aliases: $c->get(Aliases::class),
            filesystems: [
                '@blfs' => [
                    'type' => 'local',
                    'path' => '@root/data',
                ],
                '@bltmp' => [
                    'type' => 'local',
                    'path' => '@runtime/tmp',
                ],
            ],
            defaultAlias: '@blfs',
        );
    },

    FileProviderInterface::class => function (ContainerInterface $c) {
        return $c->get(FileProvider::class);
    },

    CacheFile::class => function (ContainerInterface $c) {
        return new CacheFile(
            fileProvider: $c->get(FileProvider::class),
            aliases: $c->get(Aliases::class),
            cachePath: '@assets',
            cacheUrl: '@assetsUrl',
        );
    },

    // Twig
    Twig::class => function () {
        $twig = Twig::create(dirname(__DIR__) . '/templates');
        $twig->getEnvironment()->addExtension(new \Blackcube\DemoSlim\Twig\BlackcubeExtension());
        return $twig;
    },
];
