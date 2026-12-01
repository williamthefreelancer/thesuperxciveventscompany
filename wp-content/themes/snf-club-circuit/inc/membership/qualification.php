<?php
/**
 * XCIV Social qualification gate — attend Township Backways → inquire invite.
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SNFCC_QUAL_STATUS', '_snfcc_qualification_status' );
define( 'SNFCC_QUAL_EMAIL', '_snfcc_qualification_email' );
define( 'SNFCC_QUAL_PHONE', '_snfcc_qualification_phone' );
define( 'SNFCC_QUAL_EVENT', '_snfcc_qualification_event' );
define( 'SNFCC_QUAL_ATTENDED_AT', '_snfcc_qualification_attended_at' );
define( 'SNFCC_QUAL_INVITE_TOKEN', '_snfcc_qualification_invite_token' );
define( 'SNFCC_QUAL_INVITE_SENT_AT', '_snfcc_qualification_invite_sent_at' );
define( 'SNFCC_QUAL_OPTION_PREFIX', 'snfcc_qual_' );

/**
 * Default qualifying event slug.
 *
 * @return string
 */
function snfcc_qualification_event_slug() {
	return (string) apply_filters( 'snfcc_qualification_event_slug', 'township-backways-route' );
}

/**
 * Qualification funnel steps shown publicly.
 *
 * @return array<int, array{key:string,title:string,body:string,cta_label?:string,cta_url?:string}>
 */
function snfcc_qualification_steps() {
	$waitlist = function_exists( 'snfcc_get_xciv_social_waitlist_url' )
		? snfcc_get_xciv_social_waitlist_url( snfcc_qualification_event_slug() )
		: 'https://xcivsocial.com/';

	$steps = array(
		array(
			'key'       => 'social',
			'title'     => __( 'Create your XCIV Social account', 'snf-club-circuit' ),
			'body'      => __( 'If you do not already have one, open XCIV Social and create an account so the desk can recognize you on the circuit.', 'snf-club-circuit' ),
			'cta_label' => __( 'Open XCIV Social', 'snf-club-circuit' ),
			'cta_url'   => 'https://xcivsocial.com/',
		),
		array(
			'key'       => 'event',
			'title'     => __( 'Attend The Township Backways Route', 'snf-club-circuit' ),
			'body'      => __( 'Join the waiting list and attend the event on XCIV Social. Attendance is what unlocks membership inquiry.', 'snf-club-circuit' ),
			'cta_label' => __( 'Join waiting list', 'snf-club-circuit' ),
			'cta_url'   => $waitlist,
		),
		array(
			'key'   => 'invite',
			'title' => __( 'Receive your inquiry link', 'snf-club-circuit' ),
			'body'  => __( 'After you attend, the desk sends a private inquire link by email or SMS. Use that link to submit your membership request.', 'snf-club-circuit' ),
		),
	);

	/**
	 * Filter public qualification steps.
	 *
	 * @param array $steps Steps.
	 */
	return apply_filters( 'snfcc_qualification_steps', $steps );
}

/**
 * Store / load a prospect qualification record keyed by email.
 *
 * @param string $email Email.
 * @return array<string, mixed>
 */
function snfcc_get_qualification_by_email( $email ) {
	$email = sanitize_email( $email );
	if ( ! is_email( $email ) ) {
		return array();
	}
	$key  = SNFCC_QUAL_OPTION_PREFIX . md5( strtolower( $email ) );
	$data = get_option( $key, array() );
	return is_array( $data ) ? $data : array();
}

/**
 * Persist qualification record.
 *
 * @param string               $email Email.
 * @param array<string, mixed> $data  Record.
 */
function snfcc_save_qualification_by_email( $email, array $data ) {
	$email = sanitize_email( $email );
	if ( ! is_email( $email ) ) {
		return;
	}
	$key          = SNFCC_QUAL_OPTION_PREFIX . md5( strtolower( $email ) );
	$data['email'] = $email;
	$data['updated_at'] = time();
	update_option( $key, $data, false );
}

/**
 * Whether a prospect is eligible to inquire (attended + invite issued, or invite still valid).
 *
 * @param string $email Email.
 * @return bool
 */
