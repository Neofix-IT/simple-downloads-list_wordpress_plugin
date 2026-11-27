<?php

if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}


class SDL_Download_Block
{
    function __construct()
    {
        add_action('init', array($this, 'register_block'));
        add_action('rest_api_init', array($this, 'register_api_routes'));
    }

    /**
     * Registers the block using the metadata loaded from the `block.json` file.
     * Behind the scenes, it registers also all assets so they can be enqueued
     * through the block editor in the corresponding context.
     *
     * @see https://developer.wordpress.org/reference/functions/register_block_type/
     */
    function register_block()
    {
        register_block_type(__DIR__);
    }

    /**
     * Registers all the necessary api routes required for the download block
     */
    function register_api_routes()
    {
        register_rest_route(
            'neofix-sdl/v1',
            '/editor-preview/',
            array(
                'methods' => 'GET',
                'callback' => array($this, 'sdl_preview'),
                'permission_callback' => array($this, 'can_edit_posts')
            )
        );
        register_rest_route(
            'neofix-sdl/v1',
            '/download-categories/',
            array(
                'methods' => 'GET',
                'callback' => array($this, 'get_download_categories'),
                'permission_callback' => array($this, 'can_edit_posts')
            )
        );
    }

    /**
     * Everyone who can use the block editor may preview the (public) list.
     */
    function can_edit_posts()
    {
        return current_user_can('edit_posts');
    }

    /**
     * Retrieves distinct download categories from WP-DB and returns an array
     *
     * @return array
     */
    function get_download_categories()
    {
        global $wpdb;
        $table_name = $wpdb->prefix . "neofix_sdl";

        return $wpdb->get_col("SELECT DISTINCT `category` FROM `$table_name` WHERE `category` IS NOT NULL AND `category` <> '' AND `deleted` IS FALSE ORDER BY `category` ASC");
    }

    /**
     * Generates a preview of the list based on the url parameter `category`
     *
     * @param WP_REST_Request $request the request object
     */
    function sdl_preview(WP_REST_Request $request)
    {
        $category = sanitize_text_field((string) $request->get_param('category'));

        ob_start();
        include NEOFIX_SDL_PATH_LOCAL . '/templates/download_lists/list_1.php';
        return ob_get_clean();
    }
}

new SDL_Download_Block();
