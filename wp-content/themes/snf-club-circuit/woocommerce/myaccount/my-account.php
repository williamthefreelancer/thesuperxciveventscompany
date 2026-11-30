<?php
/**
 * Custom My Account shell.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package SNF_Club_Circuit
 * @version 3.5.0
 */

defined( 'ABSPATH' ) || exit;
?>

<section class="snfcc-wc-account">
	<header class="snfcc-wc-account__intro">
		<p class="snfcc-wc-eyebrow"><?php esc_html_e( 'Account', 'snf-club-circuit' ); ?></p>
		<h1 class="snfcc-display snfcc-wc-title"><?php esc_html_e( 'My account', 'snf-club-circuit' ); ?></h1>
	</header>

	<div class="snfcc-wc-account__layout">
		<?php do_action( 'woocommerce_account_navigation' ); ?>

		<div class="woocommerce-MyAccount-content snfcc-wc-account__content">
			<?php do_action( 'woocommerce_account_content' ); ?>
		</div>
	</div>
</section>
