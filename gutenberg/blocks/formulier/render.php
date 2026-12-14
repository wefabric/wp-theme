<?php if (render_block_preview($block, __DIR__)) return; ?>
<?php echo view('gutenberg.blocks.formulier.index', ['block' => $block])->render(); ?>