<?php
/**
 * Custom My Account navigation with club dropdown.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package SNF_Club_Circuit
 * @version 9.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

do_action( 'woocommerce_before_account_navigation' );

$nav_items = function_exists( 'snfcc_get_account_nav_tree' ) ? snfcc_get_account_nav_tree() : array();
?>

<nav class="woocommerce-MyAccount-navigation snfcc-wc-account__nav" aria-label="<?php esc_attr_e( 'Account pages', 'woocommerce' ); ?>">
	<ul>
		<?php foreach ( $nav_items as $item ) : ?>
			<?php
			$endpoint  = isset( $item['endpoint'] ) ? $item['endpoint'] : '';
			$label     = isset( $item['label'] ) ? $item['label'] : '';
			$children  = ! empty( $item['children'] ) && is_array( $item['children'] ) ? $item['children'] : array();
			$is_current = snfcc_is_account_nav_item_current( $item );
			$classes    = array( 'woocommerce-MyAccount-navigation-link' );

			if ( $endpoint ) {
				$classes[] = 'woocommerce-MyAccount-navigation-link--' . $endpoint;
			}
			if ( $is_current ) {
				$classes[] = 'is-active';
			}
			if ( $children ) {
				$classes[] = 'snfcc-wc-account__nav-item--has-children';
				if ( $is_current ) {
					$classes[] = 'is-open';
				}
			}
			?>
			<li class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>">
				<?php if ( $children ) : ?>
					<button
						type="button"
						class="snfcc-wc-account__nav-toggle"
						aria-expanded="<?php echo $is_current ? 'true' : 'false'; ?>"
						aria-controls="snfcc-account-submenu-<?php echo esc_attr( $endpoint ); ?>"
					>
						<span><?php echo esc_html( $label ); ?></span>
						<span class="snfcc-wc-account__nav-caret" aria-hidden="true"></span>
					</button>
					<ul
						id="snfcc-account-submenu-<?php echo esc_attr( $endpoint ); ?>"
						class="snfcc-wc-account__submenu"
						<?php echo $is_current ? '' : 'hidden'; ?>
					>
						<?php foreach ( $children as $child ) : ?>
							<?php
							$child_endpoint = isset( $child['endpoint'] ) ? $child['endpoint'] : '';
							$child_label    = isset( $child['label'] ) ? $child['label'] : '';
							$child_current  = snfcc_is_account_nav_item_current( $child );
							$child_classes  = array(
								'woocommerce-MyAccount-navigation-link',
								'woocommerce-MyAccount-navigation-link--' . $child_endpoint,
							);
							if ( $child_current ) {
								$child_classes[] = 'is-active';
							}
							?>
							<li class="<?php echo esc_attr( implode( ' ', $child_classes ) ); ?>">
								<a
									href="<?php echo esc_url( wc_get_account_endpoint_url( $child_endpoint ) ); ?>"
									<?php echo $child_current ? 'aria-current="page"' : ''; ?>
								>
									<?php echo esc_html( $child_label ); ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php else : ?>
					<a
						href="<?php echo esc_url( wc_get_account_endpoint_url( $endpoint ) ); ?>"
						<?php echo $is_current ? 'aria-current="page"' : ''; ?>
					>
						<?php echo esc_html( $label ); ?>
					</a>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
</nav>

<?php do_action( 'woocommerce_after_account_navigation' ); ?>
