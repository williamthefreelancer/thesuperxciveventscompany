<?php
/**
 * Full-bleed hero.
 *
 * @package SNF_Club_Circuit
 *
 * @var array $args {
 *   @type string $title
 *   @type string $lede
 *   @type string $eyebrow
 *   @type string $image
 *   @type string $image_alt
 *   @type string $cta_label
 *   @type string $cta_url
 *   @type bool   $compact
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args = wp_parse_args(
	$args ?? array(),
	array(
		'title'     => get_bloginfo( 'name' ),
		'lede'      => '',
		'eyebrow'   => '',
		'image'     => snfcc_asset_uri( 'assets/images/events/home-hero.webp' ),
		'image_alt' => '',
		'cta_label' => '',
		'cta_url'   => '',
		'compact'   => false,
	)
);

$classes = 'snfcc-hero';
if ( ! empty( $args['compact'] ) ) {
	$classes .= ' snfcc-hero--compact';
}
?>
<section class="<?php echo esc_attr( $classes ); ?>" aria-label="<?php echo esc_attr( wp_strip_all_tags( $args['title'] ) ); ?>">
	<?php if ( ! empty( $args['image'] ) ) : ?>
		<img
			class="snfcc-hero__media"
			src="<?php echo esc_url( $args['image'] ); ?>"
			alt="<?php echo esc_attr( $args['image_alt'] ); ?>"
			width="1920"
			height="1080"
			decoding="async"
			<?php echo empty( $args['compact'] ) ? 'fetchpriority="high"' : ''; ?>
		>
	<?php endif; ?>
	<div class="snfcc-hero__veil" aria-hidden="true"></div>
	<div class="snfcc-frame snfcc-hero__inner">
		<?php if ( ! empty( $args['eyebrow'] ) ) : ?>
			<p class="snfcc-hero__eyebrow"><?php echo esc_html( $args['eyebrow'] ); ?></p>
		<?php endif; ?>
		<h1 class="snfcc-hero__title snfcc-display"><?php echo esc_html( $args['title'] ); ?></h1>
		<?php if ( ! empty( $args['lede'] ) ) : ?>
			<p class="snfcc-hero__lede"><?php echo esc_html( $args['lede'] ); ?></p>
		<?php endif; ?>
		<?php if ( ! empty( $args['cta_label'] ) && ! empty( $args['cta_url'] ) ) : ?>
			<a class="snfcc-btn snfcc-btn--solid" href="<?php echo esc_url( $args['cta_url'] ); ?>">
				<?php echo esc_html( $args['cta_label'] ); ?>
			</a>
		<?php endif; ?>
	</div>
</section>
