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
$club       = snfcc_get_user_home_club( get_current_user_id() );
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
	<?php if ( $club ) : ?>
		<p>
			<?php
			printf(
				/* translators: %s: club name */
				esc_html__( 'Home club: %s', 'snf-club-circuit' ),
				esc_html( $club['title'] )
			);
			?>
		</p>
	<?php endif; ?>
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
		<a class="snfcc-btn" href="<?php echo esc_url( wc_get_account_endpoint_url( 'billing' ) ); ?>">
			<?php esc_html_e( 'View billing', 'snf-club-circuit' ); ?>
		</a>
	</p>
</div>

<ul class="snfcc-wc-dash-links">
	<li>
		<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'club-events' ) ); ?>">
			<?php esc_html_e( 'Club events', 'snf-club-circuit' ); ?>
		</a>
	</li>
	<li>
		<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'member-directory' ) ); ?>">
			<?php esc_html_e( 'Member directory', 'snf-club-circuit' ); ?>
		</a>
	</li>
	<li>
		<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'messages' ) ); ?>">
			<?php esc_html_e( 'Messages', 'snf-club-circuit' ); ?>
		</a>
	</li>
	<li>
		<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'find-clubs' ) ); ?>">
			<?php esc_html_e( 'Find Other Clubs', 'snf-club-circuit' ); ?>
		</a>
	</li>
	<li>
		<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'edit-account' ) ); ?>">
			<?php esc_html_e( 'My Profile', 'snf-club-circuit' ); ?>
		</a>
	</li>
</ul>

<?php
do_action( 'woocommerce_account_dashboard' );
do_action( 'woocommerce_before_my_account' );
do_action( 'woocommerce_after_my_account' );
