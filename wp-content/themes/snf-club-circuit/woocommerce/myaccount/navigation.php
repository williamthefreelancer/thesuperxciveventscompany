<?php
/**
 * Custom My Account navigation — flat portal destinations.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package SNF_Club_Circuit
 * @version 9.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

do_action( 'woocommerce_before_account_navigation' );

$nav_items      = function_exists( 'snfcc_get_account_nav_tree' ) ? snfcc_get_account_nav_tree() : array();
$find_clubs_url = function_exists( 'wc_get_account_endpoint_url' ) ? wc_get_account_endpoint_url( 'find-clubs' ) : '';
$clubs_query    = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
?>

<nav class="woocommerce-MyAccount-navigation snfcc-wc-account__nav snfcc-portal__nav-list" aria-label="<?php esc_attr_e( 'Account pages', 'woocommerce' ); ?>">
	<div class="snfcc-portal__nav-search">
		<form class="snfcc-portal__nav-search-form" action="<?php echo esc_url( $find_clubs_url ); ?>" method="get" role="search">
			<label class="snfcc-directory__search">
				<span class="screen-reader-text"><?php esc_html_e( 'Search clubs', 'snf-club-circuit' ); ?></span>
				<input
					type="search"
					name="q"
					value="<?php echo esc_attr( $clubs_query ); ?>"
					placeholder="<?php esc_attr_e( 'Search clubs…', 'snf-club-circuit' ); ?>"
					data-clubs-search
					data-clubs-search-url="<?php echo esc_url( $find_clubs_url ); ?>"
					autocomplete="off"
				>
			</label>
		</form>
	</div>
	<ul>
		<?php foreach ( $nav_items as $item ) : ?>
			<?php
			$endpoint   = isset( $item['endpoint'] ) ? $item['endpoint'] : '';
			$label      = isset( $item['label'] ) ? $item['label'] : '';
			$is_current = snfcc_is_account_nav_item_current( $item );
			$classes    = array( 'woocommerce-MyAccount-navigation-link' );

			if ( $endpoint ) {
				$classes[] = 'woocommerce-MyAccount-navigation-link--' . $endpoint;
			}
			if ( $is_current ) {
				$classes[] = 'is-active';
			}
			?>
			<li class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
				<a
					href="<?php echo esc_url( wc_get_account_endpoint_url( $endpoint ) ); ?>"
					<?php echo $is_current ? 'aria-current="page"' : ''; ?>
				>
					<?php echo esc_html( $label ); ?>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</nav>

<?php do_action( 'woocommerce_after_account_navigation' ); ?>
