<?php
/**
 * My Account — Messages inbox.
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$user_id = get_current_user_id();
$threads = function_exists( 'snfcc_get_portal_threads' ) ? snfcc_get_portal_threads( $user_id ) : array();
$with    = isset( $_GET['with'] ) ? sanitize_text_field( wp_unslash( $_GET['with'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

$active_index = 0;
if ( $with && ! empty( $threads ) ) {
	foreach ( $threads as $index => $thread ) {
		if ( (string) $thread['id'] === (string) $with ) {
			$active_index = $index;
			break;
		}
	}
}
?>

<section class="snfcc-wc-panel snfcc-messages" data-snfcc-messages>
	<?php if ( empty( $threads ) ) : ?>
		<div class="snfcc-wc-empty">
			<p><?php esc_html_e( 'No messages yet.', 'snf-club-circuit' ); ?></p>
			<p>
				<a class="snfcc-btn" href="<?php echo esc_url( wc_get_account_endpoint_url( 'member-directory' ) ); ?>">
					<?php esc_html_e( 'Open directory', 'snf-club-circuit' ); ?>
				</a>
			</p>
		</div>
	<?php else : ?>
		<div class="snfcc-messages__shell">
			<aside class="snfcc-messages__threads" aria-label="<?php esc_attr_e( 'Conversations', 'snf-club-circuit' ); ?>">
				<ul class="snfcc-messages__thread-list" role="list">
					<?php foreach ( $threads as $index => $thread ) : ?>
						<li>
							<button
								type="button"
								class="snfcc-messages__thread<?php echo $index === $active_index ? ' is-active' : ''; ?><?php echo ! empty( $thread['unread'] ) ? ' is-unread' : ''; ?>"
								data-thread-id="<?php echo esc_attr( $thread['id'] ); ?>"
								aria-pressed="<?php echo $index === $active_index ? 'true' : 'false'; ?>"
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
						class="snfcc-messages__pane<?php echo $index === $active_index ? ' is-active' : ''; ?>"
						data-thread-pane="<?php echo esc_attr( $thread['id'] ); ?>"
						<?php echo $index === $active_index ? '' : 'hidden'; ?>
					>
						<header class="snfcc-messages__pane-head">
							<span class="snfcc-messages__avatar" aria-hidden="true"><?php echo esc_html( $thread['initials'] ); ?></span>
							<div>
								<h2 class="snfcc-messages__pane-title"><?php echo esc_html( $thread['name'] ); ?></h2>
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
