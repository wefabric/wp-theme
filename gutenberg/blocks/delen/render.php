<?php if (render_block_preview($block, __DIR__)) return; ?>
<?php echo view('gutenberg.blocks.delen.index', ['block' => $block])->render(); ?>