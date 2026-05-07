<?php
/**
 * Modern WP Starter Theme — main entry point.
 *
 * Bootstraps the theme by loading focused modules from /inc.
 * Each module owns a single concern (setup, enqueues, security, blocks, helpers).
 *
 * @package ModernWpStarter
 */

defined( 'ABSPATH' ) || exit;

define( 'MWS_VERSION', wp_get_theme()->get( 'Version' ) );
define( 'MWS_DIR', get_template_directory() );
define( 'MWS_URI', get_template_directory_uri() );

/**
 * Load theme modules.
 */
$modules = [
	'inc/setup.php',
	'inc/enqueue.php',
	'inc/security.php',
	'inc/acf-blocks.php',
	'inc/template-helpers.php',
];

foreach ( $modules as $module ) {
	$path = MWS_DIR . '/' . $module;
	if ( file_exists( $path ) ) {
		require_once $path;
	}
}
