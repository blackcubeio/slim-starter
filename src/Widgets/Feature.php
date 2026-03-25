<?php

declare(strict_types=1);

namespace Blackcube\DemoSlim\Widgets;

final class Feature extends AbstractWidget
{
    public function render(): string
    {
        return $this->renderView('feature', [
            'elastic' => $this->elastic,
        ]);
    }
}
