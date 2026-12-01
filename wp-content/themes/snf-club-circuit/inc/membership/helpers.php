<?php
/**
 * Membership helpers.
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Membership meta keys.
 */
define( 'SNFCC_MEMBERSHIP_STATUS', '_snfcc_membership_status' );
define( 'SNFCC_MEMBERSHIP_PRODUCT_ID', '_snfcc_membership_product_id' );
define( 'SNFCC_MEMBERSHIP_STARTED_AT', '_snfcc_membership_started_at' );
define( 'SNFCC_MEMBERSHIP_EXPIRES_AT', '_snfcc_membership_expires_at' );
define( 'SNFCC_MEMBERSHIP_ORDER_ID', '_snfcc_membership_order_id' );
define( 'SNFCC_MEMBERSHIP_REMINDERS', '_snfcc_membership_reminders_sent' );
define( 'SNFCC_PRODUCT_IS_MEMBERSHIP', '_snfcc_is_membership' );
define( 'SNFCC_PRODUCT_DURATION_DAYS', '_snfcc_membership_duration_days' );
define( 'SNFCC_HOME_CLUB', '_snfcc_home_club' );
define( 'SNFCC_MEMBERSHIP_NUMBER', '_snfcc_membership_number' );

/**
 * Alphabet for five-character membership numbers (no ambiguous 0/O/1/I).
 *
 * @return string
 */
function snfcc_membership_number_alphabet() {
	return '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';
}

/**
 * Generate a unique five-character membership number.
 *
 * @return string
 */
function snfcc_generate_membership_number() {
	$alphabet = snfcc_membership_number_alphabet();
	$max      = strlen( $alphabet ) - 1;

	for ( $attempt = 0; $attempt < 40; $attempt++ ) {
		$code = '';
		for ( $i = 0; $i < 5; $i++ ) {
			$code .= $alphabet[ random_int( 0, $max ) ];
		}
		$existing = get_users(
			array(
				'meta_key'   => SNFCC_MEMBERSHIP_NUMBER,
				'meta_value' => $code,
				'number'     => 1,
				'fields'     => 'ID',
			)
		);
		if ( empty( $existing ) ) {
			return $code;
		}
	}

	return strtoupper( substr( wp_generate_password( 5, false, false ), 0, 5 ) );
}

/**
 * Ensure a user has a membership number; create one if missing.
 *
 * @param int $user_id User ID.
 * @return string
 */
function snfcc_ensure_user_membership_number( $user_id ) {
	$user_id = absint( $user_id );
	if ( ! $user_id ) {
		return '';
	}

	$existing = strtoupper( (string) get_user_meta( $user_id, SNFCC_MEMBERSHIP_NUMBER, true ) );
	if ( preg_match( '/^[A-Z0-9]{5}$/', $existing ) ) {
		return $existing;
	}

	$code = snfcc_generate_membership_number();
	update_user_meta( $user_id, SNFCC_MEMBERSHIP_NUMBER, $code );
	return $code;
}

/**
 * Find a member by club + membership number + legal name.
 *
 * @param string $club_slug Club slug.
 * @param string $number    Five-character membership number.
 * @param string $first     First name.
 * @param string $last      Last name.
 * @return WP_User|null
 */
function snfcc_find_member_by_credentials( $club_slug, $number, $first, $last ) {
	$club_slug = sanitize_title( $club_slug );
	$number    = strtoupper( preg_replace( '/[^A-Za-z0-9]/', '', (string) $number ) );
	$first     = strtolower( trim( (string) $first ) );
	$last      = strtolower( trim( (string) $last ) );

	if ( ! $club_slug || 5 !== strlen( $number ) || '' === $first || '' === $last ) {
		return null;
	}

	$users = get_users(
		array(
			'meta_key'   => SNFCC_MEMBERSHIP_NUMBER,
			'meta_value' => $number,
			'number'     => 5,
		)
	);

	foreach ( $users as $user ) {
		if ( ! $user instanceof WP_User ) {
			continue;
		}

		// Require an explicit home club match — never accept empty home club on club login.
		$home = snfcc_get_user_home_club_slug( $user->ID );
		if ( ! $home || $home !== $club_slug ) {
			continue;
		}

		$user_first = strtolower( trim( (string) $user->first_name ) );
		$user_last  = strtolower( trim( (string) $user->last_name ) );

		if ( $user_first === $first && $user_last === $last ) {
			return $user;
		}
	}

	return null;
}

/**
 * Stored home-club slug for a user.
 *
 * @param int $user_id User ID.
 * @return string
 */
