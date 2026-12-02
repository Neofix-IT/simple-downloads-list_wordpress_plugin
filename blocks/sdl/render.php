<?php

/**
 * Server-side rendering of the Simple Downloads List block.
 *
 * @see https://github.com/WordPress/gutenberg/blob/trunk/docs/reference-guides/block-api/block-metadata.md#render
 *
 * @var array $attributes Block attributes.
 */

if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

$category = $attributes['category'] ?? '';
$wrapper_attributes = get_block_wrapper_attributes(array('class' => 'neofix_sdl'));

include NEOFIX_SDL_PATH_LOCAL . '/templates/download_lists/list_1.php';
