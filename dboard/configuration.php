<?php

declare(strict_types=1);

/**
 * configuration.php
 *
 * PHP Version 8.4
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */
if (class_exists(\Blackcube\DboardBridge\DboardBridge::class) === false) {
    return [
        'config-plugin' => [],
        'config-plugin-options' => [
            'source-directory' => 'dboard',
        ],
    ];
}

return [
    'config-plugin' => [
        'params' => 'common/params.php',
        'params-web' => [
            '$params',
            'web/params.php',
        ],
        'di' => 'common/di/*.php',
        'di-web' => [
            '$di',
            'web/di/*.php',
        ],
        'di-delegates' => [],
        'di-delegates-web' => '$di-delegates',
        'di-providers' => [],
        'events' => [],
        'events-web' => ['$events'],
        'bootstrap' => [],
        'bootstrap-web' => '$bootstrap',
        'routes' => [],
    ],
    'config-plugin-options' => [
        'source-directory' => 'dboard',
    ],
];
