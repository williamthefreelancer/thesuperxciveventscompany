<?php
/**
 * Custom My Account dashboard.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package SNF_Club_Circuit
 * @version 4.4.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$allowed_html = array(
	'a' => array(
		'href' => array(),
	),
);

$membership = snfcc_get_membership( get_current_user_id() );
$active     = snfcc_user_has_active_membership( get_current_user_id() );
?>

<p class="snfcc-wc-account__hello">
	<?php
	printf(
		wp_kses( __( 'Hello %1$s (not %1$s? <a href="%2$s">Log out</a>)', 'woocommerce' ), $allowed_html ),
		'<strong>' . esc_html( $current_user->display_name ) . '</strong>',
		esc_url( wc_logout_url() )
	);
	?>
</p>

<div class="snfcc-wc-membership-summary">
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
		<p><?php esc_html_e( 'Your membership has expired. Renew to restore reciprocal access.', 'snf-club-circuit' ); ?></p>
	<?php else : ?>
		<p><?php esc_html_e( 'No active membership on this account yet.', 'snf-club-circuit' ); ?></p>
	<?php endif; ?>
	<p>
		<a class="snfcc-btn" href="<?php echo esc_url( wc_get_account_endpoint_url( 'membership' ) ); ?>">
			<?php esc_html_e( 'View membership', 'snf-club-circuit' ); ?>
		</a>
	</p>
</div>

<p>
	<?php
	$dashboard_desc = __( 'From your account dashboard you can view your <a href="%1$s">recent orders</a>, manage your <a href="%2$s">billing address</a>, and <a href="%3$s">edit your password and account details</a>.', 'woocommerce' );
	printf(
		wp_kses( $dashboard_desc, $allowed_html ),
		esc_url( wc_get_endpoint_url( 'orders' ) ),
		esc_url( wc_get_endpoint_url( 'edit-address' ) ),
		esc_url( wc_get_endpoint_url( 'edit-account' ) )
	);
	?>
</p>

<?php
do_action( 'woocommerce_account_dashboard' );
do_action( 'woocommerce_before_my_account' );
do_action( 'woocommerce_after_my_account' );
