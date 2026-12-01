<?php
/**
 * Seed WooCommerce pages + placeholder membership product.
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Run membership commerce seed once WooCommerce is available.
 */
function snfcc_seed_membership_commerce() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	if ( get_option( 'snfcc_membership_seeded' ) === '1' ) {
		return;
	}

	snfcc_ensure_woocommerce_pages();
	snfcc_seed_membership_product();

	update_option( 'snfcc_membership_seeded', '1', false );
}
add_action( 'init', 'snfcc_seed_membership_commerce', 30 );

/**
 * Ensure core WooCommerce pages exist and options are set.
 */
function snfcc_ensure_woocommerce_pages() {
	if ( ! function_exists( 'wc_create_page' ) ) {
		// Fallback: rely on WooCommerce install pages tool / existing options.
		$needed = array(
			'shop'      => array( 'title' => __( 'Shop', 'snf-club-circuit' ), 'option' => 'woocommerce_shop_page_id' ),
			'cart'      => array( 'title' => __( 'Cart', 'snf-club-circuit' ), 'option' => 'woocommerce_cart_page_id' ),
			'checkout'  => array( 'title' => __( 'Checkout', 'snf-club-circuit' ), 'option' => 'woocommerce_checkout_page_id' ),
			'my-account'=> array( 'title' => __( 'My account', 'snf-club-circuit' ), 'option' => 'woocommerce_myaccount_page_id' ),
		);

		foreach ( $needed as $slug => $data ) {
			$existing_id = absint( get_option( $data['option'] ) );
			if ( $existing_id && get_post( $existing_id ) ) {
				continue;
			}
			$page = get_page_by_path( $slug );
			if ( $page instanceof WP_Post ) {
				update_option( $data['option'], $page->ID );
				continue;
			}
			$page_id = wp_insert_post(
				array(
					'post_title'  => $data['title'],
					'post_name'   => $slug,
					'post_status' => 'publish',
					'post_type'   => 'page',
					'post_content'=> '',
				),
				true
			);
			if ( ! is_wp_error( $page_id ) ) {
				update_option( $data['option'], (int) $page_id );
			}
		}
		return;
	}

	$shop_id = wc_create_page( 'shop', 'woocommerce_shop_page_id', __( 'Shop', 'woocommerce' ), '' );
	$cart_id = wc_create_page( 'cart', 'woocommerce_cart_page_id', __( 'Cart', 'woocommerce' ), '<!-- wp:shortcode -->[woocommerce_cart]<!-- /wp:shortcode -->' );
	$checkout_id = wc_create_page( 'checkout', 'woocommerce_checkout_page_id', __( 'Checkout', 'woocommerce' ), '<!-- wp:shortcode -->[woocommerce_checkout]<!-- /wp:shortcode -->' );
	$account_id = wc_create_page( 'my-account', 'woocommerce_myaccount_page_id', __( 'My account', 'woocommerce' ), '<!-- wp:shortcode -->[woocommerce_my_account]<!-- /wp:shortcode -->' );

	unset( $shop_id, $cart_id, $checkout_id, $account_id );
}

/**
 * Create placeholder Reciprocal Membership product.
 *
 * @return int Product ID.
 */
