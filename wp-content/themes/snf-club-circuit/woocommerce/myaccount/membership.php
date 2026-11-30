<?php
/**
 * My Account — Membership endpoint.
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
$product    = $product_id ? wc_get_product( $product_id ) : false;
?>

<section class="snfcc-wc-membership">
	<h2 class="snfcc-display snfcc-wc-subtitle"><?php esc_html_e( 'Membership', 'snf-club-circuit' ); ?></h2>

	<dl class="snfcc-wc-membership__meta">
		<div>
			<dt><?php esc_html_e( 'Status', 'snf-club-circuit' ); ?></dt>
			<dd>
				<?php
				if ( $active ) {
					esc_html_e( 'Active', 'snf-club-circuit' );
				} elseif ( 'expired' === $membership['status'] ) {
					esc_html_e( 'Expired', 'snf-club-circuit' );
				} else {
					esc_html_e( 'None', 'snf-club-circuit' );
				}
				?>
			</dd>
		</div>

		<?php if ( $product ) : ?>
			<div>
				<dt><?php esc_html_e( 'Plan', 'snf-club-circuit' ); ?></dt>
				<dd><?php echo esc_html( $product->get_name() ); ?></dd>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $membership['started_at'] ) ) : ?>
			<div>
				<dt><?php esc_html_e( 'Started', 'snf-club-circuit' ); ?></dt>
				<dd><?php echo esc_html( snfcc_format_membership_date( $membership['started_at'] ) ); ?></dd>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $membership['expires_at'] ) ) : ?>
			<div>
				<dt><?php esc_html_e( 'Expires', 'snf-club-circuit' ); ?></dt>
				<dd><?php echo esc_html( snfcc_format_membership_date( $membership['expires_at'] ) ); ?></dd>
			</div>
		<?php endif; ?>
	</dl>

	<p class="snfcc-wc-membership__note">
		<?php esc_html_e( 'Renewals are manual. Before expiry you will receive reminder emails with a link to renew.', 'snf-club-circuit' ); ?>
	</p>

	<p>
		<a class="snfcc-btn snfcc-btn--solid" href="<?php echo esc_url( $renew_url ); ?>">
			<?php echo $active ? esc_html__( 'Extend membership', 'snf-club-circuit' ) : esc_html__( 'Renew membership', 'snf-club-circuit' ); ?>
		</a>
	</p>
</section>
