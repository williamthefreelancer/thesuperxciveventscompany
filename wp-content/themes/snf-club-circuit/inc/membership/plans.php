<?php
/**
 * Reciprocal membership plans (replaces older hold-only product framing).
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Base annual membership dues (USD) — Backways & Meet Market.
 */
define( 'SNFCC_PLAN_ANNUAL_PRICE', '1000' );

/**
 * Regions annual dues (USD) — frequent in-region travel.
 */
define( 'SNFCC_PLAN_REGIONS_ANNUAL', '3000' );

/**
 * Interstate annual dues (USD) — constant city-to-city travel.
 */
define( 'SNFCC_PLAN_INTERSTATE_ANNUAL', '5000' );

/**
 * Per-event seat price (USD).
 */
define( 'SNFCC_PLAN_EVENT_PRICE', '250' );

/**
 * Reciprocal membership plans shown on cart / checkout / application CTA.
 *
 * @return array<string, array<string, mixed>>
 */
function snfcc_membership_plans() {
	$plans = array(
		'backways'   => array(
			'id'          => 'backways',
			'label'       => __( 'Backways Plan', 'snf-club-circuit' ),
			'short'       => __( 'Backways', 'snf-club-circuit' ),
			'club_slug'   => 'the-clubs-at-back-creek',
			'scope'       => __( 'North Carolina backway corridor', 'snf-club-circuit' ),
			'blurb'       => __( 'Township route immersion, local tavern/salon nights, and NC reciprocal credentials.', 'snf-club-circuit' ),
			'gets'        => array(
				__( 'Annual reciprocal membership for The Clubs at Back Creek', 'snf-club-circuit' ),
				__( 'Member seat pricing on Backways Route gatherings', 'snf-club-circuit' ),
				__( 'Desk review after inquiry · card held until approval', 'snf-club-circuit' ),
			),
			'annual'      => SNFCC_PLAN_ANNUAL_PRICE,
			'event'       => SNFCC_PLAN_EVENT_PRICE,
			'order'       => 1,
		),
		'regions'    => array(
			'id'          => 'regions',
			'label'       => __( 'Regions Plan', 'snf-club-circuit' ),
			'short'       => __( 'Regions', 'snf-club-circuit' ),
			'club_slug'   => 'the-clubs-at-wyoma-square',
			'scope'       => __( 'Regional town-to-town travel', 'snf-club-circuit' ),
			'blurb'       => __( 'North Shore & New Hampshire regionals — client-owned transport, plaza hospitality, repeat corridor trips.', 'snf-club-circuit' ),
			'gets'        => array(
				__( 'Annual reciprocal membership for The Clubs at Wyoma Square', 'snf-club-circuit' ),
				__( 'Member seat pricing on regional salon / tavern gatherings', 'snf-club-circuit' ),
				__( 'Built for frequent in-region road travel with your own car', 'snf-club-circuit' ),
			),
			'annual'      => SNFCC_PLAN_REGIONS_ANNUAL,
			'event'       => SNFCC_PLAN_EVENT_PRICE,
			'order'       => 2,
		),
		'interstate' => array(
			'id'          => 'interstate',
			'label'       => __( 'Interstate Plan', 'snf-club-circuit' ),
			'short'       => __( 'Interstate', 'snf-club-circuit' ),
			'club_slug'   => 'the-city-clubs-at-super-ninety-four',
			'scope'       => __( 'City-to-city interstate corridor', 'snf-club-circuit' ),
			'blurb'       => __( 'Constant city-to-city road trips, rally nights, and interstate reciprocal desks.', 'snf-club-circuit' ),
			'gets'        => array(
				__( 'Annual reciprocal membership for The City Clubs at SUPER NINETY FOUR', 'snf-club-circuit' ),
				__( 'Member seat pricing on interstate corridor gatherings', 'snf-club-circuit' ),
				__( 'For principals who travel often between cities with their own transport', 'snf-club-circuit' ),
			),
			'annual'      => SNFCC_PLAN_INTERSTATE_ANNUAL,
			'event'       => SNFCC_PLAN_EVENT_PRICE,
			'order'       => 3,
		),
		'meet-market' => array(
			'id'          => 'meet-market',
			'label'       => __( 'Meet Market Plan', 'snf-club-circuit' ),
			'short'       => __( 'Meet Market', 'snf-club-circuit' ),
			'club_slug'   => 'the-badlands-bra-club',
			'scope'       => __( 'Private members circuit', 'snf-club-circuit' ),
			'blurb'       => __( 'High-signal meet market nights — private rooms, road energy, reciprocal credentials.', 'snf-club-circuit' ),
			'gets'        => array(
				__( 'Annual reciprocal membership for The Badlands Bra Club', 'snf-club-circuit' ),
				__( 'Member seat pricing on Meet Market circuit events', 'snf-club-circuit' ),
				__( 'Invite-forward rooms for principals who move for parties and hospitality', 'snf-club-circuit' ),
			),
			'annual'      => SNFCC_PLAN_ANNUAL_PRICE,
			'event'       => SNFCC_PLAN_EVENT_PRICE,
			'order'       => 4,
		),
	);

	/**
	 * Filter membership plans.
	 *
	 * @param array<string, array<string, mixed>> $plans Plans by id.
	 */
	return apply_filters( 'snfcc_membership_plans', $plans );
}

