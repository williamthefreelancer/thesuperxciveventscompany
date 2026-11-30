<?php
/**
 * My Account — right context rail.
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$user_id    = get_current_user_id();
$user       = wp_get_current_user();
$membership = snfcc_get_membership( $user_id );
$active     = snfcc_user_has_active_membership( $user_id );
$club       = snfcc_get_user_home_club( $user_id );
$renew_url  = snfcc_get_membership_renew_url();
?>

<div class="snfcc-portal-rail">
	<section class="snfcc-portal-rail__block">
		<p class="snfcc-wc-eyebrow"><?php esc_html_e( 'Member', 'snf-club-circuit' ); ?></p>
		<p class="snfcc-portal-rail__name"><?php echo esc_html( $user->display_name ); ?></p>
		<?php if ( $club ) : ?>
			<p class="snfcc-portal-rail__meta"><?php echo esc_html( $club['title'] ); ?></p>
		<?php endif; ?>
	</section>

	<section class="snfcc-portal-rail__block">
		<p class="snfcc-wc-eyebrow"><?php esc_html_e( 'Membership', 'snf-club-circuit' ); ?></p>
		<?php if ( $active ) : ?>
			<p class="snfcc-portal-rail__status"><?php esc_html_e( 'Active', 'snf-club-circuit' ); ?></p>
			<p class="snfcc-portal-rail__meta">
				<?php
				printf(
					/* translators: %s: expiry date */
					esc_html__( 'Through %s', 'snf-club-circuit' ),
					esc_html( snfcc_format_membership_date( $membership['expires_at'] ) )
				);
				?>
			</p>
		<?php elseif ( 'expired' === $membership['status'] ) : ?>
			<p class="snfcc-portal-rail__status"><?php esc_html_e( 'Expired', 'snf-club-circuit' ); ?></p>
			<p class="snfcc-portal-rail__meta"><?php esc_html_e( 'Renew to restore reciprocal access.', 'snf-club-circuit' ); ?></p>
		<?php else : ?>
			<p class="snfcc-portal-rail__status"><?php esc_html_e( 'None', 'snf-club-circuit' ); ?></p>
			<p class="snfcc-portal-rail__meta"><?php esc_html_e( 'No active membership on this account yet.', 'snf-club-circuit' ); ?></p>
		<?php endif; ?>
		<p class="snfcc-portal-rail__actions">
			<a class="snfcc-btn snfcc-btn--solid" href="<?php echo esc_url( $renew_url ); ?>">
				<?php echo $active ? esc_html__( 'Extend', 'snf-club-circuit' ) : esc_html__( 'Renew', 'snf-club-circuit' ); ?>
			</a>
			<a class="snfcc-btn" href="<?php echo esc_url( wc_get_account_endpoint_url( 'billing' ) ); ?>">
				<?php esc_html_e( 'Billing', 'snf-club-circuit' ); ?>
			</a>
		</p>
	</section>

	<section class="snfcc-portal-rail__block">
		<p class="snfcc-wc-eyebrow"><?php esc_html_e( 'XCIV network', 'snf-club-circuit' ); ?></p>
		<ul class="snfcc-portal-rail__links">
			<li>
				<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'xciv-social' ) ); ?>">
					<?php esc_html_e( 'XCIV Social', 'snf-club-circuit' ); ?>
				</a>
			</li>
			<li>
				<a href="https://xcivsocial.com/" target="_blank" rel="noopener noreferrer">
					<?php esc_html_e( 'xcivsocial.com', 'snf-club-circuit' ); ?>
				</a>
			</li>
			<li>
				<a href="https://xcivcourier.com/" target="_blank" rel="noopener noreferrer">
					<?php esc_html_e( 'xcivcourier.com', 'snf-club-circuit' ); ?>
				</a>
			</li>
		</ul>
	</section>

	<section class="snfcc-portal-rail__block">
		<p class="snfcc-wc-eyebrow"><?php esc_html_e( 'Profile', 'snf-club-circuit' ); ?></p>
		<ul class="snfcc-portal-rail__links">
			<li>
				<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'edit-account' ) ); ?>">
					<?php esc_html_e( 'Edit profile · SSO', 'snf-club-circuit' ); ?>
				</a>
			</li>
		</ul>
	</section>
</div>
