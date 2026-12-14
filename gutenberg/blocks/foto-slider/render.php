<?php if (render_block_preview($block, __DIR__)) return; ?>
<?php echo view('gutenberg.blocks.foto-slider.index', ['block' => $block])->render(); ?>