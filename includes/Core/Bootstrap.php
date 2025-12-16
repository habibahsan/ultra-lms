<?php
/**
 * Plugin Bootstrap
 *
 * @package UltraLMS
 */

namespace UltraLMS\Core;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Handles plugin initialization and lifecycle
 */
class Bootstrap {
    /**
     * Plugin instance
     *
     * @var Bootstrap|null
     */
    private static $instance = null;

    /**
     * Main plugin instance
     *
     * @var Plugin|null
     */
    private $plugin = null;

    /**
     * Get bootstrap instance
     *
     * @return Bootstrap
     */
    public static function get_instance(): Bootstrap {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     */
    public function __construct() {
        $this->init();
    }

    /**
     * Initialize the plugin
     *
     * @return void
     */
    private function init(): void {
        // Initialize main plugin
        $this->plugin = Plugin::get_instance();

        // Load required files
        $this->load_core_files();

        // Initialize modules
        $this->init_modules();
    }

    /**
     * Load core required files
     *
     * @return void
     */
    private function load_core_files(): void {
        // Load helper functions if exists
        $functions_file = ULTRA_LMS_PLUGIN_DIR . 'includes/functions.php';
        if (file_exists($functions_file)) {
            require_once $functions_file;
        }
    }

    /**
     * Initialize plugin modules
     *
     * @return void
     */
    private function init_modules(): void {
        // Modules will be initialized here
        // Example: $this->init_admin();
        // Example: $this->init_public();

        // Fire action for other parts to hook into
        do_action('ultra_lms_modules_init');
    }

    /**
     * Plugin activation hook
     *
     * @return void
     */
    public static function activate(): void {
        // Create database tables
        self::create_tables();

        // Set default options
        self::set_default_options();

        // Flush rewrite rules
        flush_rewrite_rules();

        // Fire activation hook
        do_action('ultra_lms_activated');
    }

    /**
     * Plugin deactivation hook
     *
     * @return void
     */
    public static function deactivate(): void {
        // Clear scheduled hooks
        self::clear_scheduled_hooks();

        // Flush rewrite rules
        flush_rewrite_rules();

        // Fire deactivation hook
        do_action('ultra_lms_deactivated');
    }

    /**
     * Create database tables
     *
     * @return void
     */
    private static function create_tables(): void {
        global $wpdb;

        $charset_collate = $wpdb->get_charset_collate();

        // Table creation SQL will be added in Feature 3

        // For now, just create a version table
        $version_table = $wpdb->prefix . 'ultra_lms_version';

        $sql = "CREATE TABLE IF NOT EXISTS {$version_table} (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            version varchar(20) NOT NULL,
            installed_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            PRIMARY KEY (id)
        ) {$charset_collate};";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta($sql);

        // Record current version
        $wpdb->insert(
            $version_table,
            [
                'version' => ULTRA_LMS_VERSION,
                'installed_at' => current_time('mysql')
            ]
        );
    }

    /**
     * Set default plugin options
     *
     * @return void
     */
    private static function set_default_options(): void {
        $defaults = [
            'ultra_lms_version' => ULTRA_LMS_VERSION,
            'ultra_lms_installed_at' => current_time('mysql'),
            'ultra_lms_debug_mode' => false,
        ];

        foreach ($defaults as $key => $value) {
            if (false === get_option($key)) {
                add_option($key, $value);
            }
        }
    }

    /**
     * Clear scheduled hooks
     *
     * @return void
     */
    private static function clear_scheduled_hooks(): void {
        // Clear any scheduled cron jobs
        $hooks = [
            'ultra_lms_daily_cron',
            'ultra_lms_hourly_cron',
        ];

        foreach ($hooks as $hook) {
            wp_clear_scheduled_hook($hook);
        }
    }

    /**
     * Get the plugin instance
     *
     * @return Plugin|null
     */
    public function plugin(): ?Plugin {
        return $this->plugin;
    }
}