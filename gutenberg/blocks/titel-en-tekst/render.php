<?php if (render_block_preview($block, __DIR__)) return; ?>
<?php echo view('gutenberg.blocks.titel-en-tekst.index', ['block' => $block])->render(); ?>