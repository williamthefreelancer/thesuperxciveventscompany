<?php
/**
 * My Account — Messages (Instagram-style inbox).
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$user_id = get_current_user_id();
$threads = function_exists( 'snfcc_get_portal_threads' ) ? snfcc_get_portal_threads( $user_id ) : array();
$active  = ! empty( $threads[0] ) ? $threads[0] : null;
?>

<section class="snfcc-wc-panel snfcc-messages" data-snfcc-messages>
	<p class="snfcc-wc-panel__lede">
		<?php esc_html_e( 'Direct messages with club desks and fellow members — same rhythm as a private social inbox.', 'snf-club-circuit' ); ?>
	</p>

	<?php if ( empty( $threads ) ) : ?>
		<div class="snfcc-wc-empty">
			<p><?php esc_html_e( 'You have no messages yet.', 'snf-club-circuit' ); ?></p>
		</div>
	<?php else : ?>
		<div class="snfcc-messages__shell">
			<aside class="snfcc-messages__threads" aria-label="<?php esc_attr_e( 'Conversations', 'snf-club-circuit' ); ?>">
				<header class="snfcc-messages__threads-head">
					<p class="snfcc-wc-eyebrow"><?php esc_html_e( 'Inbox', 'snf-club-circuit' ); ?></p>
				</header>
				<ul class="snfcc-messages__thread-list" role="list">
					<?php foreach ( $threads as $index => $thread ) : ?>
						<li>
							<button
								type="button"
								class="snfcc-messages__thread<?php echo 0 === $index ? ' is-active' : ''; ?><?php echo ! empty( $thread['unread'] ) ? ' is-unread' : ''; ?>"
								data-thread-id="<?php echo esc_attr( $thread['id'] ); ?>"
								aria-pressed="<?php echo 0 === $index ? 'true' : 'false'; ?>"
							>
								<span class="snfcc-messages__avatar" aria-hidden="true"><?php echo esc_html( $thread['initials'] ); ?></span>
								<span class="snfcc-messages__thread-copy">
									<span class="snfcc-messages__thread-name"><?php echo esc_html( $thread['name'] ); ?></span>
									<span class="snfcc-messages__thread-preview"><?php echo esc_html( $thread['preview'] ); ?></span>
								</span>
								<span class="snfcc-messages__thread-time"><?php echo esc_html( $thread['time'] ); ?></span>
							</button>
						</li>
					<?php endforeach; ?>
				</ul>
			</aside>

			<div class="snfcc-messages__stage">
				<?php foreach ( $threads as $index => $thread ) : ?>
					<article
						class="snfcc-messages__pane<?php echo 0 === $index ? ' is-active' : ''; ?>"
						data-thread-pane="<?php echo esc_attr( $thread['id'] ); ?>"
						<?php echo 0 === $index ? '' : 'hidden'; ?>
					>
						<header class="snfcc-messages__pane-head">
							<span class="snfcc-messages__avatar" aria-hidden="true"><?php echo esc_html( $thread['initials'] ); ?></span>
							<div>
								<h2 class="snfcc-messages__pane-title"><?php echo esc_html( $thread['name'] ); ?></h2>
								<p class="snfcc-messages__pane-meta"><?php esc_html_e( 'Member portal · private', 'snf-club-circuit' ); ?></p>
							</div>
						</header>

						<div class="snfcc-messages__feed" role="log" aria-live="polite">
							<?php foreach ( $thread['messages'] as $message ) : ?>
								<div class="snfcc-messages__bubble snfcc-messages__bubble--<?php echo 'me' === $message['from'] ? 'me' : 'them'; ?>">
									<p><?php echo esc_html( $message['text'] ); ?></p>
									<time><?php echo esc_html( $message['time'] ); ?></time>
								</div>
							<?php endforeach; ?>
						</div>

						<form class="snfcc-messages__composer" data-thread-composer="<?php echo esc_attr( $thread['id'] ); ?>">
							<label class="screen-reader-text" for="snfcc-msg-<?php echo esc_attr( $thread['id'] ); ?>">
								<?php esc_html_e( 'Message', 'snf-club-circuit' ); ?>
							</label>
							<textarea
								id="snfcc-msg-<?php echo esc_attr( $thread['id'] ); ?>"
								name="message"
								rows="1"
								placeholder="<?php esc_attr_e( 'Message…', 'snf-club-circuit' ); ?>"
								required
							></textarea>
							<button class="snfcc-btn snfcc-btn--solid" type="submit">
								<?php esc_html_e( 'Send', 'snf-club-circuit' ); ?>
							</button>
						</form>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>
</section>
