<?php
/**
 * Reusable post card.
 *
 * @package ModernWpStarter
 */
?>
<article <?php post_class( 'post-card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="post-card__media" href="<?php the_permalink(); ?>">
			<?php the_post_thumbnail( 'mws-card', [ 'loading' => 'lazy', 'decoding' => 'async' ] ); ?>
		</a>
	<?php endif; ?>

	<div class="post-card__body">
		<h2 class="post-card__title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h2>
		<p class="post-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<a class="post-card__more" href="<?php the_permalink(); ?>">
			<?php esc_html_e( 'Read more', 'modern-wp-starter' ); ?>
		</a>
	</div>
</article>
