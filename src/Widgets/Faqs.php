<?php

declare(strict_types=1);

namespace Blackcube\DemoSlim\Widgets;

use Blackcube\ActiveRecord\Elastic\ElasticInterface;

final class Faqs extends AbstractGroupWidget
{
    private ?ElasticInterface $header;

    /**
     * @param ElasticInterface[] $elastics
     * @param ElasticInterface|null $header Section bloc absorbed as title
     */
    public function __construct(array $elastics, ?ElasticInterface $header = null)
    {
        parent::__construct($elastics);
        $this->header = $header;
    }

    public function render(): string
    {
        return $this->renderView('faqs', [
            'elastics' => $this->elastics,
            'header' => $this->header,
        ]);
    }
}
