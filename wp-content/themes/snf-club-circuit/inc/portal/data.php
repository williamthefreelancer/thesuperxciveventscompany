<?php
/**
 * Portal showcase data — events, directory, and messages.
 *
 * These rows are curated previews for the Club Circuit portal.
 * Live RSVPs, DMs, and calendars run on XCIV Social — UI copy must not imply
 * local send/persist until those APIs exist here.
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Demo club events for the Events endpoint.
 *
 * @param int $user_id User ID.
 * @return array<int, array<string, mixed>>
 */
function snfcc_get_portal_events( $user_id = 0 ) {
	$club  = snfcc_get_user_home_club( $user_id );
	$title = $club ? $club['title'] : __( 'Circuit', 'snf-club-circuit' );

	$events = array(
		array(
			'id'       => 'township-backways-route',
			'title'    => __( 'The Township Backways Route', 'snf-club-circuit' ),
			'when'     => __( 'Next departure window · invite only', 'snf-club-circuit' ),
			'where'    => __( 'Back Creek corridor → North Shore', 'snf-club-circuit' ),
			'status'   => 'waitlist',
			'status_label' => __( 'Waiting list', 'snf-club-circuit' ),
			'lede'     => __( 'Road immersion for reciprocal members. After you attend, open an XCIV Social account to stay on the circuit desk.', 'snf-club-circuit' ),
			'cta'      => array(
				'label' => __( 'Join waiting list on XCIV Social', 'snf-club-circuit' ),
				'url'   => snfcc_get_xciv_social_waitlist_url( 'township-backways-route' ),
			),
		),
		array(
			'id'       => 'home-club-evening',
			'title'    => sprintf(
				/* translators: %s: club title */
				__( '%s member evening', 'snf-club-circuit' ),
				$title
			),
			'when'     => __( 'Calendar listing coming soon', 'snf-club-circuit' ),
			'where'    => $title,
			'status'   => 'upcoming',
			'status_label' => __( 'Upcoming', 'snf-club-circuit' ),
			'lede'     => __( 'Private gathering for your home club. Exact date posts once the desk confirms the room.', 'snf-club-circuit' ),
			'cta'      => null,
		),
		array(
			'id'       => 'reciprocal-desk-hours',
			'title'    => __( 'Reciprocal desk hours', 'snf-club-circuit' ),
			'when'     => __( 'Standing · by appointment', 'snf-club-circuit' ),
			'where'    => __( 'Circuit-wide', 'snf-club-circuit' ),
			'status'   => 'standing',
			'status_label' => __( 'Standing', 'snf-club-circuit' ),
			'lede'     => __( 'Credentials checks and guest introductions across the four clubs.', 'snf-club-circuit' ),
			'cta'      => array(
				'label' => __( 'Message the desk', 'snf-club-circuit' ),
				'url'   => wc_get_account_endpoint_url( 'messages' ),
			),
		),
	);

	/**
	 * Filter portal event listings.
	 *
	 * @param array<int, array<string, mixed>> $events Events.
	 * @param int                              $user_id User ID.
	 */
	return apply_filters( 'snfcc_portal_events', $events, absint( $user_id ) );
}

/**
 * Demo member directory rows.
 *
 * @param int $user_id Viewer user ID.
 * @return array<int, array<string, mixed>>
 */
function snfcc_get_portal_directory( $user_id = 0 ) {
	$user_id = absint( $user_id ? $user_id : get_current_user_id() );
	$user    = get_userdata( $user_id );
	$club    = snfcc_get_user_home_club( $user_id );
	$club_title = $club ? $club['title'] : __( 'Circuit', 'snf-club-circuit' );

	$self = array(
		'id'       => $user_id,
		'name'     => $user ? $user->display_name : __( 'You', 'snf-club-circuit' ),
		'initials' => snfcc_portal_initials( $user ? $user->display_name : 'Y' ),
		'role'     => __( 'You · reciprocal member', 'snf-club-circuit' ),
		'club'     => $club_title,
		'city'     => __( 'Home club', 'snf-club-circuit' ),
		'is_self'  => true,
		'avatar'   => $user_id ? get_avatar_url( $user_id, array( 'size' => 96 ) ) : '',
	);

	$peers = array(
		array(
			'id'       => 'desk-back-creek',
			'name'     => __( 'Back Creek Desk', 'snf-club-circuit' ),
			'initials' => 'BC',
			'role'     => __( 'Club desk', 'snf-club-circuit' ),
			'club'     => __( 'The Clubs at Back Creek', 'snf-club-circuit' ),
			'city'     => __( 'Harrisburg corridor', 'snf-club-circuit' ),
			'is_self'  => false,
			'avatar'   => '',
		),
		array(
			'id'       => 'desk-wyoma',
			'name'     => __( 'Wyoma Square Desk', 'snf-club-circuit' ),
			'initials' => 'WS',
			'role'     => __( 'Club desk', 'snf-club-circuit' ),
			'club'     => __( 'The Clubs at Wyoma Square', 'snf-club-circuit' ),
			'city'     => __( 'North Shore', 'snf-club-circuit' ),
			'is_self'  => false,
			'avatar'   => '',
		),
		array(
			'id'       => 'member-circuit',
			'name'     => __( 'Circuit Concierge', 'snf-club-circuit' ),
			'initials' => 'XC',
			'role'     => __( 'XCIV network', 'snf-club-circuit' ),
			'club'     => __( 'SUPER NINETY FOUR', 'snf-club-circuit' ),
			'city'     => __( 'Interstate', 'snf-club-circuit' ),
			'is_self'  => false,
			'avatar'   => '',
		),
		array(
			'id'       => 'member-ada-reed',
			'name'     => __( 'Ada Reed', 'snf-club-circuit' ),
			'initials' => 'AR',
			'role'     => __( 'Reciprocal member', 'snf-club-circuit' ),
			'club'     => __( 'The Clubs at Back Creek', 'snf-club-circuit' ),
			'city'     => __( 'Harrisburg', 'snf-club-circuit' ),
			'is_self'  => false,
			'avatar'   => '',
		),
		array(
			'id'       => 'member-julian-voss',
			'name'     => __( 'Julian Voss', 'snf-club-circuit' ),
			'initials' => 'JV',
			'role'     => __( 'Reciprocal member', 'snf-club-circuit' ),
			'club'     => __( 'The Clubs at Wyoma Square', 'snf-club-circuit' ),
			'city'     => __( 'Lynn', 'snf-club-circuit' ),
			'is_self'  => false,
			'avatar'   => '',
		),
		array(
			'id'       => 'member-nora-pike',
			'name'     => __( 'Nora Pike', 'snf-club-circuit' ),
			'initials' => 'NP',
			'role'     => __( 'Reciprocal member', 'snf-club-circuit' ),
			'club'     => __( 'The Badlands Bra Club', 'snf-club-circuit' ),
			'city'     => __( 'Circuit guest', 'snf-club-circuit' ),
			'is_self'  => false,
			'avatar'   => '',
		),
		array(
			'id'       => 'desk-badlands',
			'name'     => __( 'Badlands Desk', 'snf-club-circuit' ),
			'initials' => 'BD',
			'role'     => __( 'Club desk', 'snf-club-circuit' ),
			'club'     => __( 'The Badlands Bra Club', 'snf-club-circuit' ),
			'city'     => __( 'Reciprocal', 'snf-club-circuit' ),
			'is_self'  => false,
			'avatar'   => '',
		),
	);

	$members = array_merge( array( $self ), $peers );

	/**
	 * Filter portal directory listings.
	 *
	 * @param array<int, array<string, mixed>> $members Members.
	 * @param int                              $user_id User ID.
	 */
	return apply_filters( 'snfcc_portal_directory', $members, $user_id );
}