function snfcc_get_user_home_club_slug( $user_id = 0 ) {
	$user_id = absint( $user_id ? $user_id : get_current_user_id() );
	if ( ! $user_id ) {
		return '';
	}
	return sanitize_title( (string) get_user_meta( $user_id, SNFCC_HOME_CLUB, true ) );
}

/**
 * Resolve the member's home club (falls back to first circuit club).
 *
 * @param int $user_id User ID.
 * @return array<string, mixed>|null
 */
function snfcc_get_user_home_club( $user_id = 0 ) {
	$slug = snfcc_get_user_home_club_slug( $user_id );
	$club = $slug ? snfcc_get_club( $slug ) : null;
	if ( $club ) {
		return $club;
	}

	$clubs = snfcc_get_clubs_ordered();
	return ! empty( $clubs[0] ) ? $clubs[0] : null;
}

/**
 * Whether a product is flagged as a membership product.
 *
 * @param int|WC_Product $product Product ID or object.
 * @return bool
 */
function snfcc_product_is_membership( $product ) {
	$product_id = $product instanceof WC_Product ? $product->get_id() : absint( $product );
	if ( ! $product_id ) {
		return false;
	}
	return 'yes' === get_post_meta( $product_id, SNFCC_PRODUCT_IS_MEMBERSHIP, true );
}

/**
 * Membership duration in days for a product.
 *
 * @param int $product_id Product ID.
 * @return int
 */
function snfcc_get_membership_duration_days( $product_id ) {
	$days = absint( get_post_meta( $product_id, SNFCC_PRODUCT_DURATION_DAYS, true ) );
	return $days > 0 ? $days : 365;
}

/**
 * Get membership data for a user.
 *
 * @param int $user_id User ID.
 * @return array{status:string,product_id:int,started_at:int,expires_at:int,order_id:int}
 */
function snfcc_get_membership( $user_id ) {
	$user_id = absint( $user_id );
	$status  = (string) get_user_meta( $user_id, SNFCC_MEMBERSHIP_STATUS, true );
	if ( '' === $status ) {
		$status = 'none';
	}

	return array(
		'status'     => $status,
		'product_id' => absint( get_user_meta( $user_id, SNFCC_MEMBERSHIP_PRODUCT_ID, true ) ),
		'started_at' => absint( get_user_meta( $user_id, SNFCC_MEMBERSHIP_STARTED_AT, true ) ),
		'expires_at' => absint( get_user_meta( $user_id, SNFCC_MEMBERSHIP_EXPIRES_AT, true ) ),
		'order_id'   => absint( get_user_meta( $user_id, SNFCC_MEMBERSHIP_ORDER_ID, true ) ),
	);
}

/**
 * Whether the user currently has an active (non-expired) membership.
 *
 * @param int $user_id User ID.
 * @return bool
 */
function snfcc_user_has_active_membership( $user_id ) {
	$membership = snfcc_get_membership( $user_id );
	if ( 'active' !== $membership['status'] ) {
		return false;
	}
	if ( $membership['expires_at'] && $membership['expires_at'] < time() ) {
		return false;
	}
	return true;
}

/**
 * Format membership expiry for display.
 *
 * @param int $timestamp Unix timestamp.
 * @return string
 */
function snfcc_format_membership_date( $timestamp ) {
	$timestamp = absint( $timestamp );
	if ( ! $timestamp ) {
		return '';
	}
	return date_i18n( get_option( 'date_format' ), $timestamp );
}

/**
 * Get the seeded / primary membership product ID.
 *
 * @return int
 */
function snfcc_get_membership_product_id() {
	$cached = absint( get_option( 'snfcc_membership_product_id', 0 ) );
	if ( $cached && snfcc_product_is_membership( $cached ) ) {
		return $cached;
	}

	$ids = get_posts(
		array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => SNFCC_PRODUCT_IS_MEMBERSHIP,
			'meta_value'     => 'yes',
		)
	);

	$id = ! empty( $ids[0] ) ? absint( $ids[0] ) : 0;
	if ( $id ) {
		update_option( 'snfcc_membership_product_id', $id, false );
	}
	return $id;
}

/**
 * Checkout / renew URL for the membership product.
 *
 * @return string
 */
function snfcc_get_membership_renew_url() {
	$product_id = snfcc_get_membership_product_id();
	if ( ! $product_id || ! function_exists( 'wc_get_checkout_url' ) ) {
		return home_url( '/' );
	}

	$url = add_query_arg( 'add-to-cart', $product_id, wc_get_checkout_url() );
	return esc_url_raw( $url );
}
