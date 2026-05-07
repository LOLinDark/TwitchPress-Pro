<?php
/**
 * Plugin Name: TwitchPress Pro
 * Plugin URI: https://www.twitchpress.co
 * Github URI: https://github.com/FifeCIC/twitchpress-pro
 * Description: Premium extension for TwitchPress, providing advanced Twitch integration features for WordPress.
 * Version: 1.0.0
 * Author: Ryan Bayne
 * Author URI: https://www.ryanbayne.uk
 * Requires at least: 4.4
 * Tested up to: 6.9
 * License: GPL3
 * License URI: http://www.gnu.org/licenses/gpl-3.0.txt
 * Domain Path: /i18n/languages/
 *
 * @package TwitchPress_Pro
 * @category Core
 * @author Ryan Bayne
 * @license GNU General Public License, Version 3
 */

 // Exit if accessed directly. 
if ( ! defined( 'ABSPATH' ) ) {exit;}

if ( ! class_exists( 'TwitchPress_Pro' ) ) :

    if ( ! defined( 'TWITCHPRESS_PRO_VERSION' ) ) { define( 'TWITCHPRESS_PRO_VERSION', '1.0.0' ); }
    if ( ! defined( 'TWITCHPRESS_PRO_PLUGIN_FILE' ) ) { define( 'TWITCHPRESS_PRO_PLUGIN_FILE', __FILE__ ); }
    if ( ! defined( 'TWITCHPRESS_PRO_PLUGIN_BASENAME' ) ) { define( 'TWITCHPRESS_PRO_PLUGIN_BASENAME', plugin_basename( __FILE__ ) ); }
    if ( ! defined( 'TWITCHPRESS_PRO_PLUGIN_DIR_PATH' ) ) { define( 'TWITCHPRESS_PRO_PLUGIN_DIR_PATH', plugin_dir_path( __FILE__ ) ); }
    if ( ! defined( 'TWITCHPRESS_PRO_PLUGIN_DIR' ) ) { define( 'TWITCHPRESS_PRO_PLUGIN_DIR', plugin_dir_path( __FILE__ ) ); }
    if ( ! defined( 'TWITCHPRESS_PRO_PLUGIN_URL' ) ) { define( 'TWITCHPRESS_PRO_PLUGIN_URL', plugin_dir_url( __FILE__ ) ); }

    // Composer PSR-4 autoloader — handles all TwitchPress_Pro\ namespaced classes.
    if ( file_exists( TWITCHPRESS_PRO_PLUGIN_DIR_PATH . 'vendor/autoload.php' ) ) {
        require_once TWITCHPRESS_PRO_PLUGIN_DIR_PATH . 'vendor/autoload.php';
    }

    // Load core functions with importance on making them available to third-party.
    require_once( TWITCHPRESS_PRO_PLUGIN_DIR_PATH . 'install.php' );
    include_once( TWITCHPRESS_PRO_PLUGIN_DIR_PATH . 'functions.php' );
    include_once( TWITCHPRESS_PRO_PLUGIN_DIR_PATH . 'deprecated.php' );
    
    // Run the plugin
    include_once( TWITCHPRESS_PRO_PLUGIN_DIR_PATH . 'loader.php' );
                     
endif;