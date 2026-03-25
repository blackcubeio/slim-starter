<?php

declare(strict_types=1);

namespace Blackcube\DemoSlim\Widgets\Footer;

use RuntimeException;

final class FooterLinks
{
    public function __construct(
        private array $params = [],
    ) {
    }

    public function render(): string
    {
        return $this->renderView('footer/footer-links', $this->params);
    }

    private function renderView(string $viewName, array $params = []): string
    {
        $viewFile = dirname(__DIR__) . '/Views/' . $viewName . '.php';

        if (!file_exists($viewFile)) {
            throw new RuntimeException("View file not found: {$viewFile}");
        }

        extract($params, EXTR_OVERWRITE);
        ob_start();
        include $viewFile;
        return ob_get_clean();
    }
}
