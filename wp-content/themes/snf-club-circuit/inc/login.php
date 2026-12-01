<?php
/**
 * Member login handlers (club credentials + returning users).
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Redirect target after a successful login.
 *
 * @return string
 */
function snfcc_get_login_redirect_url() {
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		$url = wc_get_page_permalink( 'myaccount' );
		if ( $url ) {
			return $url;
		}
	}
	return home_url( '/' );
}

/**
 * Redirect back to the member login page with a status flag.
 *
 * @param string $status Status key.
 */
function snfcc_redirect_member_login( $status ) {
	$url = snfcc_get_page_url( 'member-login' );
	wp_safe_redirect( add_query_arg( 'login', sanitize_key( $status ), $url ) );
	exit;
}

/**
 * Client IP for login rate limiting.
 *
 * @return string
 */
function snfcc_login_client_ip() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? (string) wp_unslash( $_SERVER['REMOTE_ADDR'] ) : '';
	$ip = sanitize_text_field( $ip );
	return $ip ? $ip : 'unknown';
}

/**
 * Transient key for login attempt tracking.
 *
 * @param string $bucket Login bucket (member|club).
 * @return string
 */
function snfcc_login_rate_key( $bucket ) {
	return 'snfcc_login_' . sanitize_key( $bucket ) . '_' . md5( snfcc_login_client_ip() );
}

/**
 * Whether login attempts for a bucket are currently locked out.
 *
 * @param string $bucket Login bucket.
 * @return bool
 */
function snfcc_login_is_locked( $bucket ) {
	$data = get_transient( snfcc_login_rate_key( $bucket ) );
	if ( ! is_array( $data ) ) {
		return false;
	}
	return ! empty( $data['locked_until'] ) && (int) $data['locked_until'] > time();
}

/**
 * Record a failed login attempt; lock after threshold.
 *
 * @param string $bucket Login bucket.
 */
function snfcc_login_record_failure( $bucket ) {
	$key   = snfcc_login_rate_key( $bucket );
	$data  = get_transient( $key );
	$count = ( is_array( $data ) && isset( $data['count'] ) ) ? (int) $data['count'] : 0;
	$count++;

	$window = 15 * MINUTE_IN_SECONDS;
	$payload = array(
		'count'        => $count,
		'locked_until' => 0,
	);

	if ( $count >= 5 ) {
		$payload['locked_until'] = time() + $window;
		$payload['count']        = 0;
	}

	set_transient( $key, $payload, $window );
}

/**
 * Clear login attempt tracking after success.
 *
 * @param string $bucket Login bucket.
 */
function snfcc_login_clear_failures( $bucket ) {
	delete_transient( snfcc_login_rate_key( $bucket ) );
}

/**
 * Keep remembered sessions for 30 days.
 *
 * @param int  $length   Expiration length.
 * @param int  $user_id  User ID.
 * @param bool $remember Whether remember-me was checked.
 * @return int
 */
function snfcc_auth_cookie_expiration( $length, $user_id, $remember ) {
	if ( $remember ) {
		return 30 * DAY_IN_SECONDS;
	}
	return $length;
}
add_filter( 'auth_cookie_expiration', 'snfcc_auth_cookie_expiration', 10, 3 );

/**
 * Handle returning-user username/password login.
 */
