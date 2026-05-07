<?php
/**
 * Single post template.
 *
 * @package ModernWpStarter
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article <?php post_class( 'single-article container' ); ?>>
		<header class="single-article__header">
			<h1 class="single-article__title"><?php the_title(); ?></h1>
			<p class="single-article__meta">
				<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
					<?php echo esc_html( get_the_date() ); ?>
				</time>
				&middot;
				<?php the_author(); ?>
			</p>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="single-article__thumb">
				<?php the_post_thumbnail( 'mws-hero' ); ?>
			</figure>
		<?php endif; ?>

		<div class="single-article__content">
			<?php the_content(); ?>
		</div>
	</article>
	<?php
endwhile;

get_footer();
