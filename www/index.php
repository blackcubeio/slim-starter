<?php

declare(strict_types=1);

/**
 * @copyright 2010-2027 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

use Blackcube\Graphql\Middlewares\PsrGraphqlMiddleware;
use Blackcube\Ssr\Interfaces\SsrRoutingMiddlewareInterface;
use DI\ContainerBuilder;
use Slim\Factory\AppFactory;
use Slim\Views\Twig;
use Slim\Views\TwigMiddleware;

// PHP built-in server: a file that exists under www/ is served as it is
if (PHP_SAPI === 'cli-server') {
    $requestedFile = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($requestedFile) === true) {
        return false;
    }
}

require dirname(__DIR__) . '/vendor/autoload.php';

// Build DI container
$builder = new ContainerBuilder();
$builder->addDefinitions(dirname(__DIR__) . '/config/container.php');
$container = $builder->build();

// Bootstrap static registries (Blackcube Injector + DB ConnectionProvider)
require dirname(__DIR__) . '/config/bootstrap.php';

// Create Slim app
$app = AppFactory::createFromContainer($container);

// Slim routing (innermost)
$app->addRoutingMiddleware();

// SSR middleware (runs before Slim routing — LIFO order)
$app->add($container->get(SsrRoutingMiddlewareInterface::class));

// GraphQL endpoint middleware (answers POST /api/graphql)
$app->add($container->get(PsrGraphqlMiddleware::class));

// Twig middleware
$app->add(TwigMiddleware::createFromContainer($app, Twig::class));

// Error middleware (outermost, first executed)
$app->addErrorMiddleware(true, true, true);

// Native Slim routes (non-CMS)
$app->get('/health', function ($request, $response) {
    $response->getBody()->write('OK');
    return $response;
});

// Dboard bridge — boot Yii3 sub-app for /dboard routes
if (class_exists(\Blackcube\DboardBridge\DboardBridge::class)) {
    $app->any('/dboard[/{path:.*}]', function () {
        return \Blackcube\DboardBridge\DboardBridge::handle(dirname(__DIR__), debug: true, configDirectory: 'dboard');
    });
}

$app->run();