/**
 * Demo Instagram-style message threads.
 *
 * @param int $user_id User ID.
 * @return array<int, array<string, mixed>>
 */
function snfcc_get_portal_threads( $user_id = 0 ) {
	$user_id = absint( $user_id ? $user_id : get_current_user_id() );
	$user    = get_userdata( $user_id );
	$you     = $user ? $user->display_name : __( 'You', 'snf-club-circuit' );

	$threads = array(
		array(
			'id'        => 'desk-back-creek',
			'name'      => __( 'Back Creek Desk', 'snf-club-circuit' ),
			'initials'  => 'BC',
			'preview'   => __( 'Confirm your seat on The Township Backways Route…', 'snf-club-circuit' ),
			'time'      => __( '2h', 'snf-club-circuit' ),
			'unread'    => true,
			'messages'  => array(
				array(
					'from' => 'them',
					'text' => __( 'Welcome to the reciprocal desk. The Township Backways Route waiting list is open on XCIV Social after you create your account.', 'snf-club-circuit' ),
					'time' => __( 'Yesterday', 'snf-club-circuit' ),
				),
				array(
					'from' => 'me',
					'text' => __( 'Understood — I will open XCIV Social once I am ready.', 'snf-club-circuit' ),
					'time' => __( 'Yesterday', 'snf-club-circuit' ),
				),
				array(
					'from' => 'them',
					'text' => __( 'Confirm your seat on The Township Backways Route when the desk posts the next window.', 'snf-club-circuit' ),
					'time' => __( '2h', 'snf-club-circuit' ),
				),
			),
		),
		array(
			'id'        => 'wyoma-desk',
			'name'      => __( 'Wyoma Square Desk', 'snf-club-circuit' ),
			'initials'  => 'WS',
			'preview'   => __( 'Plaza hospitality this month is by appointment.', 'snf-club-circuit' ),
			'time'      => __( '1d', 'snf-club-circuit' ),
			'unread'    => false,
			'messages'  => array(
				array(
					'from' => 'them',
					'text' => __( 'Plaza hospitality this month is by appointment. Message us with your preferred evening.', 'snf-club-circuit' ),
					'time' => __( '1d', 'snf-club-circuit' ),
				),
			),
		),
		array(
			'id'        => 'xciv-concierge',
			'name'      => __( 'XCIV Concierge', 'snf-club-circuit' ),
			'initials'  => 'XC',
			'preview'   => __( 'Your club portal and XCIV Social share one network identity.', 'snf-club-circuit' ),
			'time'      => __( '3d', 'snf-club-circuit' ),
			'unread'    => false,
			'messages'  => array(
				array(
					'from' => 'them',
					'text' => sprintf(
						/* translators: %s: member display name */
						__( 'Hello %s — your club portal and XCIV Social share one network identity. Connect SSO from Profile when you are ready.', 'snf-club-circuit' ),
						$you
					),
					'time' => __( '3d', 'snf-club-circuit' ),
				),
			),
		),
	);

	/**
	 * Filter portal message threads.
	 *
	 * @param array<int, array<string, mixed>> $threads Threads.
	 * @param int                              $user_id User ID.
	 */
	return apply_filters( 'snfcc_portal_threads', $threads, $user_id );
}

/**
 * Initials from a display name.
 *
 * @param string $name Name.
 * @return string
 */
function snfcc_portal_initials( $name ) {
	$name  = trim( (string) $name );
	$parts = preg_split( '/\s+/', $name );
	if ( ! $parts ) {
		return '·';
	}
	$first = mb_substr( $parts[0], 0, 1 );
	$last  = count( $parts ) > 1 ? mb_substr( $parts[ count( $parts ) - 1 ], 0, 1 ) : '';
	return strtoupper( $first . $last );
}
