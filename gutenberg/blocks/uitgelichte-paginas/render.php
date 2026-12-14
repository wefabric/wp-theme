<?php if (render_block_preview($block, __DIR__)) return; ?>
<?php echo view('gutenberg.blocks.uitgelichte-paginas.index', ['block' => $block])->render(); ?>