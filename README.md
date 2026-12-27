# Blackcube Demo — Slim

Demonstration application for [Blackcube CMS](https://www.blackcube.io) on Slim 4. Use as a starting point with `composer create-project`.

[![License](https://img.shields.io/badge/license-BSD--3--Clause-blue.svg)](LICENSE.md)

## What this is

A **starter** — a point of departure, not a framework to follow.

Blackcube gives you **content**: structured entities ([dcore](https://github.com/blackcubeio/dcore)) and routing that
hands each public URL to your code ([ssr](https://github.com/blackcubeio/ssr)). It ships no theme and no templates.
This is not WordPress.

Everything under `src/` and `templates/` — handlers, helpers, templates — is just **one example** of how to render
that content, here to get you running. **Modify it, replace it, or throw it away** and build the site you need. There
is no required structure and no rendering model to respect: the content comes from Blackcube, every choice about how
to display it is yours.

## What's included

Example handlers, ready to adapt or replace:

| Handler               | Route           | Role                                                     |
|-----------------------|-----------------|----------------------------------------------------------|
| `LandingHandler`      | `landing`       | landing page                                             |
| `PageHandler`         | `page`          | page with a sidebar, previous/next and table of contents |
| `ContactHandler`      | `contact`       | page with the contact form, shown and not processed      |
| `NotFoundHandler`     | `not-found`     | 404 error page                                           |
| `ServerErrorHandler`  | `server-error`  | 5xx error page                                           |
| `RedirectLangHandler` | `redirect-lang` | language redirect at the root (`/` -> `/fr`)             |

Alongside them: the Twig templates (`templates`), the helpers (`src/Helpers`), the Twig extension (`src/Twig`) and
the stylesheet (`www/css/app.css`). All of it is a starting point — keep what fits, change the rest.

The pages are the ones of the [Yii starter](https://github.com/blackcubeio/starter), on the same database; the
markup and the stylesheet are this starter's.

## Related starters

This starter exists on five technologies, on the same database and the same content:

| Starter | |
|---|---|
| [Yii](https://github.com/blackcubeio/starter) | PHP, Yii3, PHP views. It creates the tables, imports the sample content and carries the admin panel |
| [Laravel](https://github.com/blackcubeio/laravel-starter) | PHP, Laravel, Blade views |
| [NestJS](https://github.com/blackcubeio/nestjs-starter) | Node.js, NestJS, Eta views |
| [Rust](https://github.com/blackcubeio/rust-starter) | Rust, axum, Sailfish templates |

## Requirements

- PHP 8.2+
- MySQL / MariaDB: the database of a Blackcube CMS, with its tables and its content
- Composer
- The files of the contents (images, icons)

## Installation

```sh
composer create-project blackcube/slim-starter my-project
cd my-project
cp .env.example .env
```

| Variable      | Role                              |
|---------------|-----------------------------------|
| `DB_DRIVER`   | Driver of the database (`mysql`)  |
| `DB_HOST`     | Host of the database              |
| `DB_PORT`     | Port of the database              |
| `DB_DATABASE` | Name of the database              |
| `DB_USER`     | User of the database              |
| `DB_PASSWORD` | Password of the database          |

This starter does not create the tables: they are the ones the migrations of `blackcube/dcore` create. The
[Yii starter](https://github.com/blackcubeio/starter) creates them and imports a sample content
(`php yii.php migrate:up`, `php yii.php app:seed`); this starter then reads the same database. The files of the
contents are read from `data/`: copy there the content of the `data/files` directory of the Yii starter.

## Build and run

```sh
php -S localhost:8080 -t www www/index.php
```

There is no front to build: the stylesheet is in the repository (`www/css/app.css`).

## Administration

The [dboard](https://github.com/blackcubeio/dboard) admin panel runs inside the application through
`blackcube/dboard-bridge`:

```sh
composer require blackcube/dboard-bridge
```

It is then served under `/dboard`, with the configuration of the `dboard/` directory. Its oauth2 keys are generated
on first use in `dboard/keys/`; to bring your own, drop `public.pem` and `private.pem` there before the first request.

## GraphQL

`POST /api/graphql` is answered by `blackcube/graphql`.

## Configuration

The CMS is mounted by `blackcube/ssr`: its PSR definitions, the container of the application, the middleware.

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

## Layout

| Path           | Content                                                                   |
|----------------|---------------------------------------------------------------------------|
| `src/Handlers` | One handler per type of page, routed by `blackcube/ssr`                   |
| `src/Helpers`  | Mapping of the blocs to the templates, navigation, language of the visitor |
| `src/Twig`     | Functions and filter of the templates                                     |
| `src/App.php`  | Environment of the application                                            |
| `templates`    | Twig templates: layout, pages, widgets, partials                          |
| `config`       | Container and bootstrap                                                   |
| `dboard`       | Configuration of the admin panel                                          |
| `www`          | Entry point, stylesheet                                                   |
| `data`         | Files of the contents                                                     |

## Writing a handler

A handler is a PSR-15 handler that answers a route of the CMS: the type of a content names the route.

```php
#[RoutingHandler(route: 'landing')]
class LandingHandler implements RequestHandlerInterface
{
    public function __construct(
        private readonly Twig $twig,
        private readonly Content|Tag $element,
    ) {}

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $locale = $this->element->getLanguageId() ?? ContentHelper::getLocale($request);
        $hero = BlocToTwig::convert($this->element);
        $blocs = BlocToTwig::convertAll($this->element->getBlocsQuery()->each());

        $response = $this->twig->render(new Response(), 'landing.twig', [
            'element' => $this->element,
            'locale' => $locale,
            'hero' => $hero,
            'blocs' => $blocs,
            // navigation, translations, SEO
        ]);

        return ContentHelper::applyLocaleCookie($response, $locale);
    }
}
```

`#[RoutingHandler]`, the injection of the element (`Content|Tag`) in the constructor and the SEO data in the
attributes of the request (`xeo`, `jsonLds`, `ogUrl`, `mdAlternateUrl`) are the contract of `blackcube/ssr`. The
handlers are the example: each one gives its template the hero, the blocs and the navigation `ContentHelper` reads.

### Error handlers

```php
#[RoutingHandler(route: 'not-found', errorCode: 404)]
class NotFoundHandler implements RequestHandlerInterface { /* … */ }

#[RoutingHandler(route: 'server-error', errorCodesRange: [500, 599])]
class ServerErrorHandler implements RequestHandlerInterface { /* … */ }
```

`NotFoundHandler` and `ServerErrorHandler` are declared with their templates; `blackcube/ssr` hands an error to such
handlers under Yii only, so an unknown url gets the error page of Slim.

## Writing a widget

A bloc has no class here: `BlocToTwig` names it by its schema, in lower case, and the page includes the template of
that name.

```php
$hero = BlocToTwig::convert($this->element);            // ['type' => 'hero', 'elastic' => [...]]
$blocs = BlocToTwig::convertAll($this->element->getBlocsQuery()->each());
```

```twig
{% for bloc in blocs %}
    {% include 'widgets/' ~ bloc.type ~ '.twig' with bloc|merge({locale: locale|default('en')}) only %}
{% endfor %}
```

Consecutive blocs of the same schema that carry the `group` flag are given together to the template of the plural
name (`features.twig`, `faqs.twig`, `images.twig`, `stats.twig`). A new bloc is a new template in
`templates/widgets`.

## Writing a template

The templates are [Twig](https://twig.symfony.com) templates. The template of a widget reads the values of its bloc
on `elastic`:

```twig
{% set ctaUrl = resolve_route(elastic.route ?? null) ?? (elastic.url ?? null) %}
<div>
{% if elastic.title is defined and elastic.title %}
    <h2>{{ elastic.title }}</h2>
{% endif %}
{% if elastic.label is defined and elastic.label %}
    <a href="{{ ctaUrl ?? '#' }}">{{ elastic.label }}</a>
{% endif %}
</div>
```

- `{{ value }}` is encoded; `{{ html|quill_clean }}` writes a rich text, cleaned by `Quill` of `blackcube/ssr`.
- `resolve_route(route)` gives the url of a link to a content; `cache_file_scale(path, width)` the url of an image
  at a width; `cache_file_svg(path, attributes)` an inline SVG.
- The template of a group reads its blocs on `elastics`.
- The pages extend `layout.twig` and include `partials/header.twig` and `partials/footer.twig`.

## Special routes

Answered by `blackcube/ssr`, no code needed:

| Route | Content-Type | Source |
|---|---|---|
| `/sitemap.xml` | `application/xml` | Active CMS slugs with sitemap metadata |
| `/robots.txt` | `text/plain` | GlobalXeo "Robots" entry |
| `/llms.txt` | `text/plain` | LlmMenu navigation tree |
| `/llms-full.txt` | `text/plain` | LlmMenu tree with full markdown content |
| `/{slug}.md` | `text/markdown` | Markdown export of any CMS page |
| Redirects | 301/302 | Slugs with a target URL |

## Stack

- [blackcube/dcore](https://github.com/blackcubeio/dcore) — data layer (entities, slugs, SEO)
- [blackcube/ssr](https://github.com/blackcubeio/ssr) — server-side routing and rendering
- [blackcube/graphql](https://github.com/blackcubeio/graphql) — GraphQL endpoint
- [slim/slim](https://github.com/slimphp/Slim) — PSR-15 micro framework
- [slim/twig-view](https://github.com/slimphp/Twig-View) — Twig template rendering
- [php-di/php-di](https://github.com/PHP-DI/PHP-DI) — dependency injection container

## License

BSD-3-Clause. See [LICENSE.md](LICENSE.md).

## Author

Philippe Gaultier <philippe@blackcube.io>