function snfcc_handle_member_login() {
	if ( empty( $_POST['snfcc_member_login_nonce'] ) ) {
		return;
	}

	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['snfcc_member_login_nonce'] ) ), 'snfcc_member_login' ) ) {
		snfcc_redirect_member_login( 'failed' );
	}

	if ( snfcc_login_is_locked( 'member' ) ) {
		snfcc_redirect_member_login( 'locked' );
	}

	$username = isset( $_POST['username'] ) ? sanitize_text_field( wp_unslash( $_POST['username'] ) ) : '';
	$password = isset( $_POST['password'] ) ? (string) wp_unslash( $_POST['password'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$remember = ! empty( $_POST['rememberme'] );

	if ( '' === $username || '' === $password ) {
		snfcc_redirect_member_login( 'empty' );
	}

	$user = wp_signon(
		array(
			'user_login'    => $username,
			'user_password' => $password,
			'remember'      => $remember,
		),
		is_ssl()
	);

	if ( is_wp_error( $user ) ) {
		snfcc_login_record_failure( 'member' );
		snfcc_redirect_member_login( snfcc_login_is_locked( 'member' ) ? 'locked' : 'failed' );
	}

	if ( function_exists( 'snfcc_user_has_active_membership' ) && ! snfcc_user_has_active_membership( $user->ID ) ) {
		$status_key = defined( 'SNFCC_MEMBERSHIP_STATUS' ) ? SNFCC_MEMBERSHIP_STATUS : '_snfcc_membership_status';
		$status     = (string) get_user_meta( $user->ID, $status_key, true );
		if ( in_array( $status, array( 'expired', 'none', '' ), true ) ) {
			wp_logout();
			snfcc_redirect_member_login( 'inactive' );
		}
	}

	snfcc_login_clear_failures( 'member' );
	wp_safe_redirect( snfcc_get_login_redirect_url() );
	exit;
}
add_action( 'admin_post_nopriv_snfcc_member_login', 'snfcc_handle_member_login' );
add_action( 'admin_post_snfcc_member_login', 'snfcc_handle_member_login' );

/**
 * Handle first-visit club credential login.
 */
function snfcc_handle_club_login() {
	if ( empty( $_POST['snfcc_club_login_nonce'] ) ) {
		return;
	}

	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['snfcc_club_login_nonce'] ) ), 'snfcc_club_login' ) ) {
		snfcc_redirect_member_login( 'invalid' );
	}

	if ( snfcc_login_is_locked( 'club' ) ) {
		snfcc_redirect_member_login( 'locked' );
	}

	$club   = isset( $_POST['snfcc_club'] ) ? sanitize_title( wp_unslash( $_POST['snfcc_club'] ) ) : '';
	$number = isset( $_POST['snfcc_membership_number'] ) ? strtoupper( preg_replace( '/[^A-Za-z0-9]/', '', (string) wp_unslash( $_POST['snfcc_membership_number'] ) ) ) : '';
	$first  = isset( $_POST['snfcc_first_name'] ) ? sanitize_text_field( wp_unslash( $_POST['snfcc_first_name'] ) ) : '';
	$last   = isset( $_POST['snfcc_last_name'] ) ? sanitize_text_field( wp_unslash( $_POST['snfcc_last_name'] ) ) : '';

	if ( ! $club || ! snfcc_get_club( $club ) || 5 !== strlen( $number ) || '' === $first || '' === $last ) {
		snfcc_redirect_member_login( 'missing' );
	}

	$user = snfcc_find_member_by_credentials( $club, $number, $first, $last );
	if ( ! $user instanceof WP_User ) {
		snfcc_login_record_failure( 'club' );
		snfcc_redirect_member_login( snfcc_login_is_locked( 'club' ) ? 'locked' : 'invalid' );
	}

	if ( function_exists( 'snfcc_user_has_active_membership' ) && ! snfcc_user_has_active_membership( $user->ID ) ) {
		$status = (string) get_user_meta( $user->ID, SNFCC_MEMBERSHIP_STATUS, true );
		if ( in_array( $status, array( 'expired', 'none', '' ), true ) ) {
			snfcc_redirect_member_login( 'inactive' );
		}
	}

	snfcc_login_clear_failures( 'club' );
	wp_set_current_user( $user->ID );
	wp_set_auth_cookie( $user->ID, true, is_ssl() );
	do_action( 'wp_login', $user->user_login, $user );

	wp_safe_redirect( snfcc_get_login_redirect_url() );
	exit;
}
add_action( 'admin_post_nopriv_snfcc_club_login', 'snfcc_handle_club_login' );
add_action( 'admin_post_snfcc_club_login', 'snfcc_handle_club_login' );

/**
 * Ensure the member-login page uses the dedicated template.
 */
function snfcc_ensure_member_login_page() {
	if ( get_option( 'snfcc_member_login_templated' ) === SNFCC_VERSION ) {
		return;
	}

	$template = 'page-templates/template-member-login.php';
	$page     = get_page_by_path( 'member-login' );

	if ( ! $page instanceof WP_Post ) {
		$page_id = wp_insert_post(
			array(
				'post_title'   => __( 'Member Login', 'snf-club-circuit' ),
				'post_name'    => 'member-login',
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'post_content' => '',
			),
			true
		);
		if ( ! is_wp_error( $page_id ) ) {
			update_post_meta( $page_id, '_wp_page_template', $template );
		}
	} else {
		update_post_meta( $page->ID, '_wp_page_template', $template );
	}

	update_option( 'snfcc_member_login_templated', SNFCC_VERSION, false );
}
add_action( 'init', 'snfcc_ensure_member_login_page', 30 );
