<?php

/**
 * Plugin Name: Simple Downloads List
 * Plugin URI: http://neofix.ch/
 * Description: Create a downloads list - quick and easy.
 * Version: 1.5.0
 * Author: Neofix
 * Author URI: http://neofix.ch
 * Text Domain: simple-downloads-list
 * Domain Path: /languages
 */

if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

define('NEOFIX_SDL_FILE', __FILE__);
define('NEOFIX_SDL_PATH', plugin_dir_url(__FILE__));
define('NEOFIX_SDL_PATH_LOCAL', __DIR__);

require_once NEOFIX_SDL_PATH_LOCAL . "/setup/setup.php";
require_once NEOFIX_SDL_PATH_LOCAL . "/setup/discontinuation_notice.php";
require_once NEOFIX_SDL_PATH_LOCAL . "/admin/neofix_sdl_adminpanel.php";
require_once NEOFIX_SDL_PATH_LOCAL . "/lists/list_1/download_list_1.php";
require_once NEOFIX_SDL_PATH_LOCAL . "/blocks/sdl/download_block.php";
