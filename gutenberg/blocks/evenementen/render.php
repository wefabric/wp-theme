<?php if (render_block_preview($block, __DIR__)) return; ?>
<?php echo view('gutenberg.blocks.evenementen.index', ['block' => $block])->render(); ?>