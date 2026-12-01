<?php
/**
 * Theme supports and menus.
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme supports and menus.
 */
function snfcc_setup() {
	load_theme_textdomain( 'snf-club-circuit', SNFCC_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 320,
		'flex-height' => true,
		'flex-width'  => true,
	) );

	register_nav_menus(
		array(
			'primary' => __( 'Primary', 'snf-club-circuit' ),
			'footer'  => __( 'Footer', 'snf-club-circuit' ),
		)
	);
}
add_action( 'after_setup_theme', 'snfcc_setup' );

/**
 * Fallback primary menu when none is assigned.
 */
function snfcc_fallback_primary_menu() {
	echo '<ul>';
	snfcc_fallback_primary_menu_items();
	echo '</ul>';
}

/**
 * Fallback primary menu as a list (mobile).
 */
function snfcc_fallback_primary_menu_list() {
	echo '<ul>';
	snfcc_fallback_primary_menu_items();
	echo '</ul>';
}

/**
 * Shared fallback menu items — one-pager anchors on home, desks elsewhere.
 */
function snfcc_fallback_primary_menu_items() {
	if ( is_front_page() ) {
		$items = array(
			array( 'url' => home_url( '/#invitation' ), 'label' => __( 'Invitation', 'snf-club-circuit' ) ),
			array( 'url' => home_url( '/#circuit' ), 'label' => __( 'Circuit', 'snf-club-circuit' ) ),
			array( 'url' => home_url( '/#hold' ), 'label' => __( 'Apply', 'snf-club-circuit' ) ),
		);
	} else {
		$items = array(
			array( 'url' => home_url( '/' ), 'label' => __( 'Home', 'snf-club-circuit' ) ),
		);

		foreach ( snfcc_get_clubs_ordered() as $club ) {
			$items[] = array(
				'url'   => snfcc_get_page_url( $club['slug'] ),
				'label' => (string) $club['mark_label'],
			);
		}
	}

	foreach ( $items as $item ) {
		printf(
			'<li><a href="%s">%s</a></li>',
			esc_url( $item['url'] ),
			esc_html( $item['label'] )
		);
	}
}

/**
 * Handle inquire form POST.
 */
function snfcc_handle_inquire() {
	if ( empty( $_POST['snfcc_inquire_nonce'] ) ) {
		return;
	}

	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['snfcc_inquire_nonce'] ) ), 'snfcc_inquire' ) ) {
		wp_safe_redirect( add_query_arg( 'inquire', 'invalid', snfcc_get_page_url( 'inquire' ) ) );
		exit;
	}

	if ( function_exists( 'snfcc_can_access_inquire_form' ) && ! snfcc_can_access_inquire_form() ) {
		wp_safe_redirect( add_query_arg( 'inquire', 'unauthorized', snfcc_get_page_url( 'inquire' ) ) );
		exit;
	}

	$name    = isset( $_POST['snfcc_name'] ) ? sanitize_text_field( wp_unslash( $_POST['snfcc_name'] ) ) : '';
	$email   = isset( $_POST['snfcc_email'] ) ? sanitize_email( wp_unslash( $_POST['snfcc_email'] ) ) : '';
	$phone   = isset( $_POST['snfcc_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['snfcc_phone'] ) ) : '';
	$club    = isset( $_POST['snfcc_club'] ) ? sanitize_text_field( wp_unslash( $_POST['snfcc_club'] ) ) : '';
	$message = isset( $_POST['snfcc_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['snfcc_message'] ) ) : '';
	$invite  = isset( $_POST['snfcc_invite'] ) ? sanitize_text_field( wp_unslash( $_POST['snfcc_invite'] ) ) : '';

	if ( ! $name || ! is_email( $email ) ) {
		wp_safe_redirect( add_query_arg( 'inquire', 'missing', snfcc_get_page_url( 'inquire' ) ) );
		exit;
	}

	$to      = get_option( 'admin_email' );
	$subject = sprintf(
		/* translators: %s: site name */
		__( '[%s] Reciprocal membership inquiry', 'snf-club-circuit' ),
		wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES )
	);
	$body = sprintf(
		"Name: %s\nEmail: %s\nPhone: %s\nClub interest: %s\nInvite: %s\n\n%s\n",
		$name,
		$email,
		$phone,
		$club,
		$invite ? 'yes' : 'member/override',
		$message
	);
	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: ' . $name . ' <' . $email . '>',
	);

	wp_mail( $to, $subject, $body, $headers );

	if ( function_exists( 'snfcc_get_qualification_by_email' ) && function_exists( 'snfcc_save_qualification_by_email' ) ) {
		$record           = snfcc_get_qualification_by_email( $email );
		$record['status'] = 'inquired';
		$record['inquired_at'] = time();
		$record['name']   = $name;
		$record['phone']  = $phone;
		snfcc_save_qualification_by_email( $email, $record );
	}

	$redirect = add_query_arg( 'inquire', 'sent', snfcc_get_page_url( 'inquire' ) );
	if ( $invite ) {
		$redirect = add_query_arg( 'invite', $invite, $redirect );
	}
	wp_safe_redirect( $redirect );
	exit;
}
add_action( 'admin_post_nopriv_snfcc_inquire', 'snfcc_handle_inquire' );
add_action( 'admin_post_snfcc_inquire', 'snfcc_handle_inquire' );

/**
 * Legacy /inquire/ and /get-qualified/ URLs redirect to the inquiry home.
 */
function snfcc_redirect_retired_inquiry_pages() {
	if ( is_admin() || wp_doing_ajax() ) {
		return;
	}

	if ( is_page( array( 'inquire', 'get-qualified' ) ) ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'snfcc_redirect_retired_inquiry_pages', 5 );
