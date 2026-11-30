<?php
/**
 * Template Name: Reciprocity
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
			'eyebrow'   => __( 'Membership reciprocal programs', 'snf-club-circuit' ),
			'title'     => __( 'Reciprocity', 'snf-club-circuit' ),
			'lede'      => __( 'Credentials that travel the circuit — four clubs, one standard, no open guestlist.', 'snf-club-circuit' ),
			'image'     => snfcc_asset_uri( 'assets/images/events/home-hero.webp' ),
			'cta_label' => __( 'Inquire', 'snf-club-circuit' ),
			'cta_url'   => snfcc_get_page_url( 'inquire' ),
			'compact'   => true,
		)
	);
	?>

	<section class="snfcc-section">
		<div class="snfcc-frame">
			<div class="snfcc-section__head">
				<p class="snfcc-section__eyebrow"><?php esc_html_e( 'The standard', 'snf-club-circuit' ); ?></p>
				<h2 class="snfcc-section__title snfcc-display"><?php esc_html_e( 'How membership travels', 'snf-club-circuit' ); ?></h2>
				<p class="snfcc-section__lede">
					<?php esc_html_e( 'This site is the official club website for SUPER NINETY FOUR membership reciprocal programs only.', 'snf-club-circuit' ); ?>
				</p>
			</div>

			<ol class="snfcc-steps">
				<li>
					<h3 class="snfcc-display"><?php esc_html_e( 'Clear one desk', 'snf-club-circuit' ); ?></h3>
					<p><?php esc_html_e( 'Consideration starts with a club on the circuit. The desk holds the standard so you do not police the guestlist yourself.', 'snf-club-circuit' ); ?></p>
				</li>
				<li>
					<h3 class="snfcc-display"><?php esc_html_e( 'Carry credentials', 'snf-club-circuit' ); ?></h3>
					<p><?php esc_html_e( 'Approved members move between The Badlands Bra Club, The Clubs at Back Creek, The Clubs at Wyoma Square, and The City Clubs at SUPER NINETY FOUR under reciprocity — not a public ticket dump.', 'snf-club-circuit' ); ?></p>
				</li>
				<li>
					<h3 class="snfcc-display"><?php esc_html_e( 'Stay closed-room', 'snf-club-circuit' ); ?></h3>
					<p><?php esc_html_e( 'Discretion travels with you. Loud rooms and open lists stay outside the circuit.', 'snf-club-circuit' ); ?></p>
				</li>
			</ol>

			<p style="margin-top:2rem;">
				<a class="snfcc-btn snfcc-btn--solid" href="<?php echo esc_url( snfcc_get_page_url( 'inquire' ) ); ?>">
					<?php esc_html_e( 'Request consideration', 'snf-club-circuit' ); ?>
				</a>
			</p>
		</div>
	</section>
</main>
<?php
get_footer();
