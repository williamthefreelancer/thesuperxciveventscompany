<?php
/**
 * Membership product admin fields.
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add membership fields to the product General tab.
 */
function snfcc_membership_product_fields() {
	echo '<div class="options_group">';

	woocommerce_wp_checkbox(
		array(
			'id'          => SNFCC_PRODUCT_IS_MEMBERSHIP,
			'label'       => __( 'Membership product', 'snf-club-circuit' ),
			'description' => __( 'Grant / extend reciprocal membership when this product is purchased.', 'snf-club-circuit' ),
		)
	);

	woocommerce_wp_text_input(
		array(
			'id'                => SNFCC_PRODUCT_DURATION_DAYS,
			'label'             => __( 'Membership duration (days)', 'snf-club-circuit' ),
			'description'       => __( 'Length of access granted per purchase. Default 365.', 'snf-club-circuit' ),
			'desc_tip'          => true,
			'type'              => 'number',
			'custom_attributes' => array(
				'min'  => '1',
				'step' => '1',
			),
		)
	);

	echo '</div>';
}
add_action( 'woocommerce_product_options_general_product_data', 'snfcc_membership_product_fields' );

/**
 * Persist membership product meta.
 *
 * @param int $post_id Product ID.
 */
function snfcc_save_membership_product_fields( $post_id ) {
	$is_membership = isset( $_POST[ SNFCC_PRODUCT_IS_MEMBERSHIP ] ) ? 'yes' : 'no'; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	update_post_meta( $post_id, SNFCC_PRODUCT_IS_MEMBERSHIP, $is_membership );

	$days = isset( $_POST[ SNFCC_PRODUCT_DURATION_DAYS ] ) ? absint( wp_unslash( $_POST[ SNFCC_PRODUCT_DURATION_DAYS ] ) ) : 365; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	if ( $days < 1 ) {
		$days = 365;
	}
	update_post_meta( $post_id, SNFCC_PRODUCT_DURATION_DAYS, $days );

	if ( 'yes' === $is_membership ) {
		update_option( 'snfcc_membership_product_id', $post_id, false );
	}
}
add_action( 'woocommerce_process_product_meta', 'snfcc_save_membership_product_fields' );
