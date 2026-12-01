<?php
/**
 * WooCommerce theme integration.
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Declare WooCommerce support.
 */
function snfcc_woocommerce_setup() {
	add_theme_support( 'woocommerce', array(
		'thumbnail_image_width' => 480,
		'single_image_width'    => 720,
	) );
	// Product gallery zoom/lightbox/slider intentionally omitted for membership storefront.
}
add_action( 'after_setup_theme', 'snfcc_woocommerce_setup' );

/**
 * Enqueue WooCommerce-specific styles on relevant pages.
 */
function snfcc_enqueue_woocommerce_assets() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	$is_wc = is_woocommerce() || is_cart() || is_checkout() || is_account_page();
	if ( ! $is_wc ) {
		return;
	}

	wp_enqueue_style(
		'snfcc-woocommerce',
		SNFCC_URI . '/assets/css/woocommerce.css',
		array( 'snfcc-main' ),
		SNFCC_VERSION
	);

	if ( function_exists( 'snfcc_is_account_portal' ) && snfcc_is_account_portal() ) {
		wp_enqueue_script(
			'snfcc-portal',
			SNFCC_URI . '/assets/js/portal.js',
			array(),
			SNFCC_VERSION,
			true
		);
	}

	if ( is_checkout() && ! is_wc_endpoint_url() ) {
		wp_enqueue_script(
			'snfcc-checkout',
			SNFCC_URI . '/assets/js/checkout.js',
			array(),
			SNFCC_VERSION,
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'snfcc_enqueue_woocommerce_assets', 20 );

/**
 * Keep classic shortcode checkout so the multi-step theme template is used.
 *
 * WooCommerce Blocks checkout bypasses form-checkout.php.
 */
function snfcc_ensure_classic_checkout_page() {
	if ( ! function_exists( 'wc_get_page_id' ) ) {
		return;
	}

	$page_id = wc_get_page_id( 'checkout' );
	if ( $page_id <= 0 ) {
		return;
	}

	$flag = 'snfcc_classic_checkout_v1';
	if ( get_option( $flag ) === (string) $page_id ) {
		$content = (string) get_post_field( 'post_content', $page_id );
		if ( $content && false !== strpos( $content, '[woocommerce_checkout]' ) && ! has_block( 'woocommerce/checkout', $page_id ) ) {
			return;
		}
	}

	$post = get_post( $page_id );
	if ( ! $post instanceof WP_Post ) {
		return;
	}

	$needs_shortcode = has_block( 'woocommerce/checkout', $post ) || false === strpos( (string) $post->post_content, '[woocommerce_checkout]' );
	if ( $needs_shortcode ) {
		wp_update_post(
			array(
				'ID'           => $page_id,
				'post_content' => '<!-- wp:shortcode -->[woocommerce_checkout]<!-- /wp:shortcode -->',
			)
		);
	}

	update_option( $flag, (string) $page_id, false );
}
add_action( 'init', 'snfcc_ensure_classic_checkout_page', 40 );

/**
 * Wrap WooCommerce content in theme frame.
 */
function snfcc_woocommerce_wrapper_start() {
	$frame_class = 'snfcc-frame';
	if ( function_exists( 'snfcc_is_account_portal' ) && snfcc_is_account_portal() ) {
		$frame_class .= ' snfcc-frame--portal';
	}
	echo '<main id="main" class="snfcc-content snfcc-woocommerce"><div class="' . esc_attr( $frame_class ) . '">';
}
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
add_action( 'woocommerce_before_main_content', 'snfcc_woocommerce_wrapper_start', 10 );

/**
 * Close WooCommerce content wrapper.
 */
function snfcc_woocommerce_wrapper_end() {
	echo '</div></main>';
}
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
add_action( 'woocommerce_after_main_content', 'snfcc_woocommerce_wrapper_end', 10 );

/**
 * Remove default WooCommerce sidebar for this membership-focused theme.
 */
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

/**
 * Drop storefront breadcrumbs — theme pages use their own titles.
 */
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );

/**
 * Prefer virtual products at checkout: disable shipping by default for membership storefront.
 *
 * @param bool $enabled Whether shipping is enabled.
 * @return bool
 */
function snfcc_disable_shipping_for_membership_store( $enabled ) {
	return false;
}
add_filter( 'wc_shipping_enabled', 'snfcc_disable_shipping_for_membership_store' );
