<?php

declare(strict_types=1);

/**
 * db.php
 *
 * PHP Version 8.4
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

use Blackcube\DemoSlim\App;
use Yiisoft\Db\Cache\SchemaCache;
use Yiisoft\Db\Connection\ConnectionInterface;
use Yiisoft\Db\Mysql\Connection;
use Yiisoft\Db\Mysql\Driver;
use Yiisoft\Definitions\Reference;

$appEnvironment = App::env();

return [
    Driver::class => [
        'class' => Driver::class,
        '__construct()' => [
            $appEnvironment->getDbDsn(),
            $appEnvironment->getDbUser(),
            $appEnvironment->getDbPassword(),
        ],
        'charset()' => ['UTF8MB4'],
    ],
    ConnectionInterface::class => [
        'class' => Connection::class,
        '__construct()' => [
            'driver' => Reference::to(Driver::class),
            'schemaCache' => Reference::to(SchemaCache::class),
        ],
    ],
];
