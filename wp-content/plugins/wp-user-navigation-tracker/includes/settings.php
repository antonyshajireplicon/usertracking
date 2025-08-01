<?php
if (!defined('ABSPATH')) exit;

add_action('admin_init', 'wpnt_register_settings');
add_action('admin_menu', 'wpnt_add_settings_page');

function wpnt_register_settings() {
    register_setting('wpnt_settings_group', 'wpnt_excluded_pages');
}

function wpnt_add_settings_page() {
    add_submenu_page('wpnt-dashboard', 'Settings', 'Settings', 'manage_options', 'wpnt-settings', 'wpnt_render_settings_page');
}

function wpnt_render_settings_page() {
    ?>
    <div class="wrap">
        <h1>User Tracker Settings</h1>
        <form method="post" action="options.php">
            <?php settings_fields('wpnt_settings_group'); ?>
            <table class="form-table">
                <tr valign="top">
                    <th scope="row">Exclude Pages from Tracking</th>
                    <td>
                        <input type="text" name="wpnt_excluded_pages" value="<?php echo esc_attr(get_option('wpnt_excluded_pages')); ?>" />
                        <p class="description">Enter page slugs separated by commas (e.g., privacy-policy,terms).</p>
                    </td>
                </tr>
            </table>
            <?php submit_button(); ?>
        </form>
    </div>
    <?php
}
