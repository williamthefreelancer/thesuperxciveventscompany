<?php
/**
 * Custom My Account dashboard — portal home.
 *
 * Identity + membership live in the right rail; this view is action-focused.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package SNF_Club_Circuit
 * @version 4.4.1
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<section class="snfcc-portal-home">
	<p class="snfcc-portal-home__lede">
		<?php esc_html_e( 'Your circuit shortcuts — events, members, messages, XCIV Social, and reciprocal clubs.', 'snf-club-circuit' ); ?>
	</p>

	<ul class="snfcc-portal-stream">
		<li class="snfcc-portal-stream__item">
			<div class="snfcc-portal-stream__copy">
				<p class="snfcc-wc-eyebrow"><?php esc_html_e( 'Events', 'snf-club-circuit' ); ?></p>
				<p><?php esc_html_e( 'Upcoming gatherings and The Township Backways Route waiting path.', 'snf-club-circuit' ); ?></p>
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
				<p class="snfcc-wc-eyebrow"><?php esc_html_e( 'XCIV Social', 'snf-club-circuit' ); ?></p>
				<p><?php esc_html_e( 'Network home at xcivsocial.com — SSO and membership waiting list.', 'snf-club-circuit' ); ?></p>
			</div>
			<a class="snfcc-btn" href="<?php echo esc_url( wc_get_account_endpoint_url( 'xciv-social' ) ); ?>">
				<?php esc_html_e( 'Open XCIV Social', 'snf-club-circuit' ); ?>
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