function snfcc_seed_membership_product() {
	$existing = absint( get_option( 'snfcc_membership_product_id' ) );
	if ( $existing && get_post( $existing ) ) {
		update_post_meta( $existing, SNFCC_PRODUCT_IS_MEMBERSHIP, 'yes' );
		if ( ! get_post_meta( $existing, SNFCC_PRODUCT_DURATION_DAYS, true ) ) {
			update_post_meta( $existing, SNFCC_PRODUCT_DURATION_DAYS, 365 );
		}
		return $existing;
	}

	$found = get_posts(
		array(
			'post_type'      => 'product',
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'name'           => 'reciprocal-membership',
			'fields'         => 'ids',
		)
	);
	if ( ! empty( $found[0] ) ) {
		$product_id = absint( $found[0] );
		update_post_meta( $product_id, SNFCC_PRODUCT_IS_MEMBERSHIP, 'yes' );
		update_post_meta( $product_id, SNFCC_PRODUCT_DURATION_DAYS, 365 );
		update_option( 'snfcc_membership_product_id', $product_id, false );
		return $product_id;
	}

	$product = new WC_Product_Simple();
	$product->set_name( __( 'Reciprocal Membership', 'snf-club-circuit' ) );
	$product->set_slug( 'reciprocal-membership' );
	$product->set_status( 'publish' );
	$product->set_catalog_visibility( 'hidden' );
	$product->set_description( __( 'Annual reciprocal membership for The Super Ninety Four Events Company. Choose Backways or Meet Market ($1,000), Regions ($3,000), or Interstate ($5,000) at checkout. Events $250. Card authorized for desk review (at least two weeks). Charged only if approved.', 'snf-club-circuit' ) );
	$product->set_short_description( __( 'Annual reciprocal membership application — priced by plan.', 'snf-club-circuit' ) );
	$product->set_regular_price( SNFCC_PLAN_ANNUAL_PRICE );
	$product->set_virtual( true );
	$product->set_sold_individually( true );
	$product_id = $product->save();

	if ( $product_id ) {
		update_post_meta( $product_id, SNFCC_PRODUCT_IS_MEMBERSHIP, 'yes' );
		update_post_meta( $product_id, SNFCC_PRODUCT_DURATION_DAYS, 365 );
		update_option( 'snfcc_membership_product_id', $product_id, false );
	}

	return (int) $product_id;
}

/**
 * Publish / refresh membership product for application checkout.
 * Retires older hold-only framing; keeps base product while plan dues price the cart.
 */
function snfcc_publish_membership_product_for_hold() {
	if ( get_option( 'snfcc_membership_plans_product_v192' ) === '1' ) {
		return;
	}

	$product_id = absint( get_option( 'snfcc_membership_product_id' ) );
	if ( ! $product_id ) {
		$product_id = snfcc_seed_membership_product();
	}

	$product = $product_id ? wc_get_product( $product_id ) : false;
	if ( $product ) {
		$product->set_name( __( 'Reciprocal Membership', 'snf-club-circuit' ) );
		$product->set_status( 'publish' );
		$product->set_catalog_visibility( 'hidden' );
		$product->set_virtual( true );
		$product->set_sold_individually( true );
		$product->set_description( __( 'Annual reciprocal membership for The Super Ninety Four Events Company. Choose Backways or Meet Market ($1,000), Regions ($3,000), or Interstate ($5,000) at checkout. Events $250. Card authorized for desk review (at least two weeks). Charged only if approved.', 'snf-club-circuit' ) );
		$product->set_short_description( __( 'Annual reciprocal membership application — priced by plan.', 'snf-club-circuit' ) );
		$product->set_regular_price( SNFCC_PLAN_ANNUAL_PRICE );
		$product->set_price( SNFCC_PLAN_ANNUAL_PRICE );
		$product->save();
		update_post_meta( $product_id, SNFCC_PRODUCT_IS_MEMBERSHIP, 'yes' );
		update_post_meta( $product_id, SNFCC_PRODUCT_DURATION_DAYS, 365 );
	}

	// Soft-delete any leftover draft/old-named membership products that are not the active one.
	$orphans = get_posts(
		array(
			'post_type'      => 'product',
			'post_status'    => array( 'draft', 'private', 'pending' ),
			'posts_per_page' => 20,
			'fields'         => 'ids',
			's'              => 'Reciprocal Membership Hold',
		)
	);
	foreach ( $orphans as $orphan_id ) {
		$orphan_id = absint( $orphan_id );
		if ( $orphan_id && $orphan_id !== $product_id ) {
			wp_trash_post( $orphan_id );
		}
	}

	update_option( 'snfcc_membership_plans_product_v192', '1', false );
}
add_action( 'init', 'snfcc_publish_membership_product_for_hold', 35 );
