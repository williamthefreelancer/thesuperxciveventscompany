<?php
/**
 * Front page — reciprocal club hub.
 *
 * @package SNF_Club_Circuit
 */

get_header();

$portal_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/my-account/' );
$hero_args  = array(
	'eyebrow'   => __( 'Club Circuit · Private events', 'snf-club-circuit' ),
	'title'     => __( 'The official club circuit', 'snf-club-circuit' ),
	'lede'      => __( 'The events & membership circuit for highly probable principals — credentials that travel across four reciprocal clubs.', 'snf-club-circuit' ),
	'image'     => snfcc_asset_uri( 'assets/images/events/home-hero.webp' ),
	'image_alt' => '',
);

if ( is_user_logged_in() ) {
	$hero_args['cta_label'] = __( 'Portal', 'snf-club-circuit' );
	$hero_args['cta_url']   = $portal_url;
} else {
	$hero_args['cta_label']           = __( 'Inquire', 'snf-club-circuit' );
	$hero_args['cta_url']             = snfcc_get_page_url( 'inquire' );
	$hero_args['cta_secondary_label'] = __( 'Member Login', 'snf-club-circuit' );
	$hero_args['cta_secondary_url']   = snfcc_get_page_url( 'member-login' );
}
?>
<main id="main">
	<?php
	get_template_part( 'template-parts/hero', null, $hero_args );
	?>

	<section id="clubs" class="snfcc-section snfcc-section--grad">
		<div class="snfcc-frame">
			<div class="snfcc-section__head">
				<p class="snfcc-section__eyebrow"><?php esc_html_e( 'The circuit', 'snf-club-circuit' ); ?></p>
				<h2 class="snfcc-section__title snfcc-display"><?php esc_html_e( 'Four reciprocal clubs', 'snf-club-circuit' ); ?></h2>
				<p class="snfcc-section__lede">
					<?php esc_html_e( 'The Badlands Bra Club, The Clubs at Back Creek, The Clubs at Wyoma Square, and The City Clubs at SUPER NINETY FOUR — strictly only.', 'snf-club-circuit' ); ?>
				</p>
			</div>

			<div class="snfcc-club-list">
				<?php
				foreach ( snfcc_get_clubs_ordered() as $club ) {
					get_template_part( 'template-parts/club-card', null, $club );
				}
				?>
			</div>
		</div>
	</section>

	<section class="snfcc-section">
		<div class="snfcc-frame">
			<div class="snfcc-section__head">
				<p class="snfcc-section__eyebrow"><?php esc_html_e( 'Closed circuit', 'snf-club-circuit' ); ?></p>
				<h2 class="snfcc-section__title snfcc-display"><?php esc_html_e( 'Request consideration', 'snf-club-circuit' ); ?></h2>
				<p class="snfcc-section__lede">
					<?php esc_html_e( 'One membership standard. Credentials that clear the desk from club to club — not a public guestlist.', 'snf-club-circuit' ); ?>
				</p>
			</div>
			<p>
				<?php if ( is_user_logged_in() ) : ?>
					<a class="snfcc-btn snfcc-btn--solid" href="<?php echo esc_url( $portal_url ); ?>">
						<?php esc_html_e( 'Portal', 'snf-club-circuit' ); ?>
					</a>
				<?php else : ?>
					<a class="snfcc-btn snfcc-btn--solid" href="<?php echo esc_url( snfcc_get_page_url( 'inquire' ) ); ?>">
						<?php esc_html_e( 'Inquire', 'snf-club-circuit' ); ?>
					</a>
				<?php endif; ?>
			</p>
		</div>
	</section>
</main>
<?php
get_footer();
