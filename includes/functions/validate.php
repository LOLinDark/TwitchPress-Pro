<?php
/**
 * TwitchPress Pro - Validation Functions
 *
 * Functions with strict conditions. Functions here can have unlimited arguments
 * and should not be constrained for the sake for performance. The input should
 * match strict requirements i.e. patterns, limits, dates and times.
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
* Checks if an extension is loaded on the server
* @uses get_loaded_extensions()
* @param string $giving_extension (name of the extension)
* @return boolean 
*/
function twitchpresspro_is_extensionloaded( $giving_extension ){
    $loaded_extensions = get_loaded_extensions();
    foreach( $loaded_extensions as $key => $extension){
        if( $extension == $giving_extension){
            return true;
        }
    }
    return false;
} 
     
/**
* Checks if value is a valid URL (http, https, ftp)
* 1. Does not check if URL is active
* 2. Removes a filename if exists
*
* @uses dirname()
* @param string $url
* @return bool True if valid, false if not a valid URL
*/
function twitchpresspro_is_url( $url ){
    if ( !is_string( $url ) ) {
        return false;
    }
    if ( !preg_match( "/\b(?:(?:https?|ftp):\/\/|www\.)[-a-z0-9+&@#\/%?=~_|!:,.;]*[-a-z0-9+&@#\/%=~_|]/i", $url ) ){
        return false;
    }
    return true;
}
 
/**
* Determines if numeric value is decimal.
* 1. checks if value is actually numeric first
* @returns boolean
*/
function twitchpresspro_is_decimalnumber( $img_url){
    return is_numeric( $img_url ) && floor( $img_url ) != $img_url;    
}
        
/**
* Checks if url has an image extension, does not validate that resource exists
* @returns boolean
*/
function twitchpresspro_is_image_url( $img_url ){
    $img_formats = array( "png", "jpg", "jpeg", "gif", "tiff", "bmp"); 
    $path_info = pathinfo( $img_url );
    if(is_array( $path_info) && isset( $path_info['extension'] ) ){
        if (in_array(strtolower( $path_info['extension'] ), $img_formats) ) {
            return true;
        }
    }
    return false;
}