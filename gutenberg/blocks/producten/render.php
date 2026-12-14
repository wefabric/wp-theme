<?php if (render_block_preview($block, __DIR__)) return; ?>
<?php echo view('gutenberg.blocks.producten.index', ['block' => $block])->render(); ?>