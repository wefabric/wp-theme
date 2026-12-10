<?php if (render_block_preview($block, __DIR__)) return; ?>
<?php echo view('gutenberg.blocks.video-en-tekst.index', ['block' => $block])->render(); ?>