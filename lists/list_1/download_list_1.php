<?php

if (!defined('ABSPATH')) {
	exit; // Exit if accessed directly.
}

add_action('init', 'neofix_sdl_register_list_1_assets');
add_shortcode('neofix_sdl', 'neofix_sdl_render_list_1');

/**
 * Registers the frontend search script, shared by the block and the shortcode.
 */
function neofix_sdl_register_list_1_assets()
{
	$asset = require NEOFIX_SDL_PATH_LOCAL . '/dist/blocks/sdl/view.asset.php';

	wp_register_script(
		'neofix-sdl-search',
		NEOFIX_SDL_PATH . 'dist/blocks/sdl/view.js',
		$asset['dependencies'],
		$asset['version'],
		true // Load in footer
	);
}

function neofix_sdl_render_list_1($attr)
{
	$args = shortcode_atts(array(
		'category' => ''
	), $attr);
	$category = (string) $args['category'];

	ob_start();
	include NEOFIX_SDL_PATH_LOCAL . '/templates/download_lists/list_1.php';
	return ob_get_clean();
}
