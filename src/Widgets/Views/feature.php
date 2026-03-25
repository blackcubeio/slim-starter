<?php
/**
 * @var Blackcube\ActiveRecord\Elastic\ElasticInterface $elastic
 */

use Blackcube\FileProvider\CacheFile;

$iconSvg = '';
if (isset($elastic->icon) && !empty($elastic->icon)) {
    $iconSvg = CacheFile::from($elastic->icon)->svg([
        'class' => 'w-5 h-5 text-primary-700 dark:text-primary-400',
    ]);
}
?>
<div class="p-6 rounded-xl border border-secondary-200 dark:border-secondary-700 hover:border-primary-300 dark:hover:border-primary-600 transition-colors">
    <?php if ($iconSvg !== ''): ?>
    <div class="w-10 h-10 rounded-lg bg-primary-50 dark:bg-primary-900/30 flex items-center justify-center mb-4">
        <?php echo $iconSvg; ?>
    </div>
    <?php endif; ?>
    <?php if (isset($elastic->title) && !empty($elastic->title)): ?>
    <h3 class="text-lg font-semibold text-primary-900 dark:text-white mb-2"><?php echo htmlspecialchars($elastic->title, ENT_QUOTES, 'UTF-8'); ?></h3>
    <?php endif; ?>
    <?php if (isset($elastic->description) && !empty($elastic->description)): ?>
    <p class="text-secondary-600 dark:text-secondary-400 text-sm leading-relaxed"><?php echo htmlspecialchars($elastic->description, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>
</div>