function snfcc_email_is_eligible_to_inquire( $email ) {
	$record = snfcc_get_qualification_by_email( $email );
	$status = isset( $record['status'] ) ? (string) $record['status'] : '';
	return in_array( $status, array( 'eligible', 'invited', 'inquired' ), true );
}

/**
 * Resolve invite token to a qualification record.
 *
 * @param string $token Invite token.
 * @return array<string, mixed>|null
 */
function snfcc_get_qualification_by_invite_token( $token ) {
	$token = preg_replace( '/[^a-zA-Z0-9]/', '', (string) $token );
	if ( strlen( $token ) < 20 ) {
		return null;
	}

	$map = get_option( 'snfcc_qual_invite_index', array() );
	if ( ! is_array( $map ) || empty( $map[ $token ] ) ) {
		return null;
	}

	$email  = sanitize_email( (string) $map[ $token ] );
	$record = snfcc_get_qualification_by_email( $email );
	if ( empty( $record ) || empty( $record['invite_token'] ) || ! hash_equals( (string) $record['invite_token'], $token ) ) {
		return null;
	}

	$expires = absint( $record['invite_expires_at'] ?? 0 );
	if ( $expires && $expires < time() ) {
		return null;
	}

	return $record;
}

/**
 * Current request invite token (if any).
 *
 * @return string
 */
