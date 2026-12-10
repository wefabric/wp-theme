<?php if (render_block_preview($block, __DIR__)) return; ?>
<?php echo view('gutenberg.blocks.quote.index', ['block' => $block])->render(); ?>