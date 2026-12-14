<?php if (render_block_preview($block, __DIR__)) return; ?>
<?php echo view('gutenberg.blocks.logos.index', ['block' => $block])->render(); ?>