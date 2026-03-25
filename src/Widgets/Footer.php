<?php

declare(strict_types=1);

namespace Blackcube\DemoSlim\Widgets;

use Blackcube\DemoSlim\Widgets\Footer\FooterLinks;
use RuntimeException;

final class Footer
{
    public function __construct(
        private array $params = [],
    ) {
    }

    public function render(): string
    {
        $footerLinks = (new FooterLinks())->render();

        return $this->renderView('footer', array_merge($this->params, [
            'footerLinks' => $footerLinks,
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
