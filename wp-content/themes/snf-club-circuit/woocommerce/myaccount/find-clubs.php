<?php
/**
 * My Account — Find Other Clubs.
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$home_slug = snfcc_get_user_home_club_slug( get_current_user_id() );
$home_club = snfcc_get_user_home_club( get_current_user_id() );
$clubs     = snfcc_get_clubs_ordered();
?>

<section class="snfcc-wc-panel">
	<h2 class="snfcc-display snfcc-wc-subtitle"><?php esc_html_e( 'Find Other Clubs', 'snf-club-circuit' ); ?></h2>
	<p class="snfcc-wc-panel__lede">
		<?php esc_html_e( 'Explore the rest of the reciprocal circuit beyond your home club.', 'snf-club-circuit' ); ?>
	</p>

	<ul class="snfcc-wc-club-list">
		<?php foreach ( $clubs as $club ) : ?>
			<?php
			$is_home = $home_slug && $home_slug === $club['slug'];
			$url     = snfcc_get_page_url( $club['slug'] );
			?>
			<li class="snfcc-wc-club-list__item<?php echo $is_home ? ' is-home' : ''; ?>">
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
					<?php else : ?>
						<a class="snfcc-btn" href="<?php echo esc_url( $url ); ?>">
							<?php esc_html_e( 'View club', 'snf-club-circuit' ); ?>
						</a>
					<?php endif; ?>
				</p>
			</li>
		<?php endforeach; ?>
	</ul>

	<?php if ( ! $home_club ) : ?>
		<p class="snfcc-wc-panel__note">
			<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'edit-account' ) ); ?>">
				<?php esc_html_e( 'Set your home club in My Profile', 'snf-club-circuit' ); ?>
			</a>
		</p>
	<?php endif; ?>
</section>
