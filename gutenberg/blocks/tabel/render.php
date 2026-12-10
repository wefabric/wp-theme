<?php if (render_block_preview($block, __DIR__)) return; ?>
<?php echo view('gutenberg.blocks.tabel.index', ['block' => $block])->render(); ?>