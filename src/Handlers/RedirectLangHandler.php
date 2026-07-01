<?php

declare(strict_types=1);

/**
 * RedirectLangHandler.php
 *
 * PHP Version 8.2
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\DemoSlim\Handlers;

use Blackcube\Dcore\Entities\Content;
use Blackcube\Dcore\Entities\Tag;
use Blackcube\DemoSlim\Helpers\ContentHelper;
use Blackcube\Ssr\Attributes\RoutingHandler;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Slim\Psr7\Response;

#[RoutingHandler(route: 'redirect-lang')]
final class RedirectLangHandler implements RequestHandlerInterface
{
    public function __construct(
        private readonly Content|Tag $element,
    ) {}

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $locale = ContentHelper::getLocale($request);

        $child = $this->element->relativeQuery()
            ->children()
            ->andWhere(['languageId' => $locale])
            ->one();

        if ($child === null) {
            $child = $this->element->relativeQuery()
                ->children()
                ->one();
        }

        if ($child !== null) {
            $url = ContentHelper::resolveUrl($child);
            if ($url !== null) {
                return (new Response())
                    ->withStatus(302)
                    ->withHeader('Location', $url);
            }
        }

        return (new Response())->withStatus(404);
    }
}
