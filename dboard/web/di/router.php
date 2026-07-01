<?php

declare(strict_types=1);

/**
 * router.php
 *
 * PHP Version 8.2
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

use Yiisoft\Injector\Injector;
use Yiisoft\Router\FastRoute\UrlMatcher;
use Yiisoft\Router\UrlMatcherInterface;

/** @var array $params */

return [
    UrlMatcherInterface::class => static function (Injector $injector) use ($params) {
        $enableCache = $params['yiisoft/router-fastroute']['enableCache'] ?? false;
        $arguments = [];
        if ($enableCache === false) {
            $arguments['cache'] = null;
        }
        return $injector->make(UrlMatcher::class, $arguments);
    },
];
