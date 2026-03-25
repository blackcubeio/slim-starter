<?php

declare(strict_types=1);

use Blackcube\Injector\Injector as BlackcubeInjector;
use Yiisoft\Db\Connection\ConnectionInterface;
use Yiisoft\Db\Connection\ConnectionProvider;

/** @var \Psr\Container\ContainerInterface $container */

BlackcubeInjector::init($container);
ConnectionProvider::set($container->get(ConnectionInterface::class));
