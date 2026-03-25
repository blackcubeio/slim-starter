<?php

declare(strict_types=1);

namespace Blackcube\DemoSlim\Widgets;

use Blackcube\Dcore\Entities\Bloc;
use Blackcube\ActiveRecord\Elastic\ElasticInterface;

final class Widget
{
    public static function header(array $params = []): Header
    {
        return new Header($params);
    }

    public static function footer(array $params = []): Footer
    {
        return new Footer($params);
    }

    public static function hero(ElasticInterface $elastic): AbstractWidget
    {
        return new Hero($elastic);
    }

    public static function section(ElasticInterface $elastic): AbstractWidget
    {
        return new Section($elastic);
    }

    public static function content(ElasticInterface $elastic): AbstractWidget
    {
        return new Content($elastic);
    }

    public static function code(ElasticInterface $elastic): AbstractWidget
    {
        return new Code($elastic);
    }

    public static function callout(ElasticInterface $elastic): AbstractWidget
    {
        return new Callout($elastic);
    }

    public static function image(ElasticInterface $elastic): AbstractWidget
    {
        return new Image($elastic);
    }

    public static function media(ElasticInterface $elastic): AbstractWidget
    {
        return new Media($elastic);
    }

    public static function faq(ElasticInterface $elastic): AbstractWidget
    {
        return new Faq($elastic);
    }

    public static function cta(ElasticInterface $elastic): AbstractWidget
    {
        return new Cta($elastic);
    }

    public static function contact(ElasticInterface $elastic): AbstractWidget
    {
        return new Contact($elastic);
    }

    public static function feature(ElasticInterface $elastic): AbstractWidget
    {
        return new Feature($elastic);
    }

    public static function stat(ElasticInterface $elastic): AbstractWidget
    {
        return new Stat($elastic);
    }

    // ==================== Group widgets ====================

    /**
     * @param ElasticInterface[] $elastics
     */
    public static function features(array $elastics): AbstractGroupWidget
    {
        return new Features($elastics);
    }

    /**
     * @param ElasticInterface[] $elastics
     */
    public static function images(array $elastics): AbstractGroupWidget
    {
        return new Images($elastics);
    }

    /**
     * @param ElasticInterface[] $elastics
     */
    public static function stats(array $elastics): AbstractGroupWidget
    {
        return new Stats($elastics);
    }

    /**
     * @param ElasticInterface[] $elastics
     * @param ElasticInterface|null $header Section bloc absorbed as title
     */
    public static function faqs(array $elastics, ?ElasticInterface $header = null): AbstractGroupWidget
    {
        return new Faqs($elastics, $header);
    }
}
