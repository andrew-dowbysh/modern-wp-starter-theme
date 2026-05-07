<?php
/**
 * Theme setup — supports, menus, image sizes.
 *
 * @package ModernWpStarter
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'modern-wp-starter', MWS_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'html5', [
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	] );
	add_theme_support( 'custom-logo', [
		'height'      => 80,
		'width'       => 240,
		'flex-height' => true,
		'flex-width'  => true,
	] );

	register_nav_menus( [
		'primary' => __( 'Primary Menu', 'modern-wp-starter' ),
		'footer'  => __( 'Footer Menu', 'modern-wp-starter' ),
	] );

	add_image_size( 'mws-card', 600, 400, true );
	add_image_size( 'mws-hero', 1920, 1080, true );

	add_editor_style( 'assets/dist/editor.css' );
} );

/**
 * Disable Gutenberg block patterns from WP.org directory (optional, for cleaner UX).
 */
add_action( 'after_setup_theme', function () {
	remove_theme_support( 'core-block-patterns' );
} );
