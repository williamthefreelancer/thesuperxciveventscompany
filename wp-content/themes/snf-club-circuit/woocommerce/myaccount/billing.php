<?php
/**
 * My Account — Billing.
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$user_id    = get_current_user_id();
$membership = snfcc_get_membership( $user_id );
$active     = snfcc_user_has_active_membership( $user_id );
$renew_url  = snfcc_get_membership_renew_url();
$product_id = $membership['product_id'] ? $membership['product_id'] : snfcc_get_membership_product_id();
$product    = $product_id && function_exists( 'wc_get_product' ) ? wc_get_product( $product_id ) : false;

$orders = array();
if ( function_exists( 'wc_get_orders' ) ) {
	$orders = wc_get_orders(
		array(
			'customer_id' => $user_id,
			'limit'       => 5,
			'orderby'     => 'date',
			'order'       => 'DESC',
			'status'      => array( 'wc-completed', 'wc-processing', 'wc-on-hold', 'wc-pending' ),
		)
	);
}
?>

<section class="snfcc-wc-panel snfcc-billing">
	<p class="snfcc-wc-panel__lede">
		<?php esc_html_e( 'Manage membership renewal, payment methods, billing address, and recent invoices.', 'snf-club-circuit' ); ?>
	</p>

	<ul class="snfcc-portal-stream snfcc-portal-stream--settings">
		<li class="snfcc-portal-stream__item">
			<div class="snfcc-portal-stream__copy">
				<p class="snfcc-wc-eyebrow"><?php esc_html_e( 'Membership', 'snf-club-circuit' ); ?></p>
				<?php if ( $active ) : ?>
					<p>
						<?php
						printf(
							/* translators: 1: plan name, 2: expiry date */
							esc_html__( '%1$s · active through %2$s.', 'snf-club-circuit' ),
							esc_html( $product ? $product->get_name() : __( 'Membership', 'snf-club-circuit' ) ),
							esc_html( snfcc_format_membership_date( $membership['expires_at'] ) )
						);
						?>
					</p>
				<?php elseif ( 'expired' === $membership['status'] ) : ?>
					<p><?php esc_html_e( 'Your membership has expired. Renew to restore reciprocal access.', 'snf-club-circuit' ); ?></p>
				<?php else : ?>
					<p><?php esc_html_e( 'No active membership on this account yet. Future membership inquiries continue through XCIV Social after The Township Backways Route.', 'snf-club-circuit' ); ?></p>
				<?php endif; ?>
			</div>
			<p class="snfcc-portal-stream__actions">
				<a class="snfcc-btn" href="<?php echo esc_url( wc_get_account_endpoint_url( 'membership' ) ); ?>">
					<?php esc_html_e( 'Details', 'snf-club-circuit' ); ?>
				</a>
				<a class="snfcc-btn snfcc-btn--solid" href="<?php echo esc_url( $renew_url ); ?>">
					<?php echo $active ? esc_html__( 'Extend', 'snf-club-circuit' ) : esc_html__( 'Renew', 'snf-club-circuit' ); ?>
				</a>
			</p>
		</li>

		<li class="snfcc-portal-stream__item">
			<div class="snfcc-portal-stream__copy">
				<p class="snfcc-wc-eyebrow"><?php esc_html_e( 'Payment & address', 'snf-club-circuit' ); ?></p>
				<p><?php esc_html_e( 'Update how you pay and where invoices are sent.', 'snf-club-circuit' ); ?></p>
			</div>
			<p class="snfcc-portal-stream__actions">
				<a class="snfcc-btn" href="<?php echo esc_url( wc_get_account_endpoint_url( 'payment-methods' ) ); ?>">
					<?php esc_html_e( 'Payment methods', 'snf-club-circuit' ); ?>
				</a>
				<a class="snfcc-btn" href="<?php echo esc_url( wc_get_account_endpoint_url( 'edit-address' ) ); ?>">
					<?php esc_html_e( 'Billing address', 'snf-club-circuit' ); ?>
				</a>
			</p>
		</li>

		<li class="snfcc-portal-stream__item">
			<div class="snfcc-portal-stream__copy">
				<p class="snfcc-wc-eyebrow"><?php esc_html_e( 'Invoices & orders', 'snf-club-circuit' ); ?></p>
				<p><?php esc_html_e( 'Review past membership purchases and renewals.', 'snf-club-circuit' ); ?></p>
			</div>
			<a class="snfcc-btn" href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>">
				<?php esc_html_e( 'View all orders', 'snf-club-circuit' ); ?>
			</a>
		</li>
	</ul>

	<?php if ( ! empty( $orders ) ) : ?>
		<div class="snfcc-billing__history">
			<p class="snfcc-wc-eyebrow"><?php esc_html_e( 'Recent activity', 'snf-club-circuit' ); ?></p>
			<ul class="snfcc-billing__orders">
				<?php foreach ( $orders as $order ) : ?>
					<?php
					if ( ! $order instanceof WC_Order ) {
						continue;
					}
					$view = $order->get_view_order_url();
					?>
					<li class="snfcc-billing__order">
						<div>
							<p class="snfcc-billing__order-id">
								<?php
								printf(
									/* translators: %s: order number */
									esc_html__( 'Order #%s', 'snf-club-circuit' ),
									esc_html( $order->get_order_number() )
								);
								?>
							</p>
							<p class="snfcc-billing__order-meta">
								<?php echo esc_html( wc_format_datetime( $order->get_date_created() ) ); ?>
								<span aria-hidden="true"> · </span>
								<?php echo esc_html( wc_get_order_status_name( $order->get_status() ) ); ?>
							</p>
						</div>
						<p class="snfcc-billing__order-total">
							<?php echo wp_kses_post( $order->get_formatted_order_total() ); ?>
						</p>
						<a class="snfcc-btn" href="<?php echo esc_url( $view ); ?>">
							<?php esc_html_e( 'View', 'snf-club-circuit' ); ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php else : ?>
		<div class="snfcc-wc-empty">
			<p><?php esc_html_e( 'No invoices yet. Purchases and renewals will appear here.', 'snf-club-circuit' ); ?></p>
		</div>
	<?php endif; ?>
</section>
