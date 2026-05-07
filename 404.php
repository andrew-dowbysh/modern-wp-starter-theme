<?php
/**
 * 404 template.
 *
 * @package ModernWpStarter
 */

get_header();
?>

<section class="error-404 container">
	<h1 class="error-404__title">404</h1>
	<p class="error-404__text">
		<?php esc_html_e( 'The page you are looking for does not exist.', 'modern-wp-starter' ); ?>
	</p>
	<a class="error-404__link" href="<?php echo esc_url( home_url( '/' ) ); ?>">
		<?php esc_html_e( 'Back to home', 'modern-wp-starter' ); ?>
	</a>
</section>

<?php
get_footer();
