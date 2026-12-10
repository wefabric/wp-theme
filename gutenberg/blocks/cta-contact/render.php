<?php if (render_block_preview($block, __DIR__)) return; ?>
<?php echo view('gutenberg.blocks.cta-contact.index', ['block' => $block])->render(); ?>