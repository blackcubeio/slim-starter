<?php
/**
 * @var \Blackcube\ActiveRecord\Elastic\ElasticInterface[] $elastics
 */

use Blackcube\DemoSlim\Widgets\Widget;
?>
<div class="flex flex-wrap gap-8">
<?php foreach ($elastics as $elastic): ?>
    <div class="w-full md:w-[calc(50%-1rem)]">
        <?php echo Widget::feature($elastic)->render() ?>
    </div>
<?php endforeach; ?>
</div>
