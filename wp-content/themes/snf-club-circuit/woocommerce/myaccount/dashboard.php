<?php
/**
 * Custom My Account dashboard — portal home.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package SNF_Club_Circuit
 * @version 4.4.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$membership = snfcc_get_membership( get_current_user_id() );
$active     = snfcc_user_has_active_membership( get_current_user_id() );
$club       = snfcc_get_user_home_club( get_current_user_id() );
$avatar     = get_avatar( get_current_user_id(), 72, '', $current_user->display_name, array( 'class' => 'snfcc-portal-home__avatar' ) );
?>

<section class="snfcc-portal-home">
	<div class="snfcc-portal-home__identity">
		<?php echo $avatar; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<div>
			<p class="snfcc-wc-eyebrow"><?php esc_html_e( 'Welcome back', 'snf-club-circuit' ); ?></p>
			<p class="snfcc-portal-home__name"><?php echo esc_html( $current_user->display_name ); ?></p>
			<?php if ( $club ) : ?>
				<p class="snfcc-portal-home__club"><?php echo esc_html( $club['title'] ); ?></p>
			<?php endif; ?>
		</div>
	</div>

	<div class="snfcc-portal-home__status">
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
	</div>

	<ul class="snfcc-portal-stream">
		<li class="snfcc-portal-stream__item">
			<div class="snfcc-portal-stream__copy">
				<p class="snfcc-wc-eyebrow"><?php esc_html_e( 'Events', 'snf-club-circuit' ); ?></p>
				<p><?php esc_html_e( 'Upcoming gatherings and road events for your home club.', 'snf-club-circuit' ); ?></p>
			</div>
			<a class="snfcc-btn" href="<?php echo esc_url( wc_get_account_endpoint_url( 'club-events' ) ); ?>">
				<?php esc_html_e( 'View events', 'snf-club-circuit' ); ?>
			</a>
		</li>
		<li class="snfcc-portal-stream__item">
			<div class="snfcc-portal-stream__copy">
				<p class="snfcc-wc-eyebrow"><?php esc_html_e( 'Members', 'snf-club-circuit' ); ?></p>
				<p><?php esc_html_e( 'Find fellow members from your home club.', 'snf-club-circuit' ); ?></p>
			</div>
			<a class="snfcc-btn" href="<?php echo esc_url( wc_get_account_endpoint_url( 'member-directory' ) ); ?>">
				<?php esc_html_e( 'Directory', 'snf-club-circuit' ); ?>
			</a>
		</li>
		<li class="snfcc-portal-stream__item">
			<div class="snfcc-portal-stream__copy">
				<p class="snfcc-wc-eyebrow"><?php esc_html_e( 'Messages', 'snf-club-circuit' ); ?></p>
				<p><?php esc_html_e( 'Direct messages between members and club desks.', 'snf-club-circuit' ); ?></p>
			</div>
			<a class="snfcc-btn" href="<?php echo esc_url( wc_get_account_endpoint_url( 'messages' ) ); ?>">
				<?php esc_html_e( 'Inbox', 'snf-club-circuit' ); ?>
			</a>
		</li>
		<li class="snfcc-portal-stream__item">
			<div class="snfcc-portal-stream__copy">
				<p class="snfcc-wc-eyebrow"><?php esc_html_e( 'Circuit', 'snf-club-circuit' ); ?></p>
				<p><?php esc_html_e( 'Explore reciprocal clubs beyond your home club.', 'snf-club-circuit' ); ?></p>
			</div>
			<a class="snfcc-btn" href="<?php echo esc_url( wc_get_account_endpoint_url( 'find-clubs' ) ); ?>">
				<?php esc_html_e( 'Find clubs', 'snf-club-circuit' ); ?>
			</a>
		</li>
	</ul>
</section>

<?php
do_action( 'woocommerce_account_dashboard' );
do_action( 'woocommerce_before_my_account' );
do_action( 'woocommerce_after_my_account' );
