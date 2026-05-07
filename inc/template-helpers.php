<?php
/**
 * Reusable template helpers.
 *
 * @package ModernWpStarter
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get an SVG icon from /assets/icons inline (avoids extra HTTP requests).
 *
 * @param string $name Filename without extension.
 * @param array  $args Optional class/aria attributes.
 * @return string Inline SVG markup or empty string.
 */
function mws_icon( string $name, array $args = [] ): string {
	$path = MWS_DIR . '/assets/icons/' . sanitize_file_name( $name ) . '.svg';
	if ( ! file_exists( $path ) ) {
		return '';
	}

	$svg = file_get_contents( $path );

	$class = $args['class'] ?? 'mws-icon';
	$svg   = preg_replace( '/<svg /', '<svg class="' . esc_attr( $class ) . '" ', $svg, 1 );

	return $svg;
}

/**
 * Render a responsive <picture> element from an attachment ID.
 *
 * @param int    $attachment_id Attachment ID.
 * @param string $size          Image size.
 * @param array  $attr          Additional <img> attributes.
 */
function mws_picture( int $attachment_id, string $size = 'large', array $attr = [] ): void {
	if ( ! $attachment_id ) {
		return;
	}

	$default_attr = [
		'loading'  => 'lazy',
		'decoding' => 'async',
	];
	$attr = array_merge( $default_attr, $attr );

	echo wp_get_attachment_image( $attachment_id, $size, false, $attr );
}

/**
 * Output a safe SVG / HTML block from ACF.
 *
 * Wraps wp_kses_post but allows iframes and SVG.
 */
function mws_kses_html( string $html ): string {
	$allowed = wp_kses_allowed_html( 'post' );
	$allowed['svg']    = [ 'class' => true, 'viewbox' => true, 'xmlns' => true, 'fill' => true, 'width' => true, 'height' => true ];
	$allowed['path']   = [ 'd' => true, 'fill' => true, 'stroke' => true ];
	$allowed['iframe'] = [ 'src' => true, 'width' => true, 'height' => true, 'frameborder' => true, 'allow' => true, 'allowfullscreen' => true, 'loading' => true ];
	return wp_kses( $html, $allowed );
}
