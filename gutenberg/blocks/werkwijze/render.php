<?php if (render_block_preview($block, __DIR__)) return; ?>
<?php echo view('gutenberg.blocks.werkwijze.index', ['block' => $block])->render(); ?>