<?php
/**
 * TwitchPress Pro - Core Functions
 *
 * Place a function here when it is doesn't make sense in other files or needs
 * to be obviously available to third-party developers. 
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
 * is_ajax - Returns true when the page is loaded via ajax.
 * 
 * The DOING_AJAX constant is set by WordPress.
 * 
 * @return bool
 */
function twitchpresspro_is_ajax() {          
    return defined( 'DOING_AJAX' );
}
    
/**
* Check if the home URL (stored during WordPress installation) is HTTPS. 
* If it is, we don't need to do things such as 'force ssl'.
*
* @return bool
*/
function twitchpresspro_is_https() {
    if ( function_exists( 'get_option' ) ) {
        return false !== strstr( get_option( 'home' ), 'https:' );
    }
    return false;
}

/**
* Determine if on the dashboard page. 
* 
* $current_screen is not set early enough for calling in some actions. So use this
* function instead.
*/
function twitchpresspro_is_dashboard() {
    global $pagenow;
    // method one: check $pagenow value which could be "index.php" and that means the dashboard
    if ( isset( $pagenow ) && $pagenow == 'index.php' ) {
        return true;
    }
    // method two: fallback to checking the request URI
    if ( isset( $_SERVER['REQUEST_URI'] ) && strpos( $_SERVER['REQUEST_URI'], 'wp-admin/index.php' ) !== false ) {
        return true;
    }
    return false;
}

/**
* Use to check for Ajax or XMLRPC request. Use this function to avoid
* running none urgent tasks during existing operations and demanding requests.
*/
function twitchpresspro_is_background_process() {
    if (
        ( isset( $_SERVER['SCRIPT_FILENAME'] ) &&
            'wp-login.php' === basename( function_exists('sanitize_text_field') ? sanitize_text_field( function_exists('wp_unslash') ? wp_unslash( $_SERVER['SCRIPT_FILENAME'] ) : $_SERVER['SCRIPT_FILENAME'] ) : $_SERVER['SCRIPT_FILENAME'] ) )
        || ( defined( 'XMLRPC_REQUEST' ) && XMLRPC_REQUEST )
        || ( defined( 'DOING_CRON' ) && DOING_CRON )
        || ( defined( 'DOING_AJAX' ) && DOING_AJAX )
    ) {
        return true;
    }
    return false;
}

/**
 * Output any queued javascript code in the footer.
 */
function twitchpresspro_print_js() {
    global $twitchpresspro_queued_js;

    if ( ! empty( $twitchpresspro_queued_js ) ) {
        // Sanitize if possible.
        if ( function_exists( 'wp_check_invalid_utf8' ) ) {
            $twitchpresspro_queued_js = wp_check_invalid_utf8( $twitchpresspro_queued_js );
        }
        $twitchpresspro_queued_js = preg_replace( '/&#(x)?0*(?(1)27|39);?/i', "'", $twitchpresspro_queued_js );
        $twitchpresspro_queued_js = str_replace( "\r", '', $twitchpresspro_queued_js );

        $js = "<!-- TwitchPress Pro JavaScript -->\n<script type=\"text/javascript\">\njQuery(function($) { $twitchpresspro_queued_js });\n</script>\n";

        if ( function_exists( 'apply_filters' ) && function_exists( 'wp_kses' ) ) {
            echo wp_kses( apply_filters( 'twitchpresspro_queued_js', $js ), array(
                'script' => array( 'type' => array() )
            ) );
        } else {
            echo $js;
        }

        unset( $twitchpresspro_queued_js );
    }
}

/**
 * Display a WordPress Seed help tip.
 *
 * @since  2.5.0
 *
 * @param  string $tip        Help tip text
 * @param  bool   $allow_html Allow sanitized HTML if true or escape
 * @return string
 */
function twitchpresspro_help_tip( $tip, $allow_html = false ) {
    if ( $allow_html ) {
        if ( function_exists( 'twitchpresspro_sanitize_tooltip' ) ) {
            $tip = twitchpresspro_sanitize_tooltip( $tip );
        }
    } else {
        if ( function_exists( 'esc_attr' ) ) {
            $tip = esc_attr( $tip );
        }
    }
    return '<span class="twitchpresspro-help-tip" data-tip="' . $tip . '"></span>';
}

/**
 * Queue some JavaScript code to be output in the footer.
 *
 * @param string $code
 */
function twitchpresspro_enqueue_js( $code ) {
    global $twitchpresspro_queued_js;

    if ( empty( $twitchpresspro_queued_js ) ) {
        $twitchpresspro_queued_js = '';
    }

    $twitchpresspro_queued_js .= "\n" . $code . "\n";
}

/**
 * Check if developer mode is enabled
 *
 * @return bool
 */
function twitchpresspro_is_developer_mode() {
    return defined('TWITCHPRESSPRO_DEV_MODE') && TWITCHPRESSPRO_DEV_MODE;
}