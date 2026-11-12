# Blackcube Demo — Slim

Demonstration application for [Blackcube CMS](https://www.blackcube.io) on Slim 4. Use as a starting point with `composer create-project`.

[![License](https://img.shields.io/badge/license-BSD--3--Clause-blue.svg)](LICENSE.md)

## Requirements

- PHP 8.4+
- MySQL / MariaDB
- Composer

## Installation

```bash
composer create-project blackcube/demo-slim my-project
cd my-project
cp .env.example .env
```

Edit `.env` with your database credentials:

```env
DB_DRIVER=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=myapp
DB_USER=myapp
DB_PASSWORD=myapp
```

Start the dev server:

```bash
php -S localhost:8080 -t www
```

## Stack

- [blackcube/dcore](https://github.com/blackcubeio/dcore) — data layer (entities, slugs, SEO)
- [blackcube/ssr](https://github.com/blackcubeio/ssr) — server-side routing and rendering
- [slim/slim](https://github.com/slimphp/Slim) — PSR-15 micro framework
- [slim/twig-view](https://github.com/slimphp/Twig-View) — Twig template rendering
- [php-di/php-di](https://github.com/PHP-DI/PHP-DI) — dependency injection container

## Configuration

### Container — `config/container.php`

The SSR package provides base definitions in `config/psr/definitions.php`. The app imports them and overrides app-specific values (database, handler paths, file paths, view layer):

```php
$blackcube = require dirname(__DIR__) . '/vendor/blackcube/ssr/config/psr/definitions.php';
$app = [
    ConnectionInterface::class => function () { /* DB */ },
    SsrRouteProviderInterface::class => autowire(SsrRouteProvider::class)
        ->constructorParameter('scanAliases', [dirname(__DIR__) . '/src/Handlers']),
    SsrRoutingMiddlewareInterface::class => function (ContainerInterface $c) {
        return $c->get(PsrSsrRoutingMiddleware::class)
            ->withExcludedPrefixes('api/')
            ->withXeo()
            ->withMdAlternate();
    },
    // FileProvider, CacheFile, Twig...
];
return array_merge($blackcube, $app);
```

### Bootstrap — `config/bootstrap.php`

```php
BlackcubeInjector::init($container);
ConnectionProvider::set($container->get(ConnectionInterface::class));
```

### Middleware — `www/index.php`

```php
$app->addRoutingMiddleware();
$app->add($container->get(SsrRoutingMiddlewareInterface::class));
$app->add(TwigMiddleware::createFromContainer($app, Twig::class));
$app->addErrorMiddleware(true, true, true);
```

## Handlers

A handler renders CMS content. The SSR middleware resolves the handler via the Type's `handler` field: a Type with `handler: 'article'` dispatches to the class carrying `#[RoutingHandler(route: 'article')]`.

Place handler classes in `src/Handlers/`:

```php
#[RoutingHandler(route: 'article')]
final class ArticleHandler implements RequestHandlerInterface
{
    public function __construct(
        private readonly Twig $twig,
        private readonly Content|Tag $element,
    ) {}

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        // $this->element is the Content or Tag resolved from the slug
        // Xeo data via $request->getAttribute('xeo'), 'jsonLds', 'ogUrl', 'mdAlternateUrl'
    }
}
```

The CMS entity and DI services are injected in the constructor. The request is passed to `handle()`. Xeo data is available as PSR-7 request attributes.

### Error handlers

```php
#[RoutingHandler(route: 'not-found', errorCode: 404)]
final class NotFoundHandler implements RequestHandlerInterface { }

#[RoutingHandler(route: 'server-error', errorCodesRange: [500, 599])]
final class ServerErrorHandler implements RequestHandlerInterface { }
```

## Special routes

Handled automatically by the SSR package — no code needed:

| Route | Content-Type | Source |
|---|---|---|
| `/sitemap.xml` | `application/xml` | Active CMS slugs with sitemap metadata |
| `/robots.txt` | `text/plain` | GlobalXeo "Robots" entry |
| `/llms.txt` | `text/plain` | LlmMenu navigation tree |
| `/llms-full.txt` | `text/plain` | LlmMenu tree with full markdown content |
| `/{slug}.md` | `text/markdown` | Markdown export of any CMS page |
| Redirects | 301/302 | Slugs with a target URL |

## License

BSD-3-Clause. See [LICENSE.md](LICENSE.md).

## Author

Philippe Gaultier <philippe@blackcube.io>
