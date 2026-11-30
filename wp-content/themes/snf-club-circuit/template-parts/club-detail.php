<?php
/**
 * Club detail body.
 *
 * @package SNF_Club_Circuit
 *
 * @var array $args Club definition.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$club = $args ?? array();
?>
<section class="snfcc-club-detail">
	<div class="snfcc-frame snfcc-club-detail__grid">
		<div class="snfcc-club-detail__about">
			<?php if ( ! empty( $club['scope'] ) ) : ?>
				<p class="snfcc-club-detail__scope"><?php echo esc_html( $club['scope'] ); ?></p>
			<?php endif; ?>
			<h2 class="snfcc-display"><?php echo esc_html( $club['about_title'] ?? '' ); ?></h2>
			<p><?php echo esc_html( $club['about_body'] ?? '' ); ?></p>
			<p class="snfcc-club-detail__note">
				<?php esc_html_e( 'Membership credentials on this circuit travel by reciprocity across The Badlands Bra Club, The Clubs at Back Creek, The Clubs at Wyoma Square, and The City Clubs at SUPER NINETY FOUR — strictly those programs only.', 'snf-club-circuit' ); ?>
			</p>
			<a class="snfcc-btn snfcc-btn--solid" href="<?php echo esc_url( snfcc_get_page_url( 'inquire' ) ); ?>">
				<?php esc_html_e( 'Request consideration', 'snf-club-circuit' ); ?>
			</a>
		</div>
		<div>
			<?php if ( ! empty( $club['card_image'] ) ) : ?>
				<img
					src="<?php echo esc_url( $club['card_image'] ); ?>"
					alt="<?php echo esc_attr( $club['title'] ?? '' ); ?>"
					width="960"
					height="720"
					loading="lazy"
					decoding="async"
				>
			<?php endif; ?>
		</div>
	</div>
</section>
