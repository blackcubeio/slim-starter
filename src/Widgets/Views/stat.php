<?php
/**
 * @var Blackcube\ActiveRecord\Elastic\ElasticInterface $elastic
 */

?>
<div class="rounded-xl bg-primary-900 dark:bg-primary-800 px-6 py-10 text-center">
<?php if (isset($elastic->title) && !empty($elastic->title)): ?>
    <p class="text-3xl md:text-4xl font-extrabold text-white mb-1"><?php echo htmlspecialchars($elastic->title, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
<?php if (isset($elastic->description) && !empty($elastic->description)): ?>
    <p class="text-sm text-primary-200"><?php echo htmlspecialchars($elastic->description, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
</div>
