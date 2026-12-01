<?php
/**
 * My Account — Find Other Clubs.
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$user_id      = get_current_user_id();
$home_slug    = snfcc_get_user_home_club_slug( $user_id );
$has_home     = (bool) $home_slug;
$clubs        = snfcc_get_clubs_ordered();
$profile_url  = wc_get_account_endpoint_url( 'edit-account' );
$notice       = isset( $_GET['snfcc_club'] ) ? sanitize_key( wp_unslash( $_GET['snfcc_club'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
?>

<section class="snfcc-wc-panel snfcc-find-clubs" data-snfcc-find-clubs>
	<p class="snfcc-wc-panel__lede">
		<?php esc_html_e( 'Search the reciprocal circuit and select the club your account belongs to. Other clubs stay available once your account is linked to your home club.', 'snf-club-circuit' ); ?>
	</p>

	<?php if ( 'saved' === $notice ) : ?>
		<p class="snfcc-wc-panel__note" role="status">
			<?php esc_html_e( 'Your account is now associated with that club.', 'snf-club-circuit' ); ?>
		</p>
	<?php elseif ( 'invalid' === $notice ) : ?>
		<p class="snfcc-wc-panel__note" role="alert">
			<?php esc_html_e( 'That club could not be linked to your account. Choose a club from the list.', 'snf-club-circuit' ); ?>
		</p>
	<?php endif; ?>

	<div class="snfcc-directory__tools snfcc-find-clubs__search--mobile">
		<label class="snfcc-directory__search">
			<span class="screen-reader-text"><?php esc_html_e( 'Search clubs', 'snf-club-circuit' ); ?></span>
			<input
				type="search"
				placeholder="<?php esc_attr_e( 'Search clubs by name or region…', 'snf-club-circuit' ); ?>"
				data-clubs-search
				autocomplete="off"
			>
		</label>
	</div>

	<?php if ( ! $has_home ) : ?>
		<p class="snfcc-wc-panel__note">
			<?php esc_html_e( 'Select your home club below to associate it with this account. You can then explore the rest of the circuit.', 'snf-club-circuit' ); ?>
		</p>
	<?php endif; ?>

	<ul class="snfcc-wc-club-list">
		<?php foreach ( $clubs as $club ) : ?>
			<?php
			$is_home = $has_home && $home_slug === $club['slug'];
			$url     = snfcc_get_page_url( $club['slug'] );
			$search  = strtolower(
				trim(
					$club['title'] . ' ' . $club['scope'] . ' ' . $club['lede'] . ' ' . ( $club['mark_label'] ?? '' )
				)
			);
			?>
			<li
				class="snfcc-wc-club-list__item<?php echo $is_home ? ' is-home' : ''; ?>"
				data-clubs-item
				data-search="<?php echo esc_attr( $search ); ?>"
			>
				<div class="snfcc-wc-club-list__copy">
					<p class="snfcc-wc-eyebrow">
						<?php
						echo $is_home
							? esc_html__( 'Your home club', 'snf-club-circuit' )
							: esc_html( $club['scope'] );
						?>
					</p>
					<h3 class="snfcc-wc-club-list__title"><?php echo esc_html( $club['title'] ); ?></h3>
					<p><?php echo esc_html( $club['lede'] ); ?></p>
				</div>
				<p class="snfcc-wc-club-list__action">
					<?php if ( $is_home ) : ?>
						<a class="snfcc-btn" href="<?php echo esc_url( wc_get_account_endpoint_url( 'club-events' ) ); ?>">
							<?php esc_html_e( 'View club events', 'snf-club-circuit' ); ?>
						</a>
					<?php elseif ( $has_home ) : ?>
						<a class="snfcc-btn" href="<?php echo esc_url( $url ); ?>">
							<?php esc_html_e( 'View club', 'snf-club-circuit' ); ?>
						</a>
						<form class="snfcc-find-clubs__select" method="post" action="">
							<?php wp_nonce_field( 'snfcc_select_home_club', 'snfcc_select_home_club_nonce' ); ?>
							<input type="hidden" name="snfcc_action" value="select_home_club">
							<input type="hidden" name="snfcc_home_club" value="<?php echo esc_attr( $club['slug'] ); ?>">
							<button type="submit" class="snfcc-btn snfcc-btn--quiet">
								<?php esc_html_e( 'Make my club', 'snf-club-circuit' ); ?>
							</button>
						</form>
					<?php else : ?>
						<form class="snfcc-find-clubs__select" method="post" action="">
							<?php wp_nonce_field( 'snfcc_select_home_club', 'snfcc_select_home_club_nonce' ); ?>
							<input type="hidden" name="snfcc_action" value="select_home_club">
							<input type="hidden" name="snfcc_home_club" value="<?php echo esc_attr( $club['slug'] ); ?>">
							<button type="submit" class="snfcc-btn">
								<?php esc_html_e( 'Select as my club', 'snf-club-circuit' ); ?>
							</button>
						</form>
					<?php endif; ?>
				</p>
			</li>
		<?php endforeach; ?>
	</ul>

	<p class="snfcc-directory__empty snfcc-wc-panel__note" data-clubs-empty hidden>
		<?php esc_html_e( 'No clubs match that search.', 'snf-club-circuit' ); ?>
	</p>

	<?php if ( $has_home ) : ?>
		<p class="snfcc-wc-panel__note">
			<a href="<?php echo esc_url( $profile_url ); ?>">
				<?php esc_html_e( 'Change home club in Profile', 'snf-club-circuit' ); ?>
			</a>
		</p>
	<?php endif; ?>
</section>
