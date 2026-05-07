<?php
/**
 * Main fallback template.
 *
 * @package ModernWpStarter
 */

get_header();
?>

<div class="container">
	<?php if ( have_posts() ) : ?>
		<div class="post-list">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content', get_post_type() );
			endwhile;
			?>
		</div>

		<?php
		the_posts_pagination( [
			'prev_text' => __( 'Previous', 'modern-wp-starter' ),
			'next_text' => __( 'Next', 'modern-wp-starter' ),
		] );
		?>
	<?php else : ?>
		<p><?php esc_html_e( 'Nothing found.', 'modern-wp-starter' ); ?></p>
	<?php endif; ?>
</div>

<?php
get_footer();
