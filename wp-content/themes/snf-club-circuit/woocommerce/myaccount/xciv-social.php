<?php
/**
 * My Account — XCIV Social bridge.
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$user_id  = get_current_user_id();
$sites    = function_exists( 'snfcc_get_xciv_network_sites' ) ? snfcc_get_xciv_network_sites() : array();
$social   = isset( $sites['xcivsocial'] ) ? $sites['xcivsocial'] : array(
	'label'    => 'XCIV Social',
	'home_url' => 'https://xcivsocial.com/',
);
$linked   = function_exists( 'snfcc_xciv_account_is_linked' ) && snfcc_xciv_account_is_linked( 'xcivsocial', $user_id );
$handoff  = function_exists( 'snfcc_xciv_get_handoff_url' ) ? snfcc_xciv_get_handoff_url( 'xcivsocial', $user_id ) : $social['home_url'];
$waitlist = function_exists( 'snfcc_get_xciv_social_waitlist_url' )
	? snfcc_get_xciv_social_waitlist_url( 'township-backways-route' )
	: 'https://xcivsocial.com/';
$account  = wc_get_account_endpoint_url( 'account-settings' );
?>

<section class="snfcc-wc-panel snfcc-xciv-social">
	<ul class="snfcc-portal-stream">
		<li class="snfcc-portal-stream__item">
			<div class="snfcc-portal-stream__copy">
				<p class="snfcc-wc-eyebrow"><?php echo esc_html( $social['label'] ); ?></p>
				<p><?php echo esc_html( $linked ? __( 'Linked', 'snf-club-circuit' ) : __( 'Not linked', 'snf-club-circuit' ) ); ?></p>
			</div>
			<p class="snfcc-portal-stream__actions">
				<?php if ( $linked ) : ?>
					<a class="snfcc-btn snfcc-btn--solid" href="<?php echo esc_url( $handoff ); ?>" rel="noopener noreferrer">
						<?php esc_html_e( 'Continue with SSO', 'snf-club-circuit' ); ?>
					</a>
				<?php endif; ?>
				<a class="snfcc-btn" href="<?php echo esc_url( $social['home_url'] ); ?>" target="_blank" rel="noopener noreferrer">
					<?php esc_html_e( 'Open site', 'snf-club-circuit' ); ?>
				</a>
			</p>
		</li>

		<li class="snfcc-portal-stream__item">
			<div class="snfcc-portal-stream__copy">
				<p class="snfcc-wc-eyebrow"><?php esc_html_e( 'Waiting list', 'snf-club-circuit' ); ?></p>
				<p><?php esc_html_e( 'The Township Backways Route', 'snf-club-circuit' ); ?></p>
			</div>
			<p class="snfcc-portal-stream__actions">
				<a class="snfcc-btn snfcc-btn--solid" href="<?php echo esc_url( $waitlist ); ?>" target="_blank" rel="noopener noreferrer">
					<?php esc_html_e( 'Join', 'snf-club-circuit' ); ?>
				</a>
				<a class="snfcc-btn" href="<?php echo esc_url( wc_get_account_endpoint_url( 'club-events' ) ); ?>">
					<?php esc_html_e( 'Events', 'snf-club-circuit' ); ?>
				</a>
			</p>
		</li>

		<li class="snfcc-portal-stream__item">
			<div class="snfcc-portal-stream__copy">
				<p class="snfcc-wc-eyebrow"><?php esc_html_e( 'Single sign-on', 'snf-club-circuit' ); ?></p>
			</div>
			<a class="snfcc-btn" href="<?php echo esc_url( $account ); ?>">
				<?php esc_html_e( 'Manage SSO', 'snf-club-circuit' ); ?>
			</a>
		</li>
	</ul>
</section>
