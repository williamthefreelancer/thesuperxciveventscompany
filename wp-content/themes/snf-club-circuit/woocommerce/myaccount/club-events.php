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
$events  = function_exists( 'snfcc_get_portal_events' ) ? snfcc_get_portal_events( $user_id ) : array();
?>

<section class="snfcc-wc-panel snfcc-events">
	<p class="snfcc-wc-panel__note">
		<?php esc_html_e( 'Featured circuit listings. Full calendars, RSVPs, and tickets open on XCIV Social.', 'snf-club-circuit' ); ?>
	</p>
	<?php if ( empty( $events ) ) : ?>
		<div class="snfcc-wc-empty snfcc-wc-empty--honest">
			<p><?php esc_html_e( 'No club events are listed yet.', 'snf-club-circuit' ); ?></p>
			<p>
				<a class="snfcc-btn snfcc-btn--solid" href="https://www.xcivsocial.com/events/" target="_blank" rel="noopener noreferrer">
					<?php esc_html_e( 'Browse XCIV Social events', 'snf-club-circuit' ); ?>
				</a>
			</p>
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
						<?php if ( ! empty( $event['lede'] ) ) : ?>
							<p class="snfcc-events__lede"><?php echo esc_html( $event['lede'] ); ?></p>
						<?php endif; ?>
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
		<p class="snfcc-events__actions" style="margin-top:1.25rem;">
			<a class="snfcc-btn" href="https://www.xcivsocial.com/events/" target="_blank" rel="noopener noreferrer">
				<?php esc_html_e( 'See all on XCIV Social', 'snf-club-circuit' ); ?>
			</a>
		</p>
	<?php endif; ?>
</section>
