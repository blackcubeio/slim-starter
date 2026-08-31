<?php

declare(strict_types=1);

/**
 * params.php
 *
 * PHP Version 8.4
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

use Blackcube\DemoSlim\App;

$appEnvironment = App::env();

return [
    'application' => [
        'charset' => 'UTF-8',
        'locale' => 'en',
        'name' => 'DemoSlim',
    ],

    'yiisoft/aliases' => [
        'aliases' => [
            '@root' => dirname(__DIR__, 2),
            '@public' => '@root/www',
            '@assets' => '@public/assets',
            '@baseUrl' => '/',
            '@assetsUrl' => '/assets',
            '@runtime' => '@root/runtime',
            '@vendor' => '@root/vendor',
        ],
    ],

    'yiisoft/translator' => [
        'locale' => 'fr',
        'fallbackLocale' => null,
        'defaultCategory' => 'dboard',
    ],

    'yiisoft/db-migration' => [
        'sourceNamespaces' => [
            'Blackcube\\Dboard\\Migrations',
            'Blackcube\\Dcore\\Migrations',
        ],
    ],

    'blackcube/dboard' => [
        'oauth2' => [
            'issuer' => 'dboard',
            'algorithm' => 'RS256',
            'publicKey' => file_get_contents(dirname(__DIR__).'/keys/public.pem'),
            'privateKey' => file_get_contents(dirname(__DIR__).'/keys/private.pem'),
        ],
    ],

    'blackcube/fileprovider' => [
        'filesystems' => [
            '@blfs' => [
                'type' => 'local',
                'path' => '@root/data',
            ],
            '@bltmp' => [
                'type' => 'local',
                'path' => '@runtime/blackcube/tmp',
            ],
        ],
        'defaultAlias' => '@blfs',
        'imageDriver' => null,
        'cache' => [
            'path' => '@assets',
            'url' => '@assetsUrl',
        ],
    ],
];
