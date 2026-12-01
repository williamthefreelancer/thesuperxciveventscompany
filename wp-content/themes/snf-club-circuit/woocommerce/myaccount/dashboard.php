<?php
/**
 * Custom My Account dashboard — portal home.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package SNF_Club_Circuit
 * @version 4.4.1
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$user_id    = get_current_user_id();
$user       = wp_get_current_user();
$club       = snfcc_get_user_home_club( $user_id );
$membership = snfcc_get_membership( $user_id );
$active     = snfcc_user_has_active_membership( $user_id );
$events     = function_exists( 'snfcc_get_portal_events' ) ? array_slice( snfcc_get_portal_events( $user_id ), 0, 3 ) : array();
$avatar     = get_avatar_url( $user_id, array( 'size' => 160 ) );
$profile    = wc_get_account_endpoint_url( 'edit-account' );
$events_url = wc_get_account_endpoint_url( 'club-events' );
?>

<section class="snfcc-portal-home">
	<div class="snfcc-profile-card">
		<span class="snfcc-profile-card__avatar" aria-hidden="true">
			<?php if ( $avatar ) : ?>
				<img src="<?php echo esc_url( $avatar ); ?>" alt="">
			<?php else : ?>
				<?php echo esc_html( snfcc_portal_initials( $user->display_name ) ); ?>
			<?php endif; ?>
		</span>
		<div class="snfcc-profile-card__copy">
			<p class="snfcc-profile-card__name"><?php echo esc_html( $user->display_name ); ?></p>
			<?php if ( $club ) : ?>
				<p class="snfcc-profile-card__meta"><?php echo esc_html( $club['title'] ); ?></p>
			<?php endif; ?>
			<p class="snfcc-profile-card__meta">
				<?php
				if ( $active ) {
					printf(
						/* translators: %s: expiry date */
						esc_html__( 'Active through %s', 'snf-club-circuit' ),
						esc_html( snfcc_format_membership_date( $membership['expires_at'] ) )
					);
				} elseif ( 'expired' === $membership['status'] ) {
					esc_html_e( 'Membership expired', 'snf-club-circuit' );
				} else {
					esc_html_e( 'No active membership', 'snf-club-circuit' );
				}
				?>
			</p>
		</div>
		<p class="snfcc-profile-card__actions">
			<a class="snfcc-btn" href="<?php echo esc_url( $profile ); ?>">
				<?php esc_html_e( 'Edit profile', 'snf-club-circuit' ); ?>
			</a>
		</p>
	</div>

	<?php if ( ! empty( $events ) ) : ?>
		<section class="snfcc-portal-home__schedule" aria-labelledby="snfcc-home-schedule-heading">
			<header class="snfcc-portal-home__schedule-head">
				<h2 id="snfcc-home-schedule-heading" class="snfcc-portal-home__schedule-title">
					<?php esc_html_e( 'Upcoming', 'snf-club-circuit' ); ?>
				</h2>
				<a class="snfcc-rail-panel__more" href="<?php echo esc_url( $events_url ); ?>">
					<?php esc_html_e( 'All events', 'snf-club-circuit' ); ?>
				</a>
			</header>
			<ol class="snfcc-home-schedule">
				<?php foreach ( $events as $event ) : ?>
					<li class="snfcc-home-schedule__item" data-status="<?php echo esc_attr( $event['status'] ); ?>">
						<p class="snfcc-home-schedule__title">
							<?php if ( ! empty( $event['cta']['url'] ) ) : ?>
								<a href="<?php echo esc_url( $event['cta']['url'] ); ?>"
									<?php echo false !== strpos( $event['cta']['url'], 'http' ) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>
								>
									<?php echo esc_html( $event['title'] ); ?>
								</a>
							<?php else : ?>
								<a href="<?php echo esc_url( $events_url ); ?>">
									<?php echo esc_html( $event['title'] ); ?>
								</a>
							<?php endif; ?>
						</p>
						<p class="snfcc-home-schedule__when"><?php echo esc_html( $event['when'] ); ?></p>
					</li>
				<?php endforeach; ?>
			</ol>
		</section>
	<?php endif; ?>
</section>
