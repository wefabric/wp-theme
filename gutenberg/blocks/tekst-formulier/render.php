<?php if (render_block_preview($block, __DIR__)) return; ?>
<?php echo view('gutenberg.blocks.tekst-formulier.index', ['block' => $block])->render(); ?>
