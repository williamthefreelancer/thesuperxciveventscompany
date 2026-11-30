<?php
/**
 * My Account — Messages.
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<section class="snfcc-wc-panel">
	<h2 class="snfcc-display snfcc-wc-subtitle"><?php esc_html_e( 'Messages', 'snf-club-circuit' ); ?></h2>
	<p class="snfcc-wc-panel__lede">
		<?php esc_html_e( 'Direct messages between members and club desks will show up here.', 'snf-club-circuit' ); ?>
	</p>

	<div class="snfcc-wc-empty">
		<p><?php esc_html_e( 'You have no messages yet.', 'snf-club-circuit' ); ?></p>
	</div>
</section>
