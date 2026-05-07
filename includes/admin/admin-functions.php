<?php
/**
 * TwitchPress Pro - Admin Only Functions
 *
 * @author   Ryan Bayne
 * @category Admin
 * @package  TwitchPressPro/Admin
 * @since    1.0.0
 */
 
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Get all WordPress TwitchPress Pro screen ids.
 *
 * @return array
 */
function twitchpresspro_get_screen_ids() {
    $screen_ids = array(
        'toplevel_page_twitchpresspro',
        'twitchpresspro_page_twitchpresspro-settings',
    );

    return apply_filters( 'twitchpresspro_screen_ids', $screen_ids );
}
