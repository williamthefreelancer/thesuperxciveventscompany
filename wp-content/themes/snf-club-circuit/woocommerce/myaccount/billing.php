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
?>

<section class="snfcc-wc-panel">
	<p class="snfcc-wc-panel__lede">
		<?php esc_html_e( 'Manage membership renewal, payment methods, and billing details.', 'snf-club-circuit' ); ?>
	</p>

	<ul class="snfcc-portal-stream snfcc-portal-stream--settings">
		<li class="snfcc-portal-stream__item">
			<div class="snfcc-portal-stream__copy">
				<p class="snfcc-wc-eyebrow"><?php esc_html_e( 'Membership', 'snf-club-circuit' ); ?></p>
				<?php if ( $active ) : ?>
					<p>
						<?php
						printf(
							/* translators: %s: expiry date */
							esc_html__( 'Active through %s.', 'snf-club-circuit' ),
							esc_html( snfcc_format_membership_date( $membership['expires_at'] ) )
						);
						?>
					</p>
				<?php elseif ( 'expired' === $membership['status'] ) : ?>
					<p><?php esc_html_e( 'Your membership has expired.', 'snf-club-circuit' ); ?></p>
				<?php else : ?>
					<p><?php esc_html_e( 'No active membership on this account yet.', 'snf-club-circuit' ); ?></p>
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
				<p class="snfcc-wc-eyebrow"><?php esc_html_e( 'Orders', 'snf-club-circuit' ); ?></p>
				<p><?php esc_html_e( 'Review past membership purchases and renewals.', 'snf-club-circuit' ); ?></p>
			</div>
			<a class="snfcc-btn" href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>">
				<?php esc_html_e( 'View orders', 'snf-club-circuit' ); ?>
			</a>
		</li>
	</ul>
</section>
