<?php

namespace InfoPress\Services;

class ApiService {
    private $api_url;
    private $api_token;

    public function __construct() {
        $this->api_url = get_option('infopress_api_url');
        $this->api_token = get_option('infopress_api_token');
    }

    public function get_chart($chart_id) {
        if (!$this->api_url || !$this->api_token) {
            return new \WP_Error('no_config', 'InfoPress API configuration missing');
        }

        $response = wp_remote_get("{$this->api_url}/charts/{$chart_id}/embed", [
            'headers' => [
                'X-API-TOKEN' => $this->api_token,
                'Accept' => 'application/json'
            ]
        ]);

        if (is_wp_error($response)) {
            return $response;
        }

        $code = wp_remote_retrieve_response_code($response);
        if ($code !== 200) {
            return new \WP_Error('api_error', "API Error: {$code}");
        }

        return json_decode(wp_remote_retrieve_body($response), true);
    }
}
