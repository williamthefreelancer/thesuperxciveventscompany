<?php
/**
 * Member login form — SNF branded dual desk.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package SNF_Club_Circuit
 * @version 9.9.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

do_action( 'woocommerce_before_customer_login_form' );
?>

<section class="snfcc-login-stage snfcc-login-stage--account" aria-labelledby="snfcc-login-heading">
	<div class="snfcc-login-stage__glow" aria-hidden="true"></div>
	<p class="snfcc-login-stage__mark snfcc-display" aria-hidden="true">XCIV</p>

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
</section>

<?php do_action( 'woocommerce_after_customer_login_form' ); ?>
