<?php
/**
 * My Account membership endpoint.
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register rewrite endpoint.
 */
function snfcc_register_membership_endpoint() {
	add_rewrite_endpoint( 'membership', EP_ROOT | EP_PAGES );
}
add_action( 'init', 'snfcc_register_membership_endpoint' );

/**
 * Flush rewrites once after endpoint registration.
 */
function snfcc_maybe_flush_membership_rewrites() {
	if ( get_option( 'snfcc_membership_endpoint_flushed' ) === SNFCC_VERSION ) {
		return;
	}
	flush_rewrite_rules( false );
	update_option( 'snfcc_membership_endpoint_flushed', SNFCC_VERSION, false );
}
add_action( 'init', 'snfcc_maybe_flush_membership_rewrites', 99 );

/**
 * Add Membership to My Account menu.
 *
 * @param array $items Menu items.
 * @return array
 */
function snfcc_account_menu_items( $items ) {
	$new = array();
	foreach ( $items as $key => $label ) {
		$new[ $key ] = $label;
		if ( 'dashboard' === $key ) {
			$new['membership'] = __( 'Membership', 'snf-club-circuit' );
		}
	}
	if ( ! isset( $new['membership'] ) ) {
		$new['membership'] = __( 'Membership', 'snf-club-circuit' );
	}
	return $new;
}
add_filter( 'woocommerce_account_menu_items', 'snfcc_account_menu_items' );

/**
 * Query var for membership endpoint.
 *
 * @param array $vars Query vars.
 * @return array
 */
function snfcc_membership_query_vars( $vars ) {
	$vars[] = 'membership';
	return $vars;
}
add_filter( 'woocommerce_get_query_vars', 'snfcc_membership_query_vars' );

/**
 * Render membership endpoint content.
 */
function snfcc_account_membership_content() {
	$template = SNFCC_DIR . '/woocommerce/myaccount/membership.php';
	if ( file_exists( $template ) ) {
		include $template;
		return;
	}

	$user_id    = get_current_user_id();
	$membership = snfcc_get_membership( $user_id );
	echo '<p>' . esc_html__( 'Membership details are unavailable.', 'snf-club-circuit' ) . '</p>';
	unset( $membership );
}
add_action( 'woocommerce_account_membership_endpoint', 'snfcc_account_membership_content' );

/**
 * Highlight membership menu item classes.
 *
 * @param array  $classes Classes.
 * @param string $endpoint Endpoint.
 * @return array
 */
function snfcc_membership_menu_item_classes( $classes, $endpoint ) {
	if ( 'membership' === $endpoint && is_wc_endpoint_url( 'membership' ) ) {
		$classes[] = 'is-active';
	}
	return $classes;
}
add_filter( 'woocommerce_account_menu_item_classes', 'snfcc_membership_menu_item_classes', 10, 2 );
