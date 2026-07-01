<?php

declare(strict_types=1);

/**
 * BlocToTwig.php
 *
 * PHP Version 8.2
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\DemoSlim\Helpers;

use Blackcube\ActiveRecord\Elastic\ElasticInterface;
use Blackcube\Dcore\Entities\ElasticSchema;

final class BlocToTwig
{
    public static function getSchemaName(ElasticInterface $elastic): ?string
    {
        try {
            $elasticId = $elastic->getElasticSchemaId();
            $elasticSchema = ElasticSchema::query()->andWhere([
                'id' => $elasticId,
            ])->one();
            return strtolower($elasticSchema->getName());
        } catch (\Throwable $e) {
            return null;
        }
    }

    public static function convert(ElasticInterface $elastic): ?array
    {
        $type = self::getSchemaName($elastic);
        if ($type === null) {
            return null;
        }
        return ['type' => $type, 'elastic' => $elastic->getElasticValues()];
    }

    /**
     * @return array<array{type: string, elastic?: ElasticInterface, elastics?: ElasticInterface[], header?: ElasticInterface|null}>
     */
    public static function convertAll(iterable $blocs): array
    {
        $allBlocs = [];
        foreach ($blocs as $bloc) {
            $allBlocs[] = $bloc;
        }

        $merged = MergeBlocs::merge($allBlocs);
        $widgets = [];

        foreach ($merged as $item) {
            if (is_array($item) === true) {
                $type = self::getSchemaName($item[0]);
                if ($type === null) {
                    continue;
                }
                $header = null;
                if ($type === 'faq' && $widgets !== []) {
                    $lastKey = array_key_last($widgets);
                    $last = $widgets[$lastKey];
                    if (($last['type'] ?? null) === 'section') {
                        $header = $last['elastic'];
                        unset($widgets[$lastKey]);
                        $widgets = array_values($widgets);
                    }
                }
                $elastics = array_map(fn(ElasticInterface $e) => $e->getElasticValues(), $item);
                $widgets[] = ['type' => $type.'s', 'elastics' => $elastics, 'header' => $header];
            } else {
                $entry = self::convert($item);
                if ($entry !== null) {
                    $widgets[] = $entry;
                }
            }
        }

        return $widgets;
    }
}
