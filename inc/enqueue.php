<?php
/**
 * Asset enqueueing — works with Vite manifest in production.
 *
 * In dev mode, set MWS_VITE_DEV in wp-config.php to true and run `npm run dev`.
 * In production, run `npm run build` and the manifest will be auto-loaded.
 *
 * @package ModernWpStarter
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', function () {
	$is_dev = defined( 'MWS_VITE_DEV' ) && MWS_VITE_DEV === true;

	if ( $is_dev ) {
		// Dev: load directly from Vite dev server.
		wp_enqueue_script(
			'vite-client',
			'http://localhost:5173/@vite/client',
			[],
			null,
			true
		);
		wp_enqueue_script(
			'mws-main',
			'http://localhost:5173/assets/js/main.js',
			[],
			null,
			true
		);
		return;
	}

	// Production: use compiled manifest.
	$manifest_path = MWS_DIR . '/assets/dist/.vite/manifest.json';

	if ( ! file_exists( $manifest_path ) ) {
		return;
	}

	$manifest = json_decode( file_get_contents( $manifest_path ), true );
	$entry    = $manifest['assets/js/main.js'] ?? null;

	if ( ! $entry ) {
		return;
	}

	wp_enqueue_script(
		'mws-main',
		MWS_URI . '/assets/dist/' . $entry['file'],
		[],
		MWS_VERSION,
		true
	);

	if ( ! empty( $entry['css'] ) ) {
		foreach ( $entry['css'] as $css_file ) {
			wp_enqueue_style(
				'mws-main-' . sanitize_title( $css_file ),
				MWS_URI . '/assets/dist/' . $css_file,
				[],
				MWS_VERSION
			);
		}
	}
} );

/**
 * Add type="module" to Vite scripts.
 */
add_filter( 'script_loader_tag', function ( $tag, $handle ) {
	$module_handles = [ 'mws-main', 'vite-client' ];
	if ( in_array( $handle, $module_handles, true ) ) {
		return str_replace( '<script ', '<script type="module" ', $tag );
	}
	return $tag;
}, 10, 2 );
