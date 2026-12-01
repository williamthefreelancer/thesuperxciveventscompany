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
$members  = function_exists( 'snfcc_get_portal_directory' ) ? snfcc_get_portal_directory( $user_id ) : array();
$messages = wc_get_account_endpoint_url( 'messages' );
$profile  = wc_get_account_endpoint_url( 'edit-account' );
?>

<section class="snfcc-wc-panel snfcc-directory" data-snfcc-directory>
	<?php if ( empty( $members ) ) : ?>
		<div class="snfcc-wc-empty">
			<p><?php esc_html_e( 'No members listed yet.', 'snf-club-circuit' ); ?></p>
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
						<?php if ( ! empty( $member['avatar'] ) ) : ?>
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
							<a class="snfcc-btn" href="<?php echo esc_url( $profile ); ?>">
								<?php esc_html_e( 'Profile', 'snf-club-circuit' ); ?>
							</a>
						<?php else : ?>
							<a class="snfcc-btn" href="<?php echo esc_url( add_query_arg( 'with', rawurlencode( (string) $member['id'] ), $messages ) ); ?>">
								<?php esc_html_e( 'Message', 'snf-club-circuit' ); ?>
							</a>
						<?php endif; ?>
					</p>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</section>
