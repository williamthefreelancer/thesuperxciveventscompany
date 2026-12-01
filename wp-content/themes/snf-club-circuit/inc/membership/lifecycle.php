<?php
/**
 * Membership grant / extend on paid orders.
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Grant or extend membership when an order is paid / completed.
 *
 * @param int $order_id Order ID.
 */
function snfcc_grant_membership_from_order( $order_id ) {
	$order = wc_get_order( $order_id );
	if ( ! $order instanceof WC_Order ) {
		return;
	}

	if ( $order->get_meta( '_snfcc_membership_granted' ) ) {
		return;
	}

	// Soho House-style hold: do not grant until the desk completes review.
	if ( 'yes' === $order->get_meta( '_snfcc_membership_hold' ) && ! in_array( $order->get_status(), array( 'completed' ), true ) ) {
		return;
	}

	$user_id = $order->get_user_id();
	if ( ! $user_id ) {
		$email = $order->get_billing_email();
		if ( $email ) {
			$user = get_user_by( 'email', $email );
			if ( $user ) {
				$user_id = (int) $user->ID;
			}
		}
	}

	if ( ! $user_id ) {
		return;
	}

	$membership_item = null;
	$product_id      = 0;
	$duration_days   = 0;

	foreach ( $order->get_items() as $item ) {
		if ( ! $item instanceof WC_Order_Item_Product ) {
			continue;
		}
		$pid = $item->get_product_id();
		if ( ! snfcc_product_is_membership( $pid ) ) {
			continue;
		}
		$membership_item = $item;
		$product_id      = $pid;
		$duration_days   = snfcc_get_membership_duration_days( $pid );
		break;
	}

	if ( ! $membership_item || ! $product_id ) {
		return;
	}

	$now      = time();
	$existing = snfcc_get_membership( $user_id );
	$base     = $now;

	// Extend from current expiry if still active.
	if ( ! empty( $existing['expires_at'] ) && $existing['expires_at'] > $now ) {
		$base = (int) $existing['expires_at'];
	}

	$expires_at = $base + ( DAY_IN_SECONDS * $duration_days );
	$started_at = ! empty( $existing['started_at'] ) ? (int) $existing['started_at'] : $now;

	update_user_meta( $user_id, SNFCC_MEMBERSHIP_STATUS, 'active' );
	update_user_meta( $user_id, SNFCC_MEMBERSHIP_PRODUCT_ID, $product_id );
	update_user_meta( $user_id, SNFCC_MEMBERSHIP_STARTED_AT, $started_at );
	update_user_meta( $user_id, SNFCC_MEMBERSHIP_EXPIRES_AT, $expires_at );
	update_user_meta( $user_id, SNFCC_MEMBERSHIP_ORDER_ID, $order_id );
	delete_user_meta( $user_id, SNFCC_MEMBERSHIP_REMINDERS );

	$membership_number = snfcc_ensure_user_membership_number( $user_id );
	if ( $membership_number ) {
		$order->update_meta_data( '_snfcc_membership_number', $membership_number );
	}

	$order->update_meta_data( '_snfcc_membership_granted', 'yes' );
	$order->update_meta_data( '_snfcc_membership_expires_at', $expires_at );
	$order->add_order_note(
		sprintf(
			/* translators: 1: user ID, 2: expiry date */
			__( 'Membership granted/extended for user #%1$d until %2$s.', 'snf-club-circuit' ),
			$user_id,
			snfcc_format_membership_date( $expires_at )
		)
	);
	$order->save();

	/**
	 * Fires after membership is granted from an order.
	 *
	 * @param int $user_id  User ID.
	 * @param int $order_id Order ID.
	 * @param int $expires_at Expiry timestamp.
	 */
	do_action( 'snfcc_membership_granted', $user_id, $order_id, $expires_at );
}
add_action( 'woocommerce_order_status_processing', 'snfcc_grant_membership_from_order', 20 );
add_action( 'woocommerce_order_status_completed', 'snfcc_grant_membership_from_order', 20 );

/**
 * Also grant when payment is complete (covers gateways that skip processing).
 *
 * @param int $order_id Order ID.
 */
function snfcc_grant_membership_on_payment_complete( $order_id ) {
	snfcc_grant_membership_from_order( $order_id );
}
add_action( 'woocommerce_payment_complete', 'snfcc_grant_membership_on_payment_complete', 20 );
