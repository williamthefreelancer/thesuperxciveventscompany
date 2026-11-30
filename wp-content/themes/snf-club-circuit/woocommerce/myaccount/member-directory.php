<?php
/**
 * My Account — Member directory.
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$user_id  = get_current_user_id();
$club     = snfcc_get_user_home_club( $user_id );
$title    = $club ? $club['title'] : __( 'Your club', 'snf-club-circuit' );
$members  = function_exists( 'snfcc_get_portal_directory' ) ? snfcc_get_portal_directory( $user_id ) : array();
$messages = wc_get_account_endpoint_url( 'messages' );
?>

<section class="snfcc-wc-panel snfcc-directory" data-snfcc-directory>
	<p class="snfcc-wc-eyebrow"><?php echo esc_html( $title ); ?></p>
	<p class="snfcc-wc-panel__lede">
		<?php esc_html_e( 'Find fellow members and club desks. Directory listings stay private to reciprocal members.', 'snf-club-circuit' ); ?>
	</p>

	<div class="snfcc-directory__tools">
		<label class="snfcc-directory__search">
			<span class="screen-reader-text"><?php esc_html_e( 'Search members', 'snf-club-circuit' ); ?></span>
			<input
				type="search"
				placeholder="<?php esc_attr_e( 'Search by name or club…', 'snf-club-circuit' ); ?>"
				data-directory-search
				autocomplete="off"
			>
		</label>
	</div>

	<?php if ( empty( $members ) ) : ?>
		<div class="snfcc-wc-empty">
			<p><?php esc_html_e( 'The member directory is coming online shortly.', 'snf-club-circuit' ); ?></p>
		</div>
	<?php else : ?>
		<ul class="snfcc-directory__list">
			<?php foreach ( $members as $member ) : ?>
				<li
					class="snfcc-directory__item<?php echo ! empty( $member['is_self'] ) ? ' is-self' : ''; ?>"
					data-directory-item
					data-search="<?php echo esc_attr( strtolower( $member['name'] . ' ' . $member['club'] . ' ' . $member['role'] ) ); ?>"
				>
					<span class="snfcc-directory__avatar" aria-hidden="true">
						<?php if ( ! empty( $member['avatar'] ) && ! empty( $member['is_self'] ) ) : ?>
							<img src="<?php echo esc_url( $member['avatar'] ); ?>" alt="">
						<?php else : ?>
							<?php echo esc_html( $member['initials'] ); ?>
						<?php endif; ?>
					</span>
					<div class="snfcc-directory__copy">
						<p class="snfcc-directory__name">
							<?php echo esc_html( $member['name'] ); ?>
							<?php if ( ! empty( $member['is_self'] ) ) : ?>
								<span class="snfcc-directory__badge"><?php esc_html_e( 'You', 'snf-club-circuit' ); ?></span>
							<?php endif; ?>
						</p>
						<p class="snfcc-directory__meta"><?php echo esc_html( $member['role'] ); ?></p>
						<p class="snfcc-directory__meta"><?php echo esc_html( $member['club'] . ' · ' . $member['city'] ); ?></p>
					</div>
					<p class="snfcc-directory__actions">
						<?php if ( ! empty( $member['is_self'] ) ) : ?>
							<a class="snfcc-btn" href="<?php echo esc_url( wc_get_account_endpoint_url( 'edit-account' ) ); ?>">
								<?php esc_html_e( 'Edit profile', 'snf-club-circuit' ); ?>
							</a>
						<?php else : ?>
							<a class="snfcc-btn" href="<?php echo esc_url( $messages ); ?>">
								<?php esc_html_e( 'Message', 'snf-club-circuit' ); ?>
							</a>
						<?php endif; ?>
					</p>
				</li>
			<?php endforeach; ?>
		</ul>
		<p class="snfcc-directory__empty snfcc-wc-panel__note" data-directory-empty hidden>
			<?php esc_html_e( 'No members match that search.', 'snf-club-circuit' ); ?>
		</p>
	<?php endif; ?>
</section>
