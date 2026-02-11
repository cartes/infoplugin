<?php
/**
 * Plugin Name: InfoPress
 * Plugin URI: https://infopress.test
 * Description: Create and manage interactive infographics directly in WordPress.
 * Version: 1.0.0
 * Author: InfoPress Team
 * License: GPL2
 */

if (!defined('ABSPATH')) {
    exit;
}

define('INFOPRESS_VERSION', '1.0.0');
define('INFOPRESS_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('INFOPRESS_PLUGIN_URL', plugin_dir_url(__FILE__));

// Manual Autoloader
require_once INFOPRESS_PLUGIN_DIR . 'includes/Admin/SettingsPage.php';
require_once INFOPRESS_PLUGIN_DIR . 'includes/Services/ApiService.php';

class InfoPress {
    private static $instance = null;

    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        // Initialize Hooks
        add_action('admin_menu', [$this, 'add_admin_menu']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_scripts']);
        add_shortcode('infopress_chart', [$this, 'render_shortcode']);
        
        // Init Admin
        new \InfoPress\Admin\SettingsPage();
    }

    public function add_admin_menu() {
        add_menu_page(
            'InfoPress',
            'InfoPress',
            'manage_options',
            'infopress',
            [$this, 'render_dashboard'],
            'dashicons-chart-bar',
            25
        );
    }

    public function render_dashboard() {
        echo '<div class="wrap"><h1>InfoPress Dashboard</h1><p>Welcome to InfoPress. Configure your API connection in Settings.</p></div>';
    }

    public function enqueue_admin_scripts($hook) {
        if ($hook != 'toplevel_page_infopress') {
            return;
        }
        // Enqueue styles/scripts here
    }

    public function render_shortcode($atts) {
        $atts = shortcode_atts(['id' => 0], $atts, 'infopress_chart');
        
        if (!$atts['id']) {
            return '<!-- InfoPress: No Chart ID provided -->';
        }

        $api = new \InfoPress\Services\ApiService();
        $base_url = get_option('infopress_public_url', 'http://localhost:8080/api');
        
        // Return iframe or div container
        // We strip /api from base_url to get the frontend/embed URL if different, 
        // for now assuming Laravel serves embed at /api/charts/{id}/embed or similar.
        // Actually, embed is usually a public web route, not API json.
        // Let's assume the API returns the HTML or we point to a web route.
        // Based on ChartController::embed, it returns JSON data.
        // We probably need a frontend player or a specific embed view.
        // For Phase 11, let's point to the API embed endpoint which currently returns JSON, 
        // but ideally should return an HTML view or the JS player to render it.
        // Re-reading ChartController::publish, it generates: <div id="..."></div><script src="/api/charts/{id}/embed.js"></script>
        // So we should output that.
        
        // Let's use the logic from the controller:
        $api_root = str_replace('/api', '', $base_url); // simple hack
        
        return sprintf(
            '<div id="infopress-chart-%1$d" data-chart-id="%1$d"></div><script src="%2$s/api/charts/%1$d/embed"></script>',
            $atts['id'],
            $api_root
        );
    }
}

// Initialize Plugin
function infopress_init() {
    InfoPress::get_instance();
}
add_action('plugins_loaded', 'infopress_init');
