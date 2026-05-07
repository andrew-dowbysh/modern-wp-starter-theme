<?php
/**
 * Hero block render template.
 *
 * @package ModernWpStarter
 *
 * @var array  $block ACF block data.
 * @var string $content Inner content.
 * @var bool   $is_preview Editor preview flag.
 */

$heading    = get_field( 'heading' ) ?: __( 'Your headline goes here', 'modern-wp-starter' );
$subheading = get_field( 'subheading' );
$cta        = get_field( 'cta' );
$bg_image   = get_field( 'background_image' );

$class_name = 'block-hero';
if ( ! empty( $block['className'] ) ) {
	$class_name .= ' ' . $block['className'];
}
if ( ! empty( $block['align'] ) ) {
	$class_name .= ' align' . $block['align'];
}
?>

<section class="<?php echo esc_attr( $class_name ); ?>"
	<?php if ( $bg_image && ! empty( $bg_image['url'] ) ) : ?>
		style="background-image: url('<?php echo esc_url( $bg_image['url'] ); ?>');"
	<?php endif; ?>
>
	<div class="block-hero__inner">
		<h1 class="block-hero__heading"><?php echo esc_html( $heading ); ?></h1>
		<?php if ( $subheading ) : ?>
			<p class="block-hero__subheading"><?php echo esc_html( $subheading ); ?></p>
		<?php endif; ?>
		<?php if ( $cta && ! empty( $cta['url'] ) ) : ?>
			<a class="block-hero__cta button"
				href="<?php echo esc_url( $cta['url'] ); ?>"
				target="<?php echo esc_attr( $cta['target'] ?: '_self' ); ?>"
				rel="<?php echo $cta['target'] === '_blank' ? 'noopener noreferrer' : ''; ?>"
			>
				<?php echo esc_html( $cta['title'] ); ?>
			</a>
		<?php endif; ?>
	</div>
</section>
