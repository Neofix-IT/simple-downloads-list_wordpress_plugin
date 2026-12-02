<?php

/**
 * Downloads list, shared by the block, the shortcode and the block editor preview.
 *
 * @var string      $category           Category to show, empty for all downloads.
 * @var string|null $wrapper_attributes Wrapper attributes from the block, if any.
 */

if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

global $wpdb;
$table_name = $wpdb->prefix . 'neofix_sdl';

if ('' === $category) {
    $result = $wpdb->get_results("SELECT * FROM `$table_name` WHERE deleted IS FALSE ORDER BY id DESC");
} else {
    $result = $wpdb->get_results($wpdb->prepare("SELECT * FROM `$table_name` WHERE deleted IS FALSE AND category = %s ORDER BY id DESC", $category));
}

wp_enqueue_style(generate_block_asset_handle('neofix-sdl/neofix-sdl', 'style'));
wp_enqueue_script('neofix-sdl-search');
?>

<div <?php echo $wrapper_attributes ?? 'class="neofix_sdl"'; ?>>
    <input type="text" class="neofix_sdl_search" placeholder="<?php esc_attr_e('Search...', 'simple-downloads-list'); ?>" aria-label="<?php esc_attr_e('Search downloads', 'simple-downloads-list'); ?>">
    <table class="neofix_sdl_table">
        <thead>
            <tr>
                <th scope="col"><?php esc_html_e('Name', 'simple-downloads-list'); ?></th>
                <th scope="col"><?php esc_html_e('Description', 'simple-downloads-list'); ?></th>
                <th scope="col"></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($result as $row) : ?>
                <tr>
                    <td class="column_1" data-label="<?php esc_attr_e('Name', 'simple-downloads-list'); ?>"><?php echo empty($row->name) ? '&nbsp;' : esc_html($row->name); ?></td>
                    <td class="column_2" data-label="<?php esc_attr_e('Description', 'simple-downloads-list'); ?>"><?php echo empty($row->description) ? '&nbsp;' : nl2br(esc_html($row->description)); ?></td>
                    <td class="column_3">
                        <a class="sdl_download" href="<?php echo empty($row->download) ? '#' : esc_url($row->download); ?>" download>
                            <?php esc_html_e('Download', 'simple-downloads-list'); ?>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($result)) : ?>
                <tr>
                    <td colspan="3" class="no-data" style="text-align: center;">
                        <p><?php esc_html_e('No downloads available', 'simple-downloads-list'); ?></p>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
