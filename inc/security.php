<?php
/**
 * Security & cleanup — remove WP fingerprints, disable XML-RPC, harden REST.
 *
 * @package ModernWpStarter
 */

defined( 'ABSPATH' ) || exit;

// Remove WordPress version from <head> and feeds.
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

// Remove version query strings from styles/scripts.
add_filter( 'style_loader_src', 'mws_strip_version_query', 9999 );
add_filter( 'script_loader_src', 'mws_strip_version_query', 9999 );
function mws_strip_version_query( $src ) {
	if ( strpos( $src, 'ver=' ) ) {
		$src = remove_query_arg( 'ver', $src );
	}
	return $src;
}

// Remove emoji bloat.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );

// Remove RSD, wlwmanifest, shortlinks.
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );

// Disable XML-RPC entirely.
add_filter( 'xmlrpc_enabled', '__return_false' );

// Hide login errors (don't leak whether username exists).
add_filter( 'login_errors', function () {
	return __( 'Invalid credentials.', 'modern-wp-starter' );
} );

// Disable REST API user enumeration for unauthenticated requests.
add_filter( 'rest_endpoints', function ( $endpoints ) {
	if ( ! is_user_logged_in() ) {
		unset( $endpoints['/wp/v2/users'] );
		unset( $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
	}
	return $endpoints;
} );
