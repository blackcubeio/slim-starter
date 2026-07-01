<?php

declare(strict_types=1);

/**
 * ArticleHandler.php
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

#[RoutingHandler(route: 'article')]
final class ArticleHandler implements RequestHandlerInterface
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

        $response = $this->twig->render(
            new Response(),
            'article.twig',
            [
                'element' => $this->element,
                'locale' => $locale,
                'hero' => $hero,
                'blocs' => $blocs,
                'homeUrl' => ContentHelper::getHomeUrl($locale),
                'navItems' => ContentHelper::getNavItems($locale),
                'footerGroups' => ContentHelper::getFooterGroups($locale),
                'sidebarGroups' => ContentHelper::getSidebarGroups($locale),
                'translations' => ContentHelper::getTranslations($this->element),
                'prevNext' => ContentHelper::getPrevNext($this->element),
                'xeo' => $request->getAttribute('xeo'),
                'jsonLds' => $request->getAttribute('jsonLds', []),
                'ogUrl' => $request->getAttribute('ogUrl'),
                'mdAlternateUrl' => $request->getAttribute('mdAlternateUrl'),
            ]
        );

        return ContentHelper::applyLocaleCookie($response, $locale);
    }
}
