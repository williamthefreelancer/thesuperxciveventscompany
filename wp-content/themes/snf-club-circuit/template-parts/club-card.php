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

$url = snfcc_get_club_url( $club['slug'] );
?>
<article class="snfcc-club-row">
	<div class="snfcc-club-row__media">
		<a href="<?php echo esc_url( $url ); ?>" tabindex="-1" aria-hidden="true">
			<img
				src="<?php echo esc_url( $club['card_image'] ); ?>"
				alt=""
				width="960"
				height="640"
				loading="lazy"
				decoding="async"
			>
		</a>
	</div>
	<div class="snfcc-club-row__body">
		<p class="snfcc-club-row__mark"><?php echo esc_html( $club['mark_label'] ); ?></p>
		<h3 class="snfcc-club-row__title snfcc-display">
			<a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $club['title'] ); ?></a>
		</h3>
		<?php if ( ! empty( $club['scope'] ) ) : ?>
			<p class="snfcc-club-row__scope"><?php echo esc_html( $club['scope'] ); ?></p>
		<?php endif; ?>
		<?php if ( ! empty( $club['lede'] ) ) : ?>
			<p class="snfcc-club-row__lede"><?php echo esc_html( $club['lede'] ); ?></p>
		<?php endif; ?>
		<a class="snfcc-club-row__link" href="<?php echo esc_url( $url ); ?>">
			<?php esc_html_e( 'View club', 'snf-club-circuit' ); ?>
		</a>
	</div>
</article>
