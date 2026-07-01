<?php

declare(strict_types=1);

/**
 * NotFoundHandler.php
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
use Blackcube\DemoSlim\Helpers\BlocToTwig;
use Blackcube\DemoSlim\Helpers\ContentHelper;
use Blackcube\Ssr\Attributes\RoutingHandler;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Slim\Psr7\Response;
use Slim\Views\Twig;

#[RoutingHandler(route: 'not-found', errorCode: 404)]
final class NotFoundHandler implements RequestHandlerInterface
{
    public function __construct(
        private readonly Twig $twig,
        private readonly Content|Tag $element,
    ) {}

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $locale = ContentHelper::getLocale($request);
        $hero = BlocToTwig::convert($this->element);
        $blocs = BlocToTwig::convertAll($this->element->getBlocsQuery()->each());

        return $this->twig->render(
            (new Response())->withStatus(404),
            'not-found.twig',
            [
                'element' => $this->element,
                'locale' => $locale,
                'hero' => $hero,
                'blocs' => $blocs,
                'path' => $request->getUri()->getPath(),
                'homeUrl' => ContentHelper::getHomeUrl($locale),
                'navItems' => ContentHelper::getNavItems($locale),
                'footerGroups' => ContentHelper::getFooterGroups($locale),
                'sidebarGroups' => ContentHelper::getSidebarGroups($locale),
                'translations' => [],
                'xeo' => $request->getAttribute('xeo'),
                'jsonLds' => $request->getAttribute('jsonLds', []),
                'ogUrl' => $request->getAttribute('ogUrl'),
                'mdAlternateUrl' => $request->getAttribute('mdAlternateUrl'),
            ]
        );
    }
}
