<?php

declare(strict_types=1);

/**
 * AbstractGroupWidget.php
 *
 * PHP Version 8.3+
 *
 * @copyright 2010-2026 Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\DemoSlim\Widgets;

use Blackcube\ActiveRecord\Elastic\ElasticInterface;
use RuntimeException;

/**
 * Base class for group widgets that render multiple blocs inside a wrapper.
 */
abstract class AbstractGroupWidget
{
    /**
     * @param ElasticInterface[] $elastics
     */
    public function __construct(
        protected array $elastics,
    ) {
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
