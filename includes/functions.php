<?php
/**
 * Plugin helper functions
 *
 * @package UltraLMS
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Get the main plugin instance
 *
 * @return \UltraLMS\Core\Plugin|null
 */
function ultra_lms() {
    return \UltraLMS\Core\Plugin::get_instance();
}

/**
 * Get plugin asset URL
 *
 * @param string $path Asset path relative to assets directory
 * @return string
 */
function ultra_lms_asset_url(string $path = ''): string {
    return ultra_lms()->url('assets/' . $path);
}

/**
 * Get plugin directory path
 *
 * @param string $path Path relative to plugin directory
 * @return string
 */
function ultra_lms_path(string $path = ''): string {
    return ultra_lms()->path($path);
}

/**
 * Check if we're in debug mode
 *
 * @return bool
 */
function ultra_lms_is_debug(): bool {
    return ultra_lms()->is_debug();
}

/**
 * Log debug information
 *
 * @param mixed $data Data to log
 * @param string $context Log context
 * @return void
 */
function ultra_lms_log($data, string $context = 'Ultra LMS'): void {
    if (!ultra_lms_is_debug()) {
        return;
    }

    if (is_array($data) || is_object($data)) {
        $data = print_r($data, true);
    }

    error_log("[$context] " . $data);
}

/**
 * Get plugin template path
 *
 * @param string $template Template name
 * @return string
 */
function ultra_lms_template_path(string $template): string {
    $theme_path = get_stylesheet_directory() . '/ultra-lms/' . $template;

    if (file_exists($theme_path)) {
        return $theme_path;
    }

    return ultra_lms_path('templates/' . $template);
}

/**
 * Include a template with data
 *
 * @param string $template Template name
 * @param array $data Data to pass to template
 * @return void
 */
function ultra_lms_get_template(string $template, array $data = []): void {
    $template_path = ultra_lms_template_path($template);

    if (file_exists($template_path)) {
        extract($data);
        include $template_path;
    }
}