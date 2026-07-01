<?php

declare(strict_types=1);

/**
 * bootstrap.php
 *
 * PHP Version 8.2
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

use Blackcube\Injector\Injector as BlackcubeInjector;
use Yiisoft\Db\Connection\ConnectionInterface;
use Yiisoft\Db\Connection\ConnectionProvider;

/** @var \Psr\Container\ContainerInterface $container */

BlackcubeInjector::init($container);
ConnectionProvider::set($container->get(ConnectionInterface::class));
