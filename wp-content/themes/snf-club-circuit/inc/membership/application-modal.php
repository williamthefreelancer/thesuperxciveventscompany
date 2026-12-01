<?php
/**
 * Multi-step application modal — enqueue, render, AJAX start checkout.
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Checkout URL used after the application modal (skips cart).
 *
 * @param string $plan_id Optional plan id.
 * @return string
 */
function snfcc_membership_checkout_url( $plan_id = '' ) {
	$url = function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : home_url( '/checkout/' );
	if ( $plan_id && snfcc_get_membership_plan( $plan_id ) ) {
		$url = add_query_arg( 'plan', sanitize_title( $plan_id ), $url );
	}
	return $url;
}

/**
 * Prefill payload for the modal / checkout.
 *
 * @return array<string, mixed>
 */
function snfcc_get_application_prefill() {
	$prefill = array(
		'plan'      => '',
		'name'      => '',
		'email'     => '',
		'phone'     => '',
		'interests' => array(),
		'first'     => '',
		'last'      => '',
	);

	if ( function_exists( 'WC' ) && WC()->session ) {
		$stored = WC()->session->get( 'snfcc_application_prefill', array() );
		if ( is_array( $stored ) ) {
			$prefill = array_merge( $prefill, $stored );
		}
		$session_plan = sanitize_title( (string) WC()->session->get( 'snfcc_selected_plan', '' ) );
		if ( $session_plan && snfcc_get_membership_plan( $session_plan ) ) {
			$prefill['plan'] = $session_plan;
		}
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( isset( $_GET['plan'] ) ) {
		$from_get = sanitize_title( wp_unslash( (string) $_GET['plan'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( snfcc_get_membership_plan( $from_get ) ) {
			$prefill['plan'] = $from_get;
		}
	}

	$user = wp_get_current_user();
	if ( $user instanceof WP_User && $user->exists() ) {
		if ( '' === $prefill['email'] ) {
			$prefill['email'] = (string) $user->user_email;
		}
		if ( '' === $prefill['name'] ) {
			$name = trim( $user->first_name . ' ' . $user->last_name );
			$prefill['name'] = $name !== '' ? $name : (string) $user->display_name;
		}
		if ( '' === $prefill['first'] ) {
			$prefill['first'] = (string) $user->first_name;
		}
		if ( '' === $prefill['last'] ) {
			$prefill['last'] = (string) $user->last_name;
		}
	}

	return $prefill;
}

/**
 * Split a full name into first / last.
 *
 * @param string $full_name Full name.
 * @return array{0:string,1:string}
 */
function snfcc_split_full_name( $full_name ) {
	$full_name = trim( preg_replace( '/\s+/', ' ', (string) $full_name ) );
	if ( $full_name === '' ) {
		return array( '', '' );
	}
	$parts = explode( ' ', $full_name, 2 );
	$first = $parts[0];
	$last  = isset( $parts[1] ) ? $parts[1] : '';
	return array( $first, $last );
}

/**
 * Persist application prefill into the Woo session.
 *
 * @param array<string, mixed> $data Prefill data.
 */
function snfcc_store_application_prefill( $data ) {
	if ( ! function_exists( 'WC' ) || ! WC()->session ) {
		return;
	}

	$plan = sanitize_title( (string) ( $data['plan'] ?? '' ) );
	$name = sanitize_text_field( (string) ( $data['name'] ?? '' ) );
	list( $first, $last ) = snfcc_split_full_name( $name );

	$interests = isset( $data['interests'] ) && is_array( $data['interests'] )
		? array_values( array_intersect( array_map( 'sanitize_key', $data['interests'] ), array_keys( snfcc_interest_options() ) ) )
		: array();

	$payload = array(
		'plan'      => snfcc_get_membership_plan( $plan ) ? $plan : '',
		'name'      => $name,
		'email'     => sanitize_email( (string) ( $data['email'] ?? '' ) ),
		'phone'     => sanitize_text_field( (string) ( $data['phone'] ?? '' ) ),
		'interests' => $interests,
		'first'     => sanitize_text_field( $first ),
		'last'      => sanitize_text_field( $last ),
	);

	WC()->session->set( 'snfcc_application_prefill', $payload );
	if ( $payload['plan'] ) {
		snfcc_set_selected_plan( $payload['plan'] );
	}
}

/**
 * Enqueue modal assets on public pages (not account portal).
 */
function snfcc_enqueue_application_modal_assets() {
	if ( is_admin() ) {
		return;
	}
	if ( function_exists( 'snfcc_is_account_portal' ) && snfcc_is_account_portal() ) {
		return;
	}
	if ( function_exists( 'is_checkout' ) && is_checkout() && ! is_wc_endpoint_url() ) {
		// Checkout already has its own multi-step form.
		return;
	}

	wp_enqueue_style(
		'snfcc-application-modal',
		SNFCC_URI . '/assets/css/application-modal.css',
		array( 'snfcc-main' ),
		SNFCC_VERSION
	);

	wp_enqueue_script(
		'snfcc-application-modal',
		SNFCC_URI . '/assets/js/application-modal.js',
		array(),
		SNFCC_VERSION,
		true
	);

	wp_localize_script(
		'snfcc-application-modal',
		'snfccApplication',
		array(
			'ajaxUrl'     => admin_url( 'admin-ajax.php' ),
			'nonce'       => wp_create_nonce( 'snfcc_application_start' ),
			'checkoutUrl' => snfcc_membership_checkout_url(),
			'i18n'        => array(
				'submitting' => __( 'Preparing checkout…', 'snf-club-circuit' ),
				'error'      => __( 'Could not start checkout. Please try again.', 'snf-club-circuit' ),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'snfcc_enqueue_application_modal_assets', 25 );

/**
 * Render modal markup in the footer.
 */
function snfcc_render_application_modal() {
	if ( is_admin() ) {
		return;
	}
	if ( function_exists( 'snfcc_is_account_portal' ) && snfcc_is_account_portal() ) {
		return;
	}
	if ( function_exists( 'is_checkout' ) && is_checkout() && ! is_wc_endpoint_url() ) {
		return;
	}
	if ( ! function_exists( 'snfcc_membership_plans_ordered' ) ) {
		return;
	}

	get_template_part( 'template-parts/application', 'modal' );
}
add_action( 'wp_footer', 'snfcc_render_application_modal', 5 );

/**
 * AJAX: store application answers, add membership to cart, return checkout URL.
 */
function snfcc_ajax_application_start() {
	if ( ! check_ajax_referer( 'snfcc_application_start', 'nonce', false ) ) {
		wp_send_json_error(
			array( 'message' => __( 'Session expired. Refresh and try again.', 'snf-club-circuit' ) ),
			403
		);
	}

	if ( ! function_exists( 'WC' ) ) {
		wp_send_json_error(
			array( 'message' => __( 'Checkout is unavailable right now.', 'snf-club-circuit' ) ),
			500
		);
	}

	if ( ! WC()->cart ) {
		wc_load_cart();
	}

	if ( ! WC()->cart ) {
		wp_send_json_error(
			array( 'message' => __( 'Checkout is unavailable right now.', 'snf-club-circuit' ) ),
			500
		);
	}

	$plan = isset( $_POST['plan'] ) ? sanitize_title( wp_unslash( (string) $_POST['plan'] ) ) : '';
	$name = isset( $_POST['full_name'] ) ? sanitize_text_field( wp_unslash( (string) $_POST['full_name'] ) ) : '';
	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( (string) $_POST['email'] ) ) : '';
	$phone = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( (string) $_POST['phone'] ) ) : '';
	$agree = ! empty( $_POST['agreement'] );
	$interests = isset( $_POST['interests'] ) ? (array) wp_unslash( $_POST['interests'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$interests = array_values( array_intersect( array_map( 'sanitize_key', $interests ), array_keys( snfcc_interest_options() ) ) );

	$plan_row = snfcc_get_membership_plan( $plan );
	if ( ! $plan_row ) {
		wp_send_json_error( array( 'message' => __( 'Select a membership plan.', 'snf-club-circuit' ) ) );
	}
	if ( $name === '' || ! is_email( $email ) || $phone === '' ) {
		wp_send_json_error( array( 'message' => __( 'Enter your name, email, and phone.', 'snf-club-circuit' ) ) );
	}
	if ( empty( $interests ) ) {
		wp_send_json_error( array( 'message' => __( 'Select at least one interest.', 'snf-club-circuit' ) ) );
	}
	if ( ! $agree ) {
		wp_send_json_error( array( 'message' => __( 'Confirm the application terms to continue.', 'snf-club-circuit' ) ) );
	}

	snfcc_store_application_prefill(
		array(
			'plan'      => $plan,
			'name'      => $name,
			'email'     => $email,
			'phone'     => $phone,
			'interests' => $interests,
		)
	);

	list( $first_name, $last_name ) = snfcc_split_full_name( $name );
	if ( WC()->customer ) {
		WC()->customer->set_billing_email( $email );
		WC()->customer->set_billing_first_name( $first_name );
		WC()->customer->set_billing_last_name( $last_name );
		WC()->customer->set_billing_phone( $phone );
		WC()->customer->save();
	}

	$product_id = absint( get_option( 'snfcc_membership_product_id' ) );
	if ( ! $product_id ) {
		wp_send_json_error( array( 'message' => __( 'Membership product is not ready yet.', 'snf-club-circuit' ) ) );
	}

	$product = wc_get_product( $product_id );
	if ( ! $product ) {
		wp_send_json_error( array( 'message' => __( 'Membership product is not ready yet.', 'snf-club-circuit' ) ) );
	}
	if ( 'publish' !== $product->get_status() && 'yes' !== get_option( 'snfcc_allow_draft_membership_checkout', 'no' ) ) {
		wp_send_json_error( array( 'message' => __( 'Membership checkout is not open yet.', 'snf-club-circuit' ) ) );
	}

	WC()->cart->empty_cart();
	$added = WC()->cart->add_to_cart( $product_id, 1 );
	if ( ! $added ) {
		wp_send_json_error( array( 'message' => __( 'Could not add membership to checkout.', 'snf-club-circuit' ) ) );
	}

	wp_send_json_success(
		array(
			'checkoutUrl' => snfcc_membership_checkout_url( $plan ),
		)
	);
}
add_action( 'wp_ajax_snfcc_application_start', 'snfcc_ajax_application_start' );
add_action( 'wp_ajax_nopriv_snfcc_application_start', 'snfcc_ajax_application_start' );

/**
 * Prefill WooCommerce checkout fields from the application modal session.
 *
 * @param mixed  $value Field value.
 * @param string $input Field key.
 * @return mixed
 */
function snfcc_checkout_prefill_from_application( $value, $input ) {
	$prefill = snfcc_get_application_prefill();
	$map     = array(
		'billing_first_name' => 'first',
		'billing_last_name'  => 'last',
		'billing_email'      => 'email',
		'billing_phone'      => 'phone',
	);

	if ( ! isset( $map[ $input ] ) ) {
		return $value;
	}

	$candidate = (string) ( $prefill[ $map[ $input ] ] ?? '' );
	if ( $candidate !== '' && ( $value === '' || null === $value ) ) {
		return $candidate;
	}

	return $value;
}
add_filter( 'woocommerce_checkout_get_value', 'snfcc_checkout_prefill_from_application', 20, 2 );

/**
 * Default checked interests on checkout from modal session.
 *
 * @param mixed  $value   Default value.
 * @param string $input   Input name.
 * @return mixed
 */
function snfcc_default_checkout_interests_from_application( $value, $input ) {
	if ( 'snfcc_interests' !== $input ) {
		return $value;
	}
	$prefill = snfcc_get_application_prefill();
	return ! empty( $prefill['interests'] ) ? $prefill['interests'] : $value;
}
add_filter( 'default_checkout_snfcc_interests', 'snfcc_default_checkout_interests_from_application', 10, 2 );
