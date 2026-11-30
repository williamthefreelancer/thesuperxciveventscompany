<?php
/**
 * Club row on the home hub.
 *
 * @package SNF_Club_Circuit
 *
 * @var array $args Club definition.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$club = wp_parse_args(
	$args ?? array(),
	array(
		'slug'       => '',
		'title'      => '',
		'mark_label' => '',
		'scope'      => '',
		'lede'       => '',
		'card_image' => '',
	)
);
?>
<article class="snfcc-club-row">
	<div class="snfcc-club-row__media">
		<img
			src="<?php echo esc_url( $club['card_image'] ); ?>"
			alt=""
			width="960"
			height="640"
			loading="lazy"
			decoding="async"
		>
	</div>
	<div class="snfcc-club-row__body">
		<p class="snfcc-club-row__mark"><?php echo esc_html( $club['mark_label'] ); ?></p>
		<h3 class="snfcc-club-row__title snfcc-display"><?php echo esc_html( $club['title'] ); ?></h3>
		<?php if ( ! empty( $club['scope'] ) ) : ?>
			<p class="snfcc-club-row__scope"><?php echo esc_html( $club['scope'] ); ?></p>
		<?php endif; ?>
		<?php if ( ! empty( $club['lede'] ) ) : ?>
			<p class="snfcc-club-row__lede"><?php echo esc_html( $club['lede'] ); ?></p>
		<?php endif; ?>
	</div>
</article>
