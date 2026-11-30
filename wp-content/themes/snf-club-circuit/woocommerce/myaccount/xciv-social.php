<?php
/**
 * My Account — XCIV Social bridge.
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$user_id     = get_current_user_id();
$sites       = function_exists( 'snfcc_get_xciv_network_sites' ) ? snfcc_get_xciv_network_sites() : array();
$social      = isset( $sites['xcivsocial'] ) ? $sites['xcivsocial'] : array(
	'label'    => 'XCIV Social',
	'home_url' => 'https://xcivsocial.com/',
);
$linked      = function_exists( 'snfcc_xciv_account_is_linked' ) && snfcc_xciv_account_is_linked( 'xcivsocial', $user_id );
$handoff     = function_exists( 'snfcc_xciv_get_handoff_url' ) ? snfcc_xciv_get_handoff_url( 'xcivsocial', $user_id ) : $social['home_url'];
$waitlist    = function_exists( 'snfcc_get_xciv_social_waitlist_url' )
	? snfcc_get_xciv_social_waitlist_url( 'township-backways-route' )
	: 'https://xcivsocial.com/';
$profile_url = wc_get_account_endpoint_url( 'edit-account' );
?>

<section class="snfcc-wc-panel snfcc-xciv-social">
	<p class="snfcc-wc-eyebrow"><?php esc_html_e( 'Network home', 'snf-club-circuit' ); ?></p>
	<p class="snfcc-wc-panel__lede">
		<?php esc_html_e( 'XCIV Social is the social home for circuit members — a private network for sovereign hospitality and capital operators. Create or open your account there when you are ready to inquire about membership.', 'snf-club-circuit' ); ?>
	</p>

	<ul class="snfcc-portal-stream">
		<li class="snfcc-portal-stream__item">
			<div class="snfcc-portal-stream__copy">
				<p class="snfcc-wc-eyebrow"><?php esc_html_e( 'Already on XCIV Social?', 'snf-club-circuit' ); ?></p>
				<p>
					<?php
					echo $linked
						? esc_html__( 'This portal account is marked as linked. Continue with single sign-on to open XCIV Social as your selected account.', 'snf-club-circuit' )
						: esc_html__( 'Open XCIV Social with the account you already use, then mark it linked under Profile for SSO across XCIV Courier and this club portal.', 'snf-club-circuit' );
					?>
				</p>
			</div>
			<p class="snfcc-portal-stream__actions">
				<?php if ( $linked ) : ?>
					<a class="snfcc-btn snfcc-btn--solid" href="<?php echo esc_url( $handoff ); ?>" rel="noopener noreferrer">
						<?php esc_html_e( 'Continue with SSO', 'snf-club-circuit' ); ?>
					</a>
				<?php endif; ?>
				<a class="snfcc-btn" href="<?php echo esc_url( $social['home_url'] ); ?>" target="_blank" rel="noopener noreferrer">
					<?php esc_html_e( 'Open xcivsocial.com', 'snf-club-circuit' ); ?>
				</a>
			</p>
		</li>

		<li class="snfcc-portal-stream__item">
			<div class="snfcc-portal-stream__copy">
				<p class="snfcc-wc-eyebrow"><?php esc_html_e( 'The Township Backways Route', 'snf-club-circuit' ); ?></p>
				<p><?php esc_html_e( 'After you attend the event, join the waiting list on XCIV Social when you create your social networking account — that is the path for future membership inquiries.', 'snf-club-circuit' ); ?></p>
			</div>
			<p class="snfcc-portal-stream__actions">
				<a class="snfcc-btn snfcc-btn--solid" href="<?php echo esc_url( $waitlist ); ?>" target="_blank" rel="noopener noreferrer">
					<?php esc_html_e( 'Waiting list', 'snf-club-circuit' ); ?>
				</a>
				<a class="snfcc-btn" href="<?php echo esc_url( wc_get_account_endpoint_url( 'club-events' ) ); ?>">
					<?php esc_html_e( 'View events', 'snf-club-circuit' ); ?>
				</a>
			</p>
		</li>

		<li class="snfcc-portal-stream__item">
			<div class="snfcc-portal-stream__copy">
				<p class="snfcc-wc-eyebrow"><?php esc_html_e( 'Single sign-on', 'snf-club-circuit' ); ?></p>
				<p><?php esc_html_e( 'Connect XCIV Social and XCIV Courier under Profile so your selected account signs in once across the network.', 'snf-club-circuit' ); ?></p>
			</div>
			<a class="snfcc-btn" href="<?php echo esc_url( $profile_url ); ?>">
				<?php esc_html_e( 'Manage SSO', 'snf-club-circuit' ); ?>
			</a>
		</li>
	</ul>
</section>
