# Blackcube Demo — Slim

Demonstration application for [Blackcube CMS](https://www.blackcube.io) on Slim 4. Use as a starting point with `composer create-project`.

[![License](https://img.shields.io/badge/license-BSD--3--Clause-blue.svg)](LICENSE.md)

## What this is

A **starter** — a point of departure, not a framework to follow.

Blackcube gives you **content**: structured entities ([dcore](https://github.com/blackcubeio/dcore)) and routing that hands each public URL to your code ([ssr](https://github.com/blackcubeio/ssr)). It ships no theme and no templates.

Everything under `src/` and `templates/` — handlers, helpers, Twig templates — is just **one example** of how to render that content. **Modify it, replace it, or throw it away**: the content comes from Blackcube, every choice about how to display it is yours.

## What's included

| Handler | Route | Role |
|---|---|---|
| `LandingHandler` | `landing` | landing page |
| `PageHandler` | `page` | content page |
| `ContactHandler` | `contact` | contact page |
| `NotFoundHandler` | `not-found` | 404 error page |
| `ServerErrorHandler` | `server-error` | 5xx error page |
| `RedirectLangHandler` | `redirect-lang` | language redirect at the root (`/` -> `/fr`) |

The contact page shows its form; the form is not processed.

`NotFoundHandler` and `ServerErrorHandler` are declared with their templates; `blackcube/ssr` hands an error to such handlers
under Yii only, so an unknown url gets the error page of Slim.

## Requirements

- PHP 8.2+
- MySQL / MariaDB: the database of a Blackcube CMS, with its tables and its content
- Composer

## Installation

```bash
composer create-project blackcube/slim-starter my-project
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

This starter does not create the tables: they are the ones the migrations of `blackcube/dcore` create. The
[Yii starter](https://github.com/blackcubeio/starter) creates them and imports a sample content (`php yii.php migrate:up`,
`php yii.php app:seed`); this starter then reads the same database. The files of the content (images, icons) are read
from `data/`: copy there the content of the `data/files` directory of the Yii starter.

Start the dev server:

```bash
php -S localhost:8080 -t www www/index.php
```

## Administration

The dboard admin panel runs inside the application through `blackcube/dboard-bridge`:

```bash
composer require blackcube/dboard-bridge
```

It is then served under `/dboard`, with the configuration of the `dboard/` directory. The oauth2 keys are generated on
first use in `dboard/keys/`; to bring your own, drop `public.pem` and `private.pem` there.

## GraphQL

`POST /api/graphql` is answered by `blackcube/graphql`.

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

A handler renders CMS content. The SSR middleware resolves the handler via the Type's `handler` field: a Type with `handler: 'page'` dispatches to the class carrying `#[RoutingHandler(route: 'page')]`.

Place handler classes in `src/Handlers/`:

```php
#[RoutingHandler(route: 'page')]
class PageHandler implements RequestHandlerInterface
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
class NotFoundHandler implements RequestHandlerInterface { }

#[RoutingHandler(route: 'server-error', errorCodesRange: [500, 599])]
class ServerErrorHandler implements RequestHandlerInterface { }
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
