<?php
/**
 * Template Name: Inquire
 * Template Post Type: page
 *
 * @package SNF_Club_Circuit
 */

get_header();
?>
<main id="main">
	<?php
	get_template_part(
		'template-parts/hero',
		null,
		array(
			'eyebrow'   => __( 'Closed circuit', 'snf-club-circuit' ),
			'title'     => __( 'Inquire', 'snf-club-circuit' ),
			'lede'      => __( 'Request consideration for reciprocal membership. Seats are limited.', 'snf-club-circuit' ),
			'image'     => snfcc_asset_uri( 'assets/images/reciprocal/the-city-clubs-at-super-ninety-four.webp' ),
			'compact'   => true,
		)
	);
	?>

	<section class="snfcc-section">
		<div class="snfcc-frame">
			<div class="snfcc-section__head">
				<p class="snfcc-section__eyebrow"><?php esc_html_e( 'Desk', 'snf-club-circuit' ); ?></p>
				<h2 class="snfcc-section__title snfcc-display"><?php esc_html_e( 'Send an inquiry', 'snf-club-circuit' ); ?></h2>
				<p class="snfcc-section__lede">
					<?php
					if ( function_exists( 'snfcc_can_access_inquire_form' ) && snfcc_can_access_inquire_form() ) {
						esc_html_e( 'Tell us which club you are considering. Or call 980-461-9980.', 'snf-club-circuit' );
					} else {
						esc_html_e( 'Inquiry opens after you attend The Township Backways Route on XCIV Social and receive your invite link.', 'snf-club-circuit' );
					}
					?>
				</p>
			</div>
			<?php get_template_part( 'template-parts/inquire-form' ); ?>
		</div>
	</section>
</main>
<?php
get_footer();
