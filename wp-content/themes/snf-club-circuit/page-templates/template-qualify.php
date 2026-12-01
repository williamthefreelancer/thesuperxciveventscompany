<?php
/**
 * Template Name: Get Qualified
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
			'eyebrow' => __( 'Eligibility gate', 'snf-club-circuit' ),
			'title'   => __( 'Get qualified', 'snf-club-circuit' ),
			'lede'    => __( 'No club membership yet? Start on XCIV Social, attend The Township Backways Route, then use the inquire link we send by email or SMS.', 'snf-club-circuit' ),
			'image'   => snfcc_asset_uri( 'assets/images/reciprocal/the-city-clubs-at-super-ninety-four.webp' ),
			'compact' => true,
		)
	);
	?>

	<section class="snfcc-section">
		<div class="snfcc-frame">
			<div class="snfcc-section__head">
				<p class="snfcc-section__eyebrow"><?php esc_html_e( 'Path', 'snf-club-circuit' ); ?></p>
				<h2 class="snfcc-section__title snfcc-display"><?php esc_html_e( 'How qualification works', 'snf-club-circuit' ); ?></h2>
				<p class="snfcc-section__lede">
					<?php esc_html_e( 'Membership inquiry is invite-only after event attendance. Follow these steps in order.', 'snf-club-circuit' ); ?>
				</p>
			</div>

			<?php get_template_part( 'template-parts/qualify-steps' ); ?>
		</div>
	</section>
</main>
<?php
get_footer();
