<?php
/**
 * TwitchPress Pro - Deprecated Functions
 *
 * Please add the WordPress core function for triggering and error if a
 * depreciated function is used. 
 * 
 * Use: _deprecated_function( 'twitchpresspro_function_called', '2.1', 'twitchpresspro_replacement_function' );  
 *
 * @author   Ryan Bayne
 * @category Core
 * @package  TwitchPressPro/Core
 * @since    1.0.0
 */
 
if ( ! defined( 'ABSPATH' ) ) {
    exit;
} 
  
/**
 * @deprecated example only
 */
function twitchpresspro_function_called() {
    _deprecated_function( 'twitchpresspro_function_called', '2.1', 'twitchpresspro_replacement_function' );
    //twitchpresspro_replacement_function();
}