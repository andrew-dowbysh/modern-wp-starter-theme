<?php
/**
 * Site footer.
 *
 * @package ModernWpStarter
 */
?>
</main><!-- #content -->

<footer class="site-footer">
	<div class="site-footer__inner">
		<p class="site-footer__copy">
			&copy; <?php echo esc_html( date( 'Y' ) ); ?>
			<?php echo esc_html( get_bloginfo( 'name' ) ); ?>
		</p>

		<?php
		if ( has_nav_menu( 'footer' ) ) {
			wp_nav_menu( [
				'theme_location' => 'footer',
				'container'      => false,
				'menu_class'     => 'site-footer__nav',
				'depth'          => 1,
			] );
		}
		?>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
