<?php if (render_block_preview($block, __DIR__)) return; ?>
<?php echo view('gutenberg.blocks.diensten.index', ['block' => $block])->render(); ?>