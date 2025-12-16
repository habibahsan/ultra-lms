<?php
/**
 * Main Plugin Class
 *
 * @package UltraLMS
 */

namespace UltraLMS\Core;

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Main plugin class that orchestrates all components
 */
class Plugin {
    /**
     * Plugin instance
     *
     * @var Plugin|null
     */
    private static $instance = null;

    /**
     * Dependency container
     *
     * @var Container
     */
    private $container;

    /**
     * Get plugin instance
     *
     * @return Plugin
     */
    public static function get_instance(): Plugin {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     */
    private function __construct() {
        $this->container = new Container();
        $this->init();
    }

    /**
     * Initialize the plugin
     *
     * @return void
     */
    private function init(): void {
        // Initialize core components
        add_action('init', [$this, 'init_hooks']);

        // Register activation/deactivation hooks
        $this->register_lifecycle_hooks();

        // Load modules
        $this->load_modules();
    }

    /**
     * Initialize WordPress hooks
     *
     * @return void
     */
    public function init_hooks(): void {
        // Add initialization actions here
        do_action('ultra_lms_init');
    }

    /**
     * Register plugin lifecycle hooks
     *
     * @return void
     */
    private function register_lifecycle_hooks(): void {
        // These will be called by Bootstrap
    }

    /**
     * Load plugin modules
     *
     * @return void
     */
    private function load_modules(): void {
        // Modules will be loaded here
    }

    /**
     * Get the dependency container
     *
     * @return Container
     */
    public function container(): Container {
        return $this->container;
    }

    /**
     * Get plugin version
     *
     * @return string
     */
    public function version(): string {
        return ULTRA_LMS_VERSION;
    }

    /**
     * Check if in debug mode
     *
     * @return bool
     */
    public function is_debug(): bool {
        return ULTRA_LMS_DEBUG;
    }

    /**
     * Get plugin directory path
     *
     * @param string $path Optional path to append
     * @return string
     */
    public function path(string $path = ''): string {
        return ULTRA_LMS_PLUGIN_DIR . $path;
    }

    /**
     * Get plugin URL
     *
     * @param string $path Optional path to append
     * @return string
     */
    public function url(string $path = ''): string {
        return ULTRA_LMS_PLUGIN_URL . $path;
    }

    /**
     * Prevent cloning
     */
    private function __clone() {}

    /**
     * Prevent unserialization
     */
    public function __wakeup() {
        throw new \Exception('Cannot unserialize singleton');
    }
}