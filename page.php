<?php
/**
 * Page template.
 *
 * @package ModernWpStarter
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article <?php post_class( 'page-article' ); ?>>
		<header class="page-article__header container">
			<h1 class="page-article__title"><?php the_title(); ?></h1>
		</header>

		<div class="page-article__content">
			<?php the_content(); ?>
		</div>
	</article>
	<?php
endwhile;

get_footer();