function snfcc_get_request_invite_token() {
	$token = '';
	if ( isset( $_GET['invite'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$token = sanitize_text_field( wp_unslash( $_GET['invite'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	} elseif ( isset( $_POST['snfcc_invite'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		$token = sanitize_text_field( wp_unslash( $_POST['snfcc_invite'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
	}
	return preg_replace( '/[^a-zA-Z0-9]/', '', $token );
}

/**
 * Whether the current visitor may submit the inquire form.
 *
 * @return bool
 */
function snfcc_can_access_inquire_form() {
	$token  = snfcc_get_request_invite_token();
	$record = $token ? snfcc_get_qualification_by_invite_token( $token ) : null;
	if ( $record ) {
		return true;
	}

	if ( is_user_logged_in() && function_exists( 'snfcc_user_has_active_membership' ) && snfcc_user_has_active_membership( get_current_user_id() ) ) {
		return true;
	}

	/**
	 * Allow desk / filters to open inquire without invite.
	 *
	 * @param bool $allow Allow.
	 */
	return (bool) apply_filters( 'snfcc_can_access_inquire_form', false );
}

/**
 * Absolute inquire URL for an invite token.
 *
 * @param string $token Token.
 * @return string
 */
function snfcc_get_inquire_invite_url( $token ) {
	$token = preg_replace( '/[^a-zA-Z0-9]/', '', (string) $token );
	return add_query_arg( 'invite', $token, snfcc_get_page_url( 'inquire' ) );
}

/**
 * Mark attendance and issue invite (email + SMS).
 *
 * @param array{email:string,phone?:string,name?:string,event?:string,source?:string} $args Args.
 * @return array<string, mixed>|WP_Error
 */
function snfcc_mark_qualification_attended( array $args ) {
	$email = sanitize_email( $args['email'] ?? '' );
	if ( ! is_email( $email ) ) {
		return new WP_Error( 'snfcc_qual_email', __( 'A valid email is required.', 'snf-club-circuit' ) );
	}

	$phone = isset( $args['phone'] ) ? sanitize_text_field( (string) $args['phone'] ) : '';
	$name  = isset( $args['name'] ) ? sanitize_text_field( (string) $args['name'] ) : '';
	$event = sanitize_title( $args['event'] ?? snfcc_qualification_event_slug() );
	if ( ! $event ) {
		$event = snfcc_qualification_event_slug();
	}

	$record = snfcc_get_qualification_by_email( $email );
	$token  = ! empty( $record['invite_token'] ) ? (string) $record['invite_token'] : wp_generate_password( 32, false, false );

	$record = array_merge(
		$record,
		array(
			'email'             => $email,
			'phone'             => $phone,
			'name'              => $name,
			'event'             => $event,
			'status'            => 'eligible',
			'attended_at'       => time(),
			'invite_token'      => $token,
			'invite_expires_at' => time() + 30 * DAY_IN_SECONDS,
			'source'            => sanitize_key( $args['source'] ?? 'xciv-social' ),
		)
	);

	snfcc_save_qualification_by_email( $email, $record );

	$index = get_option( 'snfcc_qual_invite_index', array() );
	if ( ! is_array( $index ) ) {
		$index = array();
	}
	$index[ $token ] = $email;
	update_option( 'snfcc_qual_invite_index', $index, false );

	if ( function_exists( 'snfcc_send_inquiry_invite' ) ) {
		$sent = snfcc_send_inquiry_invite( $record );
		if ( ! is_wp_error( $sent ) ) {
			$record['status']         = 'invited';
			$record['invite_sent_at'] = time();
			snfcc_save_qualification_by_email( $email, $record );
		}
	}

	/**
	 * Fires after a prospect is marked attended / eligible.
	 *
	 * @param array $record Qualification record.
	 */
	do_action( 'snfcc_qualification_attended', $record );

	return $record;
}

/**
 * Register REST route for XCIV Social attendance webhook.
 */
function snfcc_register_qualification_rest_routes() {
	register_rest_route(
		'snfcc/v1',
		'/qualification/attend',
		array(
			'methods'             => 'POST',
			'callback'            => 'snfcc_rest_qualification_attend',
			'permission_callback' => 'snfcc_rest_qualification_permission',
			'args'                => array(
				'email' => array(
					'required' => true,
					'type'     => 'string',
				),
				'phone' => array(
					'required' => false,
					'type'     => 'string',
				),
				'name'  => array(
					'required' => false,
					'type'     => 'string',
				),
				'event' => array(
					'required' => false,
					'type'     => 'string',
				),
			),
		)
	);
}
add_action( 'rest_api_init', 'snfcc_register_qualification_rest_routes' );

/**
 * HMAC permission for qualification webhook.
 *
 * @param WP_REST_Request $request Request.
 * @return bool|WP_Error
 */
function snfcc_rest_qualification_permission( WP_REST_Request $request ) {
	if ( ! function_exists( 'snfcc_xciv_sso_is_configured' ) || ! snfcc_xciv_sso_is_configured() ) {
		return new WP_Error( 'snfcc_sso_unconfigured', __( 'Qualification webhook is not configured.', 'snf-club-circuit' ), array( 'status' => 503 ) );
	}

	$secret = snfcc_xciv_sso_secret();
	$sig    = (string) $request->get_header( 'x-snfcc-signature' );
	if ( '' === $sig ) {
		$sig = (string) $request->get_param( 'signature' );
	}

	$body = $request->get_body();
	if ( '' === $body ) {
		$body = wp_json_encode( $request->get_json_params() );
	}

	$expected = hash_hmac( 'sha256', (string) $body, $secret );
	if ( ! $sig || ! hash_equals( $expected, $sig ) ) {
		return new WP_Error( 'snfcc_forbidden', __( 'Invalid qualification signature.', 'snf-club-circuit' ), array( 'status' => 403 ) );
	}

	return true;
}

/**
 * REST: mark attended + send invite.
 *
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response|WP_Error
 */
function snfcc_rest_qualification_attend( WP_REST_Request $request ) {
	$result = snfcc_mark_qualification_attended(
		array(
			'email'  => (string) $request->get_param( 'email' ),
			'phone'  => (string) $request->get_param( 'phone' ),
			'name'   => (string) $request->get_param( 'name' ),
			'event'  => (string) $request->get_param( 'event' ),
			'source' => 'xciv-social-webhook',
		)
	);

	if ( is_wp_error( $result ) ) {
		return $result;
	}

	return rest_ensure_response(
		array(
			'ok'          => true,
			'status'      => $result['status'],
			'invite_sent' => ! empty( $result['invite_token'] ),
			'email'       => $result['email'],
		)
	);
}

/**
 * Seed / ensure Get Qualified page.
 */
function snfcc_ensure_qualify_page() {
	if ( get_option( 'snfcc_qualify_templated' ) === SNFCC_VERSION ) {
		return;
	}

	$template = 'page-templates/template-qualify.php';
	$page     = get_page_by_path( 'get-qualified' );

	if ( ! $page instanceof WP_Post ) {
		$page_id = wp_insert_post(
			array(
				'post_title'   => __( 'Get Qualified', 'snf-club-circuit' ),
				'post_name'    => 'get-qualified',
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

	update_option( 'snfcc_qualify_templated', SNFCC_VERSION, false );
}
add_action( 'init', 'snfcc_ensure_qualify_page', 31 );
