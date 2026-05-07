<?php
/**
 * Example REST API Endpoint
 *
 * @package TwitchPressPro/API
 * @version 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class TwitchPressPro_REST_Example_Controller extends \TwitchPressPro\API\REST_Controller {
    
    protected $rest_base = 'example';
    
    public function register_routes() {
        register_rest_route($this->namespace, '/' . $this->rest_base, array(
            array(
                'methods'             => WP_REST_Server::READABLE,
                'callback'            => array($this, 'get_items'),
                'permission_callback' => array($this, 'get_items_permissions_check'),
            ),
        ));
    }
    
    public function get_items($request) {
        return rest_ensure_response(array(
            'status' => 'success',
            'data'   => array('message' => 'TwitchPress Pro REST API is working!')
        ));
    }
}
