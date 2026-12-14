<?php

/**
 * Show a static preview image in the block inserter instead of rendering the block.
 *
 * The inserter renders the block with the "example" data from block.json. Blocks
 * whose example contains `wefabric_inserter_preview` get the preview.svg from the
 * given block directory (usually __DIR__ of the block's render.php).
 */
function render_block_preview(array $block, string $directory): bool
{
    if (empty($block['data']['wefabric_inserter_preview'])) {
        return false;
    }

    $file = rtrim($directory, '/') . '/preview.svg';

    if (! file_exists($file) || ! str_starts_with($file, WP_CONTENT_DIR)) {
        return false;
    }

    $url = add_query_arg('ver', filemtime($file), content_url(substr($file, strlen(WP_CONTENT_DIR))));

    printf('<img src="%s" alt="" style="display:block;width:100%%;height:auto;">', esc_url($url));

    return true;
}
