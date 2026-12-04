<?php

if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

/**
 * Informs administrators that the plugin is discontinued.
 *
 * The notice is always shown on the plugin's own admin page and can be
 * dismissed per user on every other admin page.
 */
class NeofixSdlDiscontinuationNotice
{
    const DISMISSED_META_KEY = 'neofix_sdl_discontinuation_notice_dismissed';
    const DISMISS_ACTION = 'neofix_sdl_dismiss_discontinuation_notice';

    function __construct()
    {
        add_action('admin_notices', array($this, 'render_notice'));
        add_action('admin_post_' . self::DISMISS_ACTION, array($this, 'dismiss_notice'));
    }

    function render_notice()
    {
        if (! current_user_can('manage_options')) {
            return;
        }

        $screen = get_current_screen();
        $is_plugin_page = $screen && 'toplevel_page_sdl-adminpanel' === $screen->id;

        if (! $is_plugin_page && get_user_meta(get_current_user_id(), self::DISMISSED_META_KEY, true)) {
            return;
        }

        $dismiss_url = wp_nonce_url(
            add_query_arg('action', self::DISMISS_ACTION, admin_url('admin-post.php')),
            self::DISMISS_ACTION
        );
?>
        <div class="notice notice-warning">
            <p><strong><?php esc_html_e('Simple Downloads List is being discontinued', 'simple-downloads-list'); ?></strong></p>
            <p><?php esc_html_e('This is the final release of Simple Downloads List. In the age of AI, a plugin like this no longer adds much benefit, so we are gracefully discontinuing it.', 'simple-downloads-list'); ?></p>
            <p><?php esc_html_e('Your existing download lists keep working, but there will be no further updates, compatibility fixes or security patches. We recommend moving your downloads to another solution in the near future. Thank you for using Simple Downloads List!', 'simple-downloads-list'); ?></p>
            <?php if (! $is_plugin_page) : ?>
                <p><a href="<?php echo esc_url($dismiss_url); ?>"><?php esc_html_e('Dismiss this notice', 'simple-downloads-list'); ?></a></p>
            <?php endif; ?>
        </div>
<?php
    }

    function dismiss_notice()
    {
        check_admin_referer(self::DISMISS_ACTION);

        if (! current_user_can('manage_options')) {
            wp_die(esc_html__('Sorry, you are not allowed to do that.', 'simple-downloads-list'), 403);
        }

        update_user_meta(get_current_user_id(), self::DISMISSED_META_KEY, 1);

        wp_safe_redirect(wp_get_referer() ?: admin_url());
        exit;
    }
}

new NeofixSdlDiscontinuationNotice();