/**
 * Plans sorted for display.
 *
 * @return array<int, array<string, mixed>>
 */
function snfcc_membership_plans_ordered() {
	$plans = array_values( snfcc_membership_plans() );
	usort(
		$plans,
		static function ( $a, $b ) {
			return (int) ( $a['order'] ?? 0 ) <=> (int) ( $b['order'] ?? 0 );
		}
	);
	return $plans;
}

/**
 * Resolve a plan by id.
 *
 * @param string $plan_id Plan id.
 * @return array<string, mixed>|null
 */
function snfcc_get_membership_plan( $plan_id = '' ) {
	$plan_id = $plan_id ? sanitize_title( $plan_id ) : '';
	$plans   = snfcc_membership_plans();
	return isset( $plans[ $plan_id ] ) ? $plans[ $plan_id ] : null;
}

/**
 * Annual price for a plan id (falls back to base annual).
 *
 * @param string $plan_id Plan id.
 * @return string
 */
function snfcc_plan_annual_amount( $plan_id = '' ) {
	$plan = snfcc_get_membership_plan( $plan_id );
	if ( $plan && isset( $plan['annual'] ) ) {
		return (string) $plan['annual'];
	}
	return SNFCC_PLAN_ANNUAL_PRICE;
}

/**
 * Legacy cart URL helper — application CTAs now open the modal (#apply).
 * Kept for deep-links / fallbacks; prefers checkout when WooCommerce is ready.
 *
 * @param string $plan_id Optional plan id.
 * @return string
 */
function snfcc_membership_cart_url( $plan_id = '' ) {
	if ( function_exists( 'snfcc_membership_checkout_url' ) ) {
		return snfcc_membership_checkout_url( $plan_id );
	}

	if ( ! function_exists( 'wc_get_cart_url' ) ) {
		$url = home_url( '/cart/' );
	} else {
		$url = wc_get_cart_url();
	}

	if ( $plan_id && snfcc_get_membership_plan( $plan_id ) ) {
		$url = add_query_arg( 'plan', sanitize_title( $plan_id ), $url );
	}

	return $url;
}

/**
 * Format plan money for display.
 *
 * @param string|float $amount Amount.
 * @return string
 */
function snfcc_format_plan_money( $amount ) {
	if ( function_exists( 'wc_price' ) ) {
		return wp_strip_all_tags( wc_price( (float) $amount ) );
	}
	return '$' . number_format( (float) $amount, 2 );
}

/**
 * Render the membership plans panel (cart / checkout).
 *
 * @param array<string, mixed> $args {
 *   @type string $selected Selected plan id.
 *   @type string $context  cart|checkout|landing.
 * }
 */
function snfcc_render_membership_plans_panel( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'selected' => '',
			'context'  => 'cart',
		)
	);

	get_template_part(
		'template-parts/membership',
		'plans',
		array(
			'selected' => (string) $args['selected'],
			'context'  => (string) $args['context'],
		)
	);
}
