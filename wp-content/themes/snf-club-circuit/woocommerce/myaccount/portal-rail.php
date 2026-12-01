<?php
/**
 * My Account — right context rail.
 *
 * Compact membership status, members peek, and event schedule.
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

$members = function_exists( 'snfcc_get_portal_directory' ) ? snfcc_get_portal_directory( $user_id ) : array();
$members = array_values(
	array_filter(
		$members,
		static function ( $member ) {
			return empty( $member['is_self'] );
		}
	)
);
$members = array_slice( $members, 0, 4 );

$events = function_exists( 'snfcc_get_portal_events' ) ? snfcc_get_portal_events( $user_id ) : array();
$events = array_slice( $events, 0, 3 );

$directory_url = wc_get_account_endpoint_url( 'member-directory' );
$events_url    = wc_get_account_endpoint_url( 'club-events' );
$messages_url  = wc_get_account_endpoint_url( 'messages' );
?>

<div class="snfcc-portal-rail">
	<section class="snfcc-portal-rail__block snfcc-portal-rail__block--identity">
		<p class="snfcc-wc-eyebrow"><?php esc_html_e( 'Member', 'snf-club-circuit' ); ?></p>
		<p class="snfcc-portal-rail__name"><?php echo esc_html( $user->display_name ); ?></p>
		<?php if ( $club ) : ?>
			<p class="snfcc-portal-rail__meta"><?php echo esc_html( $club['title'] ); ?></p>
		<?php endif; ?>

		<div class="snfcc-portal-rail__membership">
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
			</p>
		</div>
	</section>

	<section class="snfcc-portal-rail__block snfcc-rail-panel" aria-labelledby="snfcc-rail-members-heading">
		<header class="snfcc-rail-panel__head">
			<div>
				<p class="snfcc-wc-eyebrow"><?php esc_html_e( 'Club', 'snf-club-circuit' ); ?></p>
				<h2 id="snfcc-rail-members-heading" class="snfcc-rail-panel__title">
					<?php esc_html_e( 'Members', 'snf-club-circuit' ); ?>
				</h2>
			</div>
			<a class="snfcc-rail-panel__more" href="<?php echo esc_url( $directory_url ); ?>">
				<?php esc_html_e( 'Directory', 'snf-club-circuit' ); ?>
			</a>
		</header>

		<?php if ( empty( $members ) ) : ?>
			<p class="snfcc-rail-panel__empty">
				<?php esc_html_e( 'Directory listings will appear here.', 'snf-club-circuit' ); ?>
			</p>
		<?php else : ?>
			<ul class="snfcc-rail-members">
				<?php foreach ( $members as $index => $member ) : ?>
					<li class="snfcc-rail-members__item" style="--snfcc-rail-i: <?php echo esc_attr( (string) $index ); ?>">
						<span class="snfcc-rail-members__avatar" aria-hidden="true">
							<?php echo esc_html( $member['initials'] ); ?>
						</span>
						<div class="snfcc-rail-members__copy">
							<p class="snfcc-rail-members__name"><?php echo esc_html( $member['name'] ); ?></p>
							<p class="snfcc-rail-members__meta"><?php echo esc_html( $member['role'] ); ?></p>
						</div>
						<a
							class="snfcc-rail-members__action"
							href="<?php echo esc_url( $messages_url ); ?>"
							aria-label="<?php echo esc_attr( sprintf( /* translators: %s: member name */ __( 'Message %s', 'snf-club-circuit' ), $member['name'] ) ); ?>"
						>
							<span aria-hidden="true"><?php esc_html_e( 'Msg', 'snf-club-circuit' ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</section>

	<section class="snfcc-portal-rail__block snfcc-rail-panel snfcc-rail-panel--schedule" aria-labelledby="snfcc-rail-schedule-heading">
		<header class="snfcc-rail-panel__head">
			<div>
				<p class="snfcc-wc-eyebrow"><?php esc_html_e( 'Upcoming', 'snf-club-circuit' ); ?></p>
				<h2 id="snfcc-rail-schedule-heading" class="snfcc-rail-panel__title">
					<?php esc_html_e( 'Schedule', 'snf-club-circuit' ); ?>
				</h2>
			</div>
			<a class="snfcc-rail-panel__more" href="<?php echo esc_url( $events_url ); ?>">
				<?php esc_html_e( 'All events', 'snf-club-circuit' ); ?>
			</a>
		</header>

		<?php if ( empty( $events ) ) : ?>
			<p class="snfcc-rail-panel__empty">
				<?php esc_html_e( 'No club events listed yet.', 'snf-club-circuit' ); ?>
			</p>
		<?php else : ?>
			<ol class="snfcc-rail-schedule">
				<?php foreach ( $events as $index => $event ) : ?>
					<li
						class="snfcc-rail-schedule__item"
						data-status="<?php echo esc_attr( $event['status'] ); ?>"
						style="--snfcc-rail-i: <?php echo esc_attr( (string) $index ); ?>"
					>
						<div class="snfcc-rail-schedule__mark" aria-hidden="true"></div>
						<div class="snfcc-rail-schedule__copy">
							<p class="snfcc-rail-schedule__status"><?php echo esc_html( $event['status_label'] ); ?></p>
							<p class="snfcc-rail-schedule__title">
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
							<p class="snfcc-rail-schedule__when"><?php echo esc_html( $event['when'] ); ?></p>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>
		<?php endif; ?>
	</section>
</div>
