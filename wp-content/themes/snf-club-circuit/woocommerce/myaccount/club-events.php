<?php
/**
 * My Account — Club events.
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$club = snfcc_get_user_home_club( get_current_user_id() );
$title = $club ? $club['title'] : __( 'Your club', 'snf-club-circuit' );
?>

<section class="snfcc-wc-panel">
	<p class="snfcc-wc-eyebrow"><?php echo esc_html( $title ); ?></p>
	<h2 class="snfcc-display snfcc-wc-subtitle"><?php esc_html_e( 'Club events', 'snf-club-circuit' ); ?></h2>
	<p class="snfcc-wc-panel__lede">
		<?php esc_html_e( 'Upcoming gatherings and road events for your home club will appear here.', 'snf-club-circuit' ); ?>
	</p>

	<div class="snfcc-wc-empty">
		<p><?php esc_html_e( 'No club events are listed yet.', 'snf-club-circuit' ); ?></p>
	</div>
</section>
