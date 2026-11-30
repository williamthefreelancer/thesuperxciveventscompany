<?php
/**
 * My Account — Club events.
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$user_id = get_current_user_id();
$club    = snfcc_get_user_home_club( $user_id );
$title   = $club ? $club['title'] : __( 'Your club', 'snf-club-circuit' );
$events  = function_exists( 'snfcc_get_portal_events' ) ? snfcc_get_portal_events( $user_id ) : array();
?>

<section class="snfcc-wc-panel snfcc-events">
	<p class="snfcc-wc-eyebrow"><?php echo esc_html( $title ); ?></p>
	<p class="snfcc-wc-panel__lede">
		<?php esc_html_e( 'Upcoming gatherings and road events for your home club. After The Township Backways Route, continue on XCIV Social to stay on the membership waiting path.', 'snf-club-circuit' ); ?>
	</p>

	<?php if ( empty( $events ) ) : ?>
		<div class="snfcc-wc-empty">
			<p><?php esc_html_e( 'No club events are listed yet.', 'snf-club-circuit' ); ?></p>
		</div>
	<?php else : ?>
		<ul class="snfcc-events__list">
			<?php foreach ( $events as $event ) : ?>
				<li class="snfcc-events__item" data-status="<?php echo esc_attr( $event['status'] ); ?>">
					<div class="snfcc-events__copy">
						<p class="snfcc-wc-eyebrow"><?php echo esc_html( $event['status_label'] ); ?></p>
						<h3 class="snfcc-events__title"><?php echo esc_html( $event['title'] ); ?></h3>
						<p class="snfcc-events__meta">
							<span><?php echo esc_html( $event['when'] ); ?></span>
							<span aria-hidden="true"> · </span>
							<span><?php echo esc_html( $event['where'] ); ?></span>
						</p>
						<p class="snfcc-events__lede"><?php echo esc_html( $event['lede'] ); ?></p>
					</div>
					<?php if ( ! empty( $event['cta']['url'] ) ) : ?>
						<p class="snfcc-events__actions">
							<a
								class="snfcc-btn<?php echo 'waitlist' === $event['status'] ? ' snfcc-btn--solid' : ''; ?>"
								href="<?php echo esc_url( $event['cta']['url'] ); ?>"
								<?php echo false !== strpos( $event['cta']['url'], 'xcivsocial.com' ) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?>
							>
								<?php echo esc_html( $event['cta']['label'] ); ?>
							</a>
						</p>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</section>
