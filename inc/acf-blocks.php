<?php
/**
 * ACF Blocks loader.
 *
 * Auto-discovers blocks under /blocks/{name}/block.json and registers them.
 * Each block folder should contain block.json, render.php, and optionally
 * fields.json, style.css, script.js.
 *
 * @package ModernWpStarter
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	if ( ! function_exists( 'acf_register_block_type' ) ) {
		return;
	}

	$blocks_dir = MWS_DIR . '/blocks';
	if ( ! is_dir( $blocks_dir ) ) {
		return;
	}

	$folders = glob( $blocks_dir . '/*', GLOB_ONLYDIR );
	foreach ( $folders as $folder ) {
		$block_json = $folder . '/block.json';
		if ( file_exists( $block_json ) ) {
			register_block_type( $folder );
		}
	}
} );

/**
 * Register a custom block category for theme blocks.
 */
add_filter( 'block_categories_all', function ( $categories ) {
	return array_merge(
		[
			[
				'slug'  => 'mws-blocks',
				'title' => __( 'Theme Blocks', 'modern-wp-starter' ),
				'icon'  => null,
			],
		],
		$categories
	);
} );
