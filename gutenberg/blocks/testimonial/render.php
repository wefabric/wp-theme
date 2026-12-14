<?php if (render_block_preview($block, __DIR__)) return; ?>
<?php echo view('gutenberg.blocks.testimonial.index', ['block' => $block])->render(); ?>