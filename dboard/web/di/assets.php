<?php

declare(strict_types=1);

/**
 * assets.php
 *
 * PHP Version 8.4
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

use Blackcube\Assets\ManifestAssetLoader;
use Yiisoft\Aliases\Aliases;
use Yiisoft\Assets\AssetLoader;
use Yiisoft\Assets\AssetLoaderInterface;
use Yiisoft\Definitions\Reference;

/** @var array $params */

return [
    AssetLoader::class => [
        '__construct()' => [
            'appendTimestamp' => $params['yiisoft/assets']['assetLoader']['appendTimestamp'],
            'assetMap' => $params['yiisoft/assets']['assetLoader']['assetMap'],
            'basePath' => $params['yiisoft/assets']['assetLoader']['basePath'],
            'baseUrl' => $params['yiisoft/assets']['assetLoader']['baseUrl'],
        ],
    ],
    AssetLoaderInterface::class => [
        'class' => ManifestAssetLoader::class,
        '__construct()' => [
            'innerLoader' => Reference::to(AssetLoader::class),
            'aliases' => Reference::to(Aliases::class),
        ],
    ],
];
