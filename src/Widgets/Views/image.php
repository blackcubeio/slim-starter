<?php
/**
 * @var Blackcube\ActiveRecord\Elastic\ElasticInterface $elastic
 */

use Blackcube\FileProvider\CacheFile;

$imageSrc = '';
if (isset($elastic->image) && !empty($elastic->image)) {
    $imageSrc = (string) CacheFile::from($elastic->image)->scale(1024);
}
?>
<div class="p-8 rounded-xl bg-secondary-50 dark:bg-secondary-800/30">
    <figure>
        <?php if ($imageSrc !== ''): ?>
        <img src="<?php echo $imageSrc; ?>" alt="<?php echo htmlspecialchars($elastic->alt ?? '', ENT_QUOTES, 'UTF-8'); ?>" class="w-full object-cover rounded-lg">
        <?php else: ?>
        <div class="w-full aspect-video rounded-lg bg-secondary-200 dark:bg-secondary-700 flex items-center justify-center">
            <span class="text-sm text-secondary-400 dark:text-secondary-500"><?php echo $elastic->alt ?? 'Image'; ?></span>
        </div>
        <?php endif; ?>
        <?php if (isset($elastic->description) && !empty($elastic->description)): ?>
        <figcaption class="mt-3 text-sm text-secondary-500 dark:text-secondary-400">
            <?php echo $elastic->description; ?>
        </figcaption>
        <?php endif; ?>
    </figure>
</div>
