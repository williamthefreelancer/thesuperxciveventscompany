<?php
/**
 * CLI smoke test for membership grant + cron.
 *
 * Usage: php wp-cli.phar eval-file wp-content/themes/snf-club-circuit/bin/smoke-membership.php
 *
 * @package SNF_Club_Circuit
 */

if ( ! class_exists( 'WooCommerce' ) || ! function_exists( 'snfcc_get_membership' ) ) {
	fwrite( STDERR, "WooCommerce/membership not loaded\n" );
	exit( 1 );
}

$gateways = WC()->payment_gateways()->payment_gateways();
if ( isset( $gateways['cod'] ) ) {
	$gateways['cod']->update_option( 'enabled', 'yes' );
	$gateways['cod']->update_option( 'enable_for_virtual', 'yes' );
}

$product_id = snfcc_get_membership_product_id();
$user       = get_user_by( 'login', 'member-test' );
if ( ! $user || ! $product_id ) {
	fwrite( STDERR, "Missing user or product\n" );
	exit( 1 );
}

$order = wc_create_order(
	array(
		'customer_id' => $user->ID,
		'status'      => 'pending',
	)
);
$order->add_product( wc_get_product( $product_id ), 1 );
$order->set_address(
	array(
		'first_name' => 'Member',
		'last_name'  => 'Test',
		'email'      => $user->user_email,
		'country'    => 'US',
	),
	'billing'
);
$order->set_payment_method( 'cod' );
$order->calculate_totals();
$order->save();

$order_id = $order->get_id();
$order->update_status( 'processing', 'Smoke test payment' );

$membership = snfcc_get_membership( $user->ID );
$active     = snfcc_user_has_active_membership( $user->ID ) ? 'yes' : 'no';

echo "ORDER={$order_id}\n";
echo "ACTIVE={$active}\n";
echo "STATUS={$membership['status']}\n";
echo "EXPIRES=" . snfcc_format_membership_date( $membership['expires_at'] ) . "\n";

// Force near-expiry reminder path.
$near = time() + ( 3 * DAY_IN_SECONDS );
update_user_meta( $user->ID, SNFCC_MEMBERSHIP_EXPIRES_AT, $near );
delete_user_meta( $user->ID, SNFCC_MEMBERSHIP_REMINDERS );

// Avoid sending real mail noise: short-circuit.
add_filter( 'snfcc_send_membership_reminder', '__return_false' );
do_action( 'snfcc_membership_daily' );

// Expire path.
update_user_meta( $user->ID, SNFCC_MEMBERSHIP_EXPIRES_AT, time() - DAY_IN_SECONDS );
do_action( 'snfcc_membership_daily' );
$after = snfcc_get_membership( $user->ID );
echo "AFTER_CRON_STATUS={$after['status']}\n";

echo "SMOKE_OK\n";
