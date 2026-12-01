<?php
/**
 * Inquiry invite delivery (email + SMS hook).
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Send inquiry invite via email and optional SMS.
 *
 * @param array<string, mixed> $record Qualification record.
 * @return true|WP_Error
 */
function snfcc_send_inquiry_invite( array $record ) {
	$email = sanitize_email( $record['email'] ?? '' );
	$token = preg_replace( '/[^a-zA-Z0-9]/', '', (string) ( $record['invite_token'] ?? '' ) );
	if ( ! is_email( $email ) || '' === $token ) {
		return new WP_Error( 'snfcc_invite_invalid', __( 'Missing invite email or token.', 'snf-club-circuit' ) );
	}

	$url   = snfcc_get_inquire_invite_url( $token );
	$name  = sanitize_text_field( (string) ( $record['name'] ?? '' ) );
	$phone = sanitize_text_field( (string) ( $record['phone'] ?? '' ) );
	$site  = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );

	$greeting = $name
		? sprintf( /* translators: %s: name */ __( 'Hello %s,', 'snf-club-circuit' ), $name )
		: __( 'Hello,', 'snf-club-circuit' );

	$subject = sprintf(
		/* translators: %s: site name */
		__( '[%s] Your membership inquiry link', 'snf-club-circuit' ),
		$site
	);

	$body = $greeting . "\n\n"
		. __( 'Thanks for attending The Township Backways Route on XCIV Social.', 'snf-club-circuit' ) . "\n\n"
		. __( 'You are now eligible to inquire about reciprocal club membership. Use your private link:', 'snf-club-circuit' ) . "\n"
		. $url . "\n\n"
		. __( 'This link expires in 30 days. Questions: 980-461-9980.', 'snf-club-circuit' ) . "\n";

	$headers = array( 'Content-Type: text/plain; charset=UTF-8' );
	$mailed  = wp_mail( $email, $subject, $body, $headers );

	$sms_body = sprintf(
		/* translators: 1: site name, 2: inquire URL */
		__( '%1$s: Your membership inquire link after Township Backways — %2$s', 'snf-club-circuit' ),
		$site,
		$url
	);

	/**
	 * Send SMS for inquiry invite. Return true on success.
	 * Wire Twilio (or similar) with: add_filter( 'snfcc_send_sms', fn( $ok, $phone, $message ) => ..., 10, 3 );
	 *
	 * @param bool|null $sent    Null = no provider configured.
	 * @param string    $phone   E.164 / local phone.
	 * @param string    $message Message body.
	 * @param array     $record  Qualification record.
	 */
	$sms_sent = apply_filters( 'snfcc_send_sms', null, $phone, $sms_body, $record );

	if ( ! $mailed && true !== $sms_sent ) {
		return new WP_Error( 'snfcc_invite_delivery', __( 'Could not deliver inquiry invite by email or SMS.', 'snf-club-circuit' ) );
	}

	/**
	 * Fires after invite delivery attempt.
	 *
	 * @param array     $record   Record.
	 * @param bool      $mailed   Email result.
	 * @param bool|null $sms_sent SMS result.
	 */
	do_action( 'snfcc_inquiry_invite_sent', $record, $mailed, $sms_sent );

	return true;
}

/**
 * Optional Twilio SMS provider when constants are defined.
 *
 * Define in wp-config.php:
 *   SNFCC_TWILIO_ACCOUNT_SID, SNFCC_TWILIO_AUTH_TOKEN, SNFCC_TWILIO_FROM
 *
 * @param bool|null            $sent    Prior result.
 * @param string               $phone   Phone.
 * @param string               $message Message.
 * @param array<string, mixed> $record  Record.
 * @return bool|null
 */
function snfcc_twilio_send_sms( $sent, $phone, $message, $record = array() ) {
	if ( null !== $sent || '' === trim( (string) $phone ) ) {
		return $sent;
	}

	$sid   = defined( 'SNFCC_TWILIO_ACCOUNT_SID' ) ? (string) SNFCC_TWILIO_ACCOUNT_SID : '';
	$token = defined( 'SNFCC_TWILIO_AUTH_TOKEN' ) ? (string) SNFCC_TWILIO_AUTH_TOKEN : '';
	$from  = defined( 'SNFCC_TWILIO_FROM' ) ? (string) SNFCC_TWILIO_FROM : '';

	if ( ! $sid || ! $token || ! $from ) {
		return $sent;
	}

	$to = preg_replace( '/[^\d+]/', '', (string) $phone );
	if ( '' === $to ) {
		return false;
	}

	$response = wp_remote_post(
		'https://api.twilio.com/2010-04-01/Accounts/' . rawurlencode( $sid ) . '/Messages.json',
		array(
			'timeout' => 15,
			'headers' => array(
				'Authorization' => 'Basic ' . base64_encode( $sid . ':' . $token ),
			),
			'body'    => array(
				'From' => $from,
				'To'   => $to,
				'Body' => $message,
			),
		)
	);

	if ( is_wp_error( $response ) ) {
		return false;
	}

	$code = (int) wp_remote_retrieve_response_code( $response );
	return $code >= 200 && $code < 300;
}
add_filter( 'snfcc_send_sms', 'snfcc_twilio_send_sms', 10, 4 );
