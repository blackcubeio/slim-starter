<?php
/**
 * @var \Blackcube\ActiveRecord\Elastic\ElasticInterface[] $elastics
 */

use Blackcube\DemoSlim\Widgets\Widget;
?>
<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
<?php foreach ($elastics as $elastic): ?>
    <?php echo Widget::image($elastic)->render() ?>
<?php endforeach; ?>
</div>
