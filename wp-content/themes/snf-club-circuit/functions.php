<?php
/**
 * The Super Ninety Four Events Company Theme functions.
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SNFCC_VERSION', '1.10.0' );
define( 'SNFCC_DIR', get_template_directory() );
define( 'SNFCC_URI', get_template_directory_uri() );

require_once SNFCC_DIR . '/inc/clubs.php';
require_once SNFCC_DIR . '/inc/membership/plans.php';
require_once SNFCC_DIR . '/inc/setup.php';
require_once SNFCC_DIR . '/inc/seed.php';
require_once SNFCC_DIR . '/inc/login.php';
require_once SNFCC_DIR . '/inc/network/product-switcher.php';
require_once SNFCC_DIR . '/inc/membership/qualification.php';
require_once SNFCC_DIR . '/inc/membership/invites.php';

/**
 * Load WooCommerce + membership foundation when WooCommerce is active.
 * Called directly: theme functions.php loads after plugins_loaded.
 */
function snfcc_load_woocommerce_stack() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	require_once SNFCC_DIR . '/inc/woocommerce.php';
	require_once SNFCC_DIR . '/inc/membership/helpers.php';
	require_once SNFCC_DIR . '/inc/membership/product.php';
	require_once SNFCC_DIR . '/inc/membership/lifecycle.php';
	require_once SNFCC_DIR . '/inc/membership/account.php';
	require_once SNFCC_DIR . '/inc/membership/cron.php';
	require_once SNFCC_DIR . '/inc/membership/seed.php';
	require_once SNFCC_DIR . '/inc/membership/application-modal.php';
	require_once SNFCC_DIR . '/inc/portal/data.php';
	require_once SNFCC_DIR . '/inc/network/sso.php';
}
snfcc_load_woocommerce_stack();

/**
 * Enqueue front-end assets.
 */
function snfcc_enqueue_assets() {
	wp_enqueue_style(
		'snfcc-fonts',
		SNFCC_URI . '/assets/fonts/snf-fonts.css',
		array(),
		SNFCC_VERSION
	);

	wp_enqueue_style(
		'snfcc-main',
		SNFCC_URI . '/assets/css/main.css',
		array( 'snfcc-fonts' ),
		SNFCC_VERSION
	);

	wp_enqueue_script(
		'snfcc-main',
		SNFCC_URI . '/assets/js/main.js',
		array(),
		SNFCC_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'snfcc_enqueue_assets' );

/**
 * Body classes for circuit pages.
 *
 * @param array $classes Existing classes.
 * @return array
 */
function snfcc_body_classes( $classes ) {
	$classes[] = 'snfcc';
	if ( is_front_page() ) {
		$classes[] = 'snfcc-home';
	}
	if ( function_exists( 'is_checkout' ) && ( is_checkout() || is_cart() || is_account_page() || is_woocommerce() ) ) {
		$classes[] = 'snfcc-wc';
	}
	if ( function_exists( 'snfcc_is_account_portal' ) && snfcc_is_account_portal() ) {
		// Distinct from .snfcc-portal layout shell — body must not share that class.
		$classes[] = 'snfcc-is-portal';
	}
	if ( is_page_template( 'page-templates/template-member-login.php' ) || is_page( 'member-login' ) ) {
		$classes[] = 'snfcc-login';
	}
	return $classes;
}
add_filter( 'body_class', 'snfcc_body_classes' );
