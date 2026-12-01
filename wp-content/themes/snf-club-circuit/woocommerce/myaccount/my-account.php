<?php
/**
 * Custom My Account shell — club portal layout.
 *
 * Logged-out visitors render form-login.php via WooCommerce shortcode.
 * This template is used when the member is signed in.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package SNF_Club_Circuit
 * @version 3.5.1
 */

defined( 'ABSPATH' ) || exit;

$page_title = function_exists( 'snfcc_get_account_page_title' ) ? snfcc_get_account_page_title() : __( 'Home', 'snf-club-circuit' );
?>

<section class="snfcc-wc-account snfcc-portal-shell">
	<div class="snfcc-portal">
		<aside class="snfcc-portal__nav" aria-label="<?php esc_attr_e( 'Account', 'snf-club-circuit' ); ?>">
			<p class="snfcc-wc-eyebrow snfcc-portal__brand-label"><?php esc_html_e( 'Member portal', 'snf-club-circuit' ); ?></p>
			<?php if ( function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url( 'find-clubs' ) ) : ?>
				<div class="snfcc-portal__nav-search">
					<label class="snfcc-directory__search">
						<span class="screen-reader-text"><?php esc_html_e( 'Search clubs', 'snf-club-circuit' ); ?></span>
						<input
							type="search"
							placeholder="<?php esc_attr_e( 'Search clubs…', 'snf-club-circuit' ); ?>"
							data-clubs-search
							autocomplete="off"
						>
					</label>
				</div>
			<?php endif; ?>
			<?php do_action( 'woocommerce_account_navigation' ); ?>
		</aside>

		<div class="snfcc-portal__main">
			<header class="snfcc-portal__header">
				<p class="snfcc-wc-eyebrow"><?php esc_html_e( 'Account', 'snf-club-circuit' ); ?></p>
				<h1 class="snfcc-display snfcc-portal__title"><?php echo esc_html( $page_title ); ?></h1>
			</header>

			<div class="woocommerce-MyAccount-content snfcc-wc-account__content snfcc-portal__content">
				<?php do_action( 'woocommerce_account_content' ); ?>
			</div>
		</div>

		<aside class="snfcc-portal__rail" aria-label="<?php esc_attr_e( 'Membership context', 'snf-club-circuit' ); ?>">
			<?php
			$rail = SNFCC_DIR . '/woocommerce/myaccount/portal-rail.php';
			if ( file_exists( $rail ) ) {
				include $rail;
			}
			?>
		</aside>
	</div>
</section>
