<?php

declare(strict_types=1);

namespace Blackcube\DemoSlim\Widgets;

use Blackcube\DemoSlim\Widgets\Header\Nav;
use RuntimeException;

final class Header
{
    public function __construct(
        private array $params = [],
    ) {
    }

    public function render(): string
    {
        $nav = (new Nav())->render();

        return $this->renderView('header', array_merge($this->params, [
            'nav' => $nav,
        ]));
    }

    private function renderView(string $viewName, array $params = []): string
    {
        $viewFile = __DIR__ . '/Views/' . $viewName . '.php';

        if (!file_exists($viewFile)) {
            throw new RuntimeException("View file not found: {$viewFile}");
        }

        extract($params, EXTR_OVERWRITE);
        ob_start();
        include $viewFile;
        return ob_get_clean();
    }
}
