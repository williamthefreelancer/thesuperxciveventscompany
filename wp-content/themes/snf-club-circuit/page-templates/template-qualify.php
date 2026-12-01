<?php
/**
 * Template Name: Get Qualified
 * Template Post Type: page
 *
 * Explains the path for logged-out visitors who do not yet have an account.
 *
 * @package SNF_Club_Circuit
 */

if ( is_user_logged_in() && function_exists( 'wc_get_page_permalink' ) ) {
	wp_safe_redirect( wc_get_page_permalink( 'myaccount' ) );
	exit;
}

$account_url = function_exists( 'snfcc_get_xciv_social_account_url' )
	? snfcc_get_xciv_social_account_url()
	: 'https://xcivsocial.com/request-admission/';

get_header();
?>
<main id="main">
	<?php
	get_template_part(
		'template-parts/hero',
		null,
		array(
			'eyebrow'              => __( 'No account yet?', 'snf-club-circuit' ),
			'title'                => __( 'Start on XCIV Social', 'snf-club-circuit' ),
			'lede'                 => __( 'This page is for guests who do not have a club account. Create a free XCIV Social account, attend The Township Backways Route with William, then wait for William to send membership details and approve you manually when you sign up.', 'snf-club-circuit' ),
			'image'                => snfcc_asset_uri( 'assets/images/reciprocal/the-city-clubs-at-super-ninety-four.webp' ),
			'compact'              => true,
			'cta_label'            => __( 'Create free account', 'snf-club-circuit' ),
			'cta_url'              => $account_url,
			'cta_secondary_label'  => __( 'Already a member? Log in', 'snf-club-circuit' ),
			'cta_secondary_url'    => snfcc_get_page_url( 'member-login' ),
		)
	);
	?>

	<section class="snfcc-section">
		<div class="snfcc-frame">
			<div class="snfcc-section__head">
				<p class="snfcc-section__eyebrow"><?php esc_html_e( 'Path', 'snf-club-circuit' ); ?></p>
				<h2 class="snfcc-section__title snfcc-display"><?php esc_html_e( 'How to become eligible', 'snf-club-circuit' ); ?></h2>
				<p class="snfcc-section__lede">
					<?php esc_html_e( 'Club membership is not open for self-serve signup. Follow these steps in order — William handles the membership invite after the gathering.', 'snf-club-circuit' ); ?>
				</p>
			</div>

			<?php get_template_part( 'template-parts/qualify-steps' ); ?>

			<p class="snfcc-login-desk__qualify">
				<?php esc_html_e( 'Already have circuit credentials?', 'snf-club-circuit' ); ?>
				<a href="<?php echo esc_url( snfcc_get_page_url( 'member-login' ) ); ?>">
					<?php esc_html_e( 'Go to Member Login', 'snf-club-circuit' ); ?>
				</a>
			</p>
		</div>
	</section>
</main>
<?php
get_footer();
