<?php
/**
 * @var Blackcube\ActiveRecord\Elastic\ElasticInterface $elastic
 */

use Blackcube\FileProvider\CacheFile;
use Blackcube\Ssr\Helpers\Quill;

$heroImageSrc = '';
if (isset($elastic->image) && !empty($elastic->image)) {
    $heroImageSrc = (string) CacheFile::from($elastic->image)->scale(1024);
}
?>
<div class="rounded-xl overflow-hidden relative">
    <div class="absolute inset-0 bg-secondary-300 dark:bg-secondary-600">
        <div class="absolute inset-0 flex items-center justify-center">
            <?php if ($heroImageSrc !== ''): ?>
                <img src="<?php echo $heroImageSrc; ?>" alt="<?php echo htmlspecialchars($elastic->alt ?? 'Hero image', ENT_QUOTES, 'UTF-8'); ?>" class="w-full h-full object-cover">
            <?php endif; ?>
        </div>
    </div>
    <div class="absolute inset-0 bg-primary-900/75 dark:bg-primary-900/85"></div>
    <div class="relative z-10 px-8 py-20 text-center">
        <?php if (isset($elastic->overline) && !empty($elastic->overline)): ?>
        <p class="text-sm font-semibold text-primary-200 uppercase tracking-wider mb-4">
            <?php echo $elastic->overline; ?>
        </p>
        <?php endif; ?>
        <?php if (isset($elastic->title) && !empty($elastic->title)): ?>
        <h1 class="text-4xl md:text-5xl font-extrabold text-white tracking-tight mb-6 max-w-2xl mx-auto">
            <?php echo $elastic->title; ?>
        </h1>
        <?php endif; ?>
        <?php if (isset($elastic->description) && !empty($elastic->description)): ?>
        <p class="text-lg text-primary-100 leading-relaxed max-w-xl mx-auto mb-8">
            <?php echo Quill::cleanHtml($elastic->description); ?>
        </p>
        <?php endif; ?>
        <div class="flex flex-wrap items-center justify-center gap-4">
            <a href="#" class="inline-flex items-center gap-2 px-6 py-3 text-sm font-semibold text-primary-900 bg-white hover:bg-primary-50 rounded-lg transition-colors">
                <?php echo  $elastic->label; ?>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
</div>
