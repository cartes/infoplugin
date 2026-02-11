<?php

namespace InfoPress\Admin;

class SettingsPage {
    public function __construct() {
        add_action('admin_init', [$this, 'register_settings']);
        add_action('admin_menu', [$this, 'add_settings_page']);
    }

    public function add_settings_page() {
        add_submenu_page(
            'infopress',
            'Settings',
            'Settings',
            'manage_options',
            'infopress-settings',
            [$this, 'render_settings_page']
        );
    }

    public function register_settings() {
        register_setting('infopress_options', 'infopress_api_url', [
            'type' => 'string',
            'sanitize_callback' => 'esc_url_raw',
            'default' => 'http://localhost:8088/api'
        ]);

        register_setting('infopress_options', 'infopress_api_token', [
            'type' => 'string',
            'sanitize_callback' => 'sanitize_text_field'
        ]);

        register_setting('infopress_options', 'infopress_public_url', [
            'type' => 'string',
            'sanitize_callback' => 'esc_url_raw',
            'default' => 'http://localhost:8080/api'
        ]);

        add_settings_section(
            'infopress_api_section',
            'API Configuration',
            null,
            'infopress-settings'
        );

        add_settings_field(
            'infopress_api_url',
            'Internal API URL (Docker/Server)',
            [$this, 'render_api_url_field'],
            'infopress-settings',
            'infopress_api_section'
        );

        add_settings_field(
            'infopress_public_url',
            'Public API URL (Frontend/Browser)',
            [$this, 'render_public_url_field'],
            'infopress-settings',
            'infopress_api_section'
        );

        add_settings_field(
            'infopress_api_token',
            'API Token',
            [$this, 'render_api_token_field'],
            'infopress-settings',
            'infopress_api_section'
        );
    }

    public function render_api_url_field() {
        $value = get_option('infopress_api_url');
        echo "<input type='url' name='infopress_api_url' value='" . esc_attr($value) . "' class='regular-text' />";
        echo "<p class='description'>The internal URL for server-to-server communication (e.g., http://infopress_laravel:8080/api)</p>";
    }

    public function render_public_url_field() {
        $value = get_option('infopress_public_url');
        echo "<input type='url' name='infopress_public_url' value='" . esc_attr($value) . "' class='regular-text' />";
        echo "<p class='description'>The public URL reachable by the browser (e.g., http://localhost:8080/api)</p>";
    }

    public function render_api_token_field() {
        $value = get_option('infopress_api_token');
        echo "<input type='password' name='infopress_api_token' value='" . esc_attr($value) . "' class='regular-text' />";
        echo "<p class='description'>Your API Access Token (X-API-TOKEN)</p>";
    }

    public function render_settings_page() {
        ?>
        <div class="wrap">
            <h1>InfoPress Settings</h1>
            <form method="post" action="options.php">
                <?php
                settings_fields('infopress_options');
                do_settings_sections('infopress-settings');
                submit_button();
                ?>
            </form>
        </div>
        <?php
    }
}
