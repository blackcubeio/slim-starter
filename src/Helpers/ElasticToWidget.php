<?php

declare(strict_types=1);

/**
 * ElasticToWidget.php
 *
 * PHP Version 8.3+
 *
 * @copyright 2010-2026 Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\DemoSlim\Helpers;

use Blackcube\Dcore\Entities\ElasticSchema;
use Blackcube\DemoSlim\Widgets\AbstractGroupWidget;
use Blackcube\DemoSlim\Widgets\AbstractWidget;
use Blackcube\DemoSlim\Widgets\Widget;
use Blackcube\ActiveRecord\Elastic\ElasticInterface;

class ElasticToWidget
{
    /**
     * Resolve schema name for an elastic (lowercase).
     */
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

    /**
     * Convert a single elastic to its widget.
     */
    public static function convert(ElasticInterface $elastic): ?AbstractWidget
    {
        $widgetName = self::getSchemaName($elastic);
        if ($widgetName === null) {
            return null;
        }
        try {
            return Widget::$widgetName($elastic);
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Convert a group of elastics (same schema) to a group widget.
     *
     * @param ElasticInterface[] $items
     * @param ElasticInterface|null $header Section bloc absorbed as group header (FAQ only)
     */
    public static function convertGroup(array $items, ?ElasticInterface $header = null): ?AbstractGroupWidget
    {
        if ($items === []) {
            return null;
        }
        $widgetName = self::getSchemaName($items[0]);
        if ($widgetName === null) {
            return null;
        }
        try {
            $groupMethod = $widgetName . 's';
            if ($header !== null) {
                return Widget::$groupMethod($items, $header);
            }
            return Widget::$groupMethod($items);
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Convert blocs to widgets, grouping consecutive blocs with same schema and group flag.
     * For FAQ groups: absorbs a preceding Section bloc as group header.
     *
     * @param iterable $blocs
     * @return array<AbstractWidget|AbstractGroupWidget>
     */
    public static function convertAll(iterable $blocs): array
    {
        $allBlocs = [];
        foreach ($blocs as $bloc) {
            $allBlocs[] = $bloc;
        }

        $merged = MergeBlocs::merge($allBlocs);
        $widgets = [];

        foreach ($merged as $i => $item) {
            if (is_array($item)) {
                $schemaName = self::getSchemaName($item[0]);
                $header = null;

                // FAQ groups absorb a preceding section as header
                if ($schemaName === 'faq' && $widgets !== []) {
                    $lastKey = array_key_last($widgets);
                    $lastWidget = $widgets[$lastKey];
                    if ($lastWidget instanceof AbstractWidget && $lastWidget instanceof \Blackcube\DemoSlim\Widgets\Section) {
                        $header = $lastWidget->getElastic();
                        unset($widgets[$lastKey]);
                        $widgets = array_values($widgets);
                    }
                }

                $widget = self::convertGroup($item, $header);
            } else {
                $widget = self::convert($item);
            }
            if ($widget !== null) {
                $widgets[] = $widget;
            }
        }

        return $widgets;
    }
}
