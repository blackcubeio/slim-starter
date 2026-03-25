<?php
/**
 * @var Blackcube\ActiveRecord\Elastic\ElasticInterface $elastic
 */
?>
<div class="p-8 overflow-hidden border border-secondary-700">
    <div class="flex items-center justify-between px-4 py-2.5 bg-secondary-800 border-b border-secondary-700">
        <span class="text-xs font-mono text-secondary-400"><?php echo $elastic->filename ?? ''; ?> <span class="text-secondary-500">&middot; <?php echo $elastic->language ?? ''; ?></span></span>
        <button class="text-xs text-secondary-400 hover:text-white font-mono flex items-center gap-1.5">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
            Copier
        </button>
    </div>
    <div class="code-block p-4 overflow-x-auto text-sm leading-relaxed font-mono">
        <pre><?php echo htmlspecialchars($elastic->code ?? '', ENT_QUOTES, 'UTF-8'); ?></pre>
    </div>
</div>
