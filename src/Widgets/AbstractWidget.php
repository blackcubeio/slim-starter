<?php

declare(strict_types=1);

namespace Blackcube\DemoSlim\Widgets;

use Blackcube\Dcore\Entities\Bloc;
use Blackcube\ActiveRecord\Elastic\ElasticInterface;
use RuntimeException;

abstract class AbstractWidget
{
    public function __construct(
        protected ElasticInterface $elastic,
    ) {
    }

    public function getElastic(): ElasticInterface
    {
        return $this->elastic;
    }

    abstract public function render(): string;

    protected function renderView(string $viewName, array $params = []): string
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
