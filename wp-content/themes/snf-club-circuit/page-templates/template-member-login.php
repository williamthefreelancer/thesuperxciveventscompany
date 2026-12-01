<?php
/**
 * Template Name: Member Login
 * Template Post Type: page
 *
 * @package SNF_Club_Circuit
 */

if ( is_user_logged_in() && function_exists( 'wc_get_page_permalink' ) ) {
	wp_safe_redirect( wc_get_page_permalink( 'myaccount' ) );
	exit;
}

get_header();
?>
<main id="main" class="snfcc-login-page">
	<section class="snfcc-login-stage" aria-labelledby="snfcc-login-heading">
		<div class="snfcc-login-stage__glow" aria-hidden="true"></div>
		<p class="snfcc-login-stage__mark snfcc-display" aria-hidden="true">XCIV</p>

		<div class="snfcc-frame snfcc-login-stage__inner">
			<header class="snfcc-login-stage__intro">
				<p class="snfcc-section__eyebrow"><?php esc_html_e( 'Private circuit', 'snf-club-circuit' ); ?></p>
				<h1 id="snfcc-login-heading" class="snfcc-display snfcc-login-stage__title">
					<?php esc_html_e( 'Member Login', 'snf-club-circuit' ); ?>
				</h1>
				<p class="snfcc-login-stage__lede">
					<?php esc_html_e( 'Enter with your club credentials, or sign in if you already registered.', 'snf-club-circuit' ); ?>
				</p>
			</header>

			<?php get_template_part( 'template-parts/member-login' ); ?>
		</div>
	</section>
</main>
<?php
get_footer();
