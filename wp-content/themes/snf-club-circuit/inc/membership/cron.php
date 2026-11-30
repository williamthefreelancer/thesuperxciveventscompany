<?php
/**
 * Membership daily cron: expire + reminder emails.
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Reminder offsets in days before expiry.
 *
 * @return int[]
 */
function snfcc_membership_reminder_offsets() {
	/**
	 * Filter reminder day offsets before expiry.
	 *
	 * @param int[] $offsets Day offsets.
	 */
	return array_map( 'absint', (array) apply_filters( 'snfcc_membership_reminder_offsets', array( 14, 7, 1 ) ) );
}

/**
 * Schedule daily membership job.
 */
function snfcc_schedule_membership_cron() {
	$hook = 'snfcc_membership_daily';

	if ( function_exists( 'as_has_scheduled_action' ) && function_exists( 'as_schedule_recurring_action' ) ) {
		if ( ! as_has_scheduled_action( $hook ) ) {
			as_schedule_recurring_action( time() + HOUR_IN_SECONDS, DAY_IN_SECONDS, $hook, array(), 'snfcc-membership' );
		}
		return;
	}

	if ( ! wp_next_scheduled( $hook ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', $hook );
	}
}
add_action( 'init', 'snfcc_schedule_membership_cron' );

/**
 * Clear schedule on theme switch away (best-effort).
 */
function snfcc_clear_membership_cron() {
	$hook = 'snfcc_membership_daily';
	wp_clear_scheduled_hook( $hook );
	if ( function_exists( 'as_unschedule_all_actions' ) ) {
		as_unschedule_all_actions( $hook, array(), 'snfcc-membership' );
	}
}
add_action( 'switch_theme', 'snfcc_clear_membership_cron' );

/**
 * Daily membership maintenance.
 */
function snfcc_run_membership_daily() {
	$users = get_users(
		array(
			'fields'     => array( 'ID', 'user_email', 'display_name' ),
			'number'     => 500,
			'meta_query' => array(
				array(
					'key'     => SNFCC_MEMBERSHIP_STATUS,
					'value'   => array( 'active', 'expired' ),
					'compare' => 'IN',
				),
			),
		)
	);

	$now      = time();
	$offsets  = snfcc_membership_reminder_offsets();

	foreach ( $users as $user ) {
		$user_id    = (int) $user->ID;
		$membership = snfcc_get_membership( $user_id );
		$expires_at = (int) $membership['expires_at'];

		if ( ! $expires_at ) {
			continue;
		}

		if ( $expires_at < $now && 'expired' !== $membership['status'] ) {
			update_user_meta( $user_id, SNFCC_MEMBERSHIP_STATUS, 'expired' );
			/**
			 * Fires when a membership is marked expired.
			 *
			 * @param int $user_id User ID.
			 */
			do_action( 'snfcc_membership_expired', $user_id );
			$membership['status'] = 'expired';
		}

		if ( 'active' !== $membership['status'] ) {
			continue;
		}

		$days_left = (int) floor( ( $expires_at - $now ) / DAY_IN_SECONDS );
		$sent      = get_user_meta( $user_id, SNFCC_MEMBERSHIP_REMINDERS, true );
		if ( ! is_array( $sent ) ) {
			$sent = array();
		}

		foreach ( $offsets as $offset ) {
			$key = 'd' . $offset;
			if ( isset( $sent[ $key ] ) ) {
				continue;
			}
			if ( $days_left > $offset ) {
				continue;
			}
			// Only send when we have entered this window (days_left <= offset and not past expiry).
			if ( $days_left < 0 ) {
				continue;
			}

			$mailed = snfcc_send_membership_reminder( $user, $membership, $offset );
			if ( $mailed ) {
				$sent[ $key ] = $now;
				update_user_meta( $user_id, SNFCC_MEMBERSHIP_REMINDERS, $sent );
			}
		}
	}
}
add_action( 'snfcc_membership_daily', 'snfcc_run_membership_daily' );

/**
 * Send a renewal reminder email.
 *
 * @param WP_User|object $user User object with ID/email/display_name.
 * @param array          $membership Membership data.
 * @param int            $offset Days-before offset that triggered this mail.
 * @return bool
 */
function snfcc_send_membership_reminder( $user, $membership, $offset ) {
	$email = isset( $user->user_email ) ? $user->user_email : '';
	if ( ! is_email( $email ) ) {
		return false;
	}

	$name = isset( $user->display_name ) ? $user->display_name : '';
	$site = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	$exp  = snfcc_format_membership_date( (int) $membership['expires_at'] );
	$url  = snfcc_get_membership_renew_url();

	$subject = sprintf(
		/* translators: 1: site name, 2: days remaining */
		__( '[%1$s] Membership renews in %2$d days', 'snf-club-circuit' ),
		$site,
		(int) $offset
	);

	$body = sprintf(
		"%s\n\n%s\n\n%s\n%s\n",
		sprintf(
			/* translators: %s: member name */
			__( 'Hello %s,', 'snf-club-circuit' ),
			$name ? $name : __( 'Member', 'snf-club-circuit' )
		),
		sprintf(
			/* translators: 1: expiry date, 2: days */
			__( 'Your reciprocal membership expires on %1$s (%2$d day(s) remaining). Renew manually to keep access.', 'snf-club-circuit' ),
			$exp,
			(int) $offset
		),
		__( 'Renew here:', 'snf-club-circuit' ),
		$url
	);

	$headers = array( 'Content-Type: text/plain; charset=UTF-8' );

	/**
	 * Filter whether to send the reminder.
	 *
	 * @param bool   $send Send mail.
	 * @param object $user User.
	 * @param int    $offset Offset.
	 */
	if ( ! apply_filters( 'snfcc_send_membership_reminder', true, $user, $offset ) ) {
		return false;
	}

	return (bool) wp_mail( $email, $subject, $body, $headers );
}
