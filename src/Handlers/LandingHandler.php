<?php

declare(strict_types=1);

namespace Blackcube\DemoSlim\Handlers;

use Blackcube\Dcore\Entities\Content;
use Blackcube\Dcore\Entities\Tag;
use Blackcube\DemoSlim\Helpers\ElasticToWidget;
use Blackcube\DemoSlim\Widgets\Widget;
use Blackcube\Ssr\Attributes\RoutingHandler;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Slim\Psr7\Response;
use Slim\Views\Twig;

#[RoutingHandler(route: 'landing')]
final class LandingHandler implements RequestHandlerInterface
{
    public function __construct(
        private readonly Twig $twig,
        private readonly Content|Tag $element,
    ) {}

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $hero = ElasticToWidget::convert($this->element);
        $blocs = ElasticToWidget::convertAll($this->element->getBlocsQuery()->each());

        return $this->twig->render(
            new Response(),
            'landing.twig',
            [
                'element' => $this->element,
                'hero' => $hero,
                'blocs' => $blocs,
                'header' => Widget::header()->render(),
                'footer' => Widget::footer()->render(),
                'xeo' => $request->getAttribute('xeo'),
                'jsonLds' => $request->getAttribute('jsonLds', []),
                'mdAlternateUrl' => $request->getAttribute('mdAlternateUrl'),
            ]
        );
    }
}
