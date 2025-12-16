<?php
/**
 * Plugin Name: Ultra LMS
 * Plugin URI: https://github.com/habibahsan/ultra-lms
 * Description: Modern Learning Management System with React DnD Course Builder
 * Version: 1.0.0
 * Author: Md Ahsan Habib
 * Author URI: https://ahsanhabib.co
 * License: GPL v2 or later
 * Text Domain: ultra-lms
 * Domain Path: /languages
 * Requires at least: 6.0
 * Requires PHP: 8.1
 *
 * @package UltraLMS
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('ULTRA_LMS_VERSION', '1.0.0');
define('ULTRA_LMS_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('ULTRA_LMS_PLUGIN_URL', plugin_dir_url(__FILE__));
define('ULTRA_LMS_PLUGIN_BASENAME', plugin_basename(__FILE__));
define('ULTRA_LMS_PLUGIN_FILE', __FILE__);

// Debug mode (disable in production)
define('ULTRA_LMS_DEBUG', defined('WP_DEBUG') && WP_DEBUG);

// Check PHP version
if (version_compare(PHP_VERSION, '8.1', '<')) {
    add_action('admin_notices', function() {
        ?>
        <div class="notice notice-error">
            <p><?php esc_html_e('Ultra LMS requires PHP 8.1 or higher. Please upgrade your PHP version.', 'ultra-lms'); ?></p>
        </div>
        <?php
    });
    return;
}

// Autoload classes via Composer
if (file_exists(ULTRA_LMS_PLUGIN_DIR . 'vendor/autoload.php')) {
    require_once ULTRA_LMS_PLUGIN_DIR . 'vendor/autoload.php';
}

// Initialize the plugin
add_action('plugins_loaded', function() {
    // Load text domain for translations
    load_plugin_textdomain(
        'ultra-lms',
        false,
        dirname(ULTRA_LMS_PLUGIN_BASENAME) . '/languages'
    );

    // Initialize the plugin
    try {
        \UltraLMS\Core\Bootstrap::get_instance();
    } catch (Exception $e) {
        if (defined('WP_DEBUG') && WP_DEBUG) {
            error_log('Ultra LMS initialization error: ' . $e->getMessage());
        }
        add_action('admin_notices', function() use ($e) {
            ?>
            <div class="notice notice-error">
                <p><?php
                    printf(
                        esc_html__('Ultra LMS failed to initialize: %s', 'ultra-lms'),
                        esc_html($e->getMessage())
                    );
                ?></p>
            </div>
            <?php
        });
    }
});

// Activation hook
register_activation_hook(__FILE__, function() {
    // Activation logic will be handled by Bootstrap class
    require_once ULTRA_LMS_PLUGIN_DIR . 'includes/Core/Bootstrap.php';
    \UltraLMS\Core\Bootstrap::activate();
});

// Deactivation hook
register_deactivation_hook(__FILE__, function() {
    require_once ULTRA_LMS_PLUGIN_DIR . 'includes/Core/Bootstrap.php';
    \UltraLMS\Core\Bootstrap::deactivate();
});

// Uninstall hook (will be handled by uninstall.php)
register_uninstall_hook(__FILE__, 'ultra_lms_uninstall');

/**
 * Uninstall callback
 */
function ultra_lms_uninstall() {
    if (file_exists(ULTRA_LMS_PLUGIN_DIR . 'includes/Core/Uninstall.php')) {
        require_once ULTRA_LMS_PLUGIN_DIR . 'includes/Core/Uninstall.php';
        \UltraLMS\Core\Uninstall::run();
    }
}