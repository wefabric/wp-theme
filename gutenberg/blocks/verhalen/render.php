<?php if (render_block_preview($block, __DIR__)) return; ?>
<?php echo view('gutenberg.blocks.verhalen.index', ['block' => $block])->render(); ?>