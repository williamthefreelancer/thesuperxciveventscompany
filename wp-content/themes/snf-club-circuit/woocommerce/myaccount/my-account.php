<?php
/**
 * Custom My Account shell — club portal layout.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package SNF_Club_Circuit
 * @version 3.5.0
 */

defined( 'ABSPATH' ) || exit;

$is_portal = is_user_logged_in();
$page_title = function_exists( 'snfcc_get_account_page_title' ) ? snfcc_get_account_page_title() : __( 'Home', 'snf-club-circuit' );
?>

<section class="snfcc-wc-account<?php echo $is_portal ? ' snfcc-portal-shell' : ' snfcc-wc-account--login'; ?>">
	<?php if ( $is_portal ) : ?>
		<div class="snfcc-portal">
			<aside class="snfcc-portal__nav" aria-label="<?php esc_attr_e( 'Account', 'snf-club-circuit' ); ?>">
				<p class="snfcc-wc-eyebrow snfcc-portal__brand-label"><?php esc_html_e( 'Member portal', 'snf-club-circuit' ); ?></p>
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
	<?php else : ?>
		<header class="snfcc-wc-account__intro">
			<p class="snfcc-wc-eyebrow"><?php esc_html_e( 'Account', 'snf-club-circuit' ); ?></p>
			<h1 class="snfcc-display snfcc-wc-title"><?php esc_html_e( 'My account', 'snf-club-circuit' ); ?></h1>
		</header>

		<div class="woocommerce-MyAccount-content snfcc-wc-account__content">
			<?php do_action( 'woocommerce_account_content' ); ?>
		</div>
	<?php endif; ?>
</section>
