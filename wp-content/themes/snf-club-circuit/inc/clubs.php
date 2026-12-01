<?php
/**
 * Reciprocal club registry — inquiry pages for the Club Circuit.
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme asset URI helper.
 *
 * @param string $path Relative path under the theme.
 * @return string
 */
function snfcc_asset_uri( $path = '' ) {
	return trailingslashit( get_template_directory_uri() ) . ltrim( $path, '/' );
}

/**
 * Shared inquiry imagery.
 *
 * @return array{feature:string,grid:array<int,string>}
 */
function snfcc_inquiry_media() {
	$base = snfcc_asset_uri( 'assets/images/inquiry/' );

	return array(
		'feature' => $base . 'feature-immersive.jpg',
		'grid'    => array(
			$base . 'grid/grid-01.jpg',
			$base . 'grid/grid-02.jpg',
			$base . 'grid/grid-03.jpg',
		),
	);
}

/**
 * Interest options for the membership hold form.
 *
 * @return array<string, string>
 */
function snfcc_interest_options() {
	return array(
		'interstate-travel'     => __( 'Interstate travel', 'snf-club-circuit' ),
		'theme-parties'         => __( 'Theme parties', 'snf-club-circuit' ),
		'tribe-contribution'    => __( 'Tribe contribution', 'snf-club-circuit' ),
		'reciprocal-affinity'   => __( 'Reciprocal affinity', 'snf-club-circuit' ),
	);
}

/**
 * All reciprocal clubs for the official club circuit site.
 *
 * @return array<string, array<string, mixed>>
 */
function snfcc_get_clubs() {
	$heroes = snfcc_asset_uri( 'assets/images/inquiry/heroes/' );

	$clubs = array(
		'the-badlands-bra-club'               => array(
			'slug'        => 'the-badlands-bra-club',
			'title'       => __( 'The Badlands Bra Club', 'snf-club-circuit' ),
			'mark'        => 'BB',
			'mark_label'  => __( 'BADLANDS BRA', 'snf-club-circuit' ),
			'scope'       => __( 'Private members circuit', 'snf-club-circuit' ),
			'lede'        => __( 'Road energy. Private rooms. Reciprocal credentials.', 'snf-club-circuit' ),
			'about_title' => __( 'About The Badlands Bra Club', 'snf-club-circuit' ),
			'about_body'  => __( 'The Badlands Bra Club is powered by The Super Ninety Four Events Company — invite-only nights for principals who move for parties, hospitality, and the road.', 'snf-club-circuit' ),
			'hero_image'  => $heroes . 'badlands-bra.jpg',
			'card_image'  => $heroes . 'badlands-bra.jpg',
			'order'       => 1,
		),
		'the-clubs-at-back-creek'             => array(
			'slug'        => 'the-clubs-at-back-creek',
			'title'       => __( 'The Clubs at Back Creek', 'snf-club-circuit' ),
			'mark'        => 'BC',
			'mark_label'  => __( 'BACK CREEK', 'snf-club-circuit' ),
			'scope'       => __( 'North Carolina only', 'snf-club-circuit' ),
			'lede'        => __( 'Harris–Houston–Harrisburg. The backway desk.', 'snf-club-circuit' ),
			'about_title' => __( 'About The Clubs at Back Creek', 'snf-club-circuit' ),
			'about_body'  => __( 'The Clubs at Back Creek is powered by The Super Ninety Four Events Company — North Carolina immersion for affluent travelers who want private parties with credentials that clear the desk.', 'snf-club-circuit' ),
			'hero_image'  => $heroes . 'back-creek.jpg',
			'card_image'  => $heroes . 'back-creek.jpg',
			'order'       => 2,
		),
		'the-clubs-at-wyoma-square'           => array(
			'slug'        => 'the-clubs-at-wyoma-square',
			'title'       => __( 'The Clubs at Wyoma Square', 'snf-club-circuit' ),
			'mark'        => 'WS',
			'mark_label'  => __( 'WYOMA SQUARE', 'snf-club-circuit' ),
			'scope'       => __( 'Massachusetts North Shore & New Hampshire only', 'snf-club-circuit' ),
			'lede'        => __( 'Plaza hospitality. No plaza crowd.', 'snf-club-circuit' ),
			'about_title' => __( 'About The Clubs at Wyoma Square', 'snf-club-circuit' ),
			'about_body'  => __( 'The Clubs at Wyoma Square is powered by The Super Ninety Four Events Company — North Shore and New Hampshire hospitality for members who expect discretion on and off the road.', 'snf-club-circuit' ),
			'hero_image'  => $heroes . 'wyoma-square.png',
			'card_image'  => $heroes . 'wyoma-square.png',
			'order'       => 3,
		),
		'the-city-clubs-at-super-ninety-four' => array(
			'slug'        => 'the-city-clubs-at-super-ninety-four',
			'title'       => __( 'The City Clubs at SUPER NINETY FOUR', 'snf-club-circuit' ),
			'mark'        => 'CC',
			'mark_label'  => __( 'THE CITY CLUBS', 'snf-club-circuit' ),
			'scope'       => __( 'City-to-city interstate corridor', 'snf-club-circuit' ),
			'lede'        => __( 'City to city. Coach, not chaos.', 'snf-club-circuit' ),
			'about_title' => __( 'About The City Clubs at SUPER NINETY FOUR', 'snf-club-circuit' ),
			'about_body'  => __( 'The City Clubs at SUPER NINETY FOUR is powered by The Super Ninety Four Events Company — interstate corridor membership for principals who travel city to city with intention.', 'snf-club-circuit' ),
			'hero_image'  => $heroes . 'city-clubs.jpg',
			'card_image'  => $heroes . 'city-clubs.jpg',
			'order'       => 4,
		),
	);

	/**
	 * Filter club registry.
	 *
	 * @param array<string, array<string, mixed>> $clubs Clubs by slug.
	 */
	return apply_filters( 'snfcc_clubs', $clubs );
}

/**
 * Clubs sorted for display.
 *
 * @return array<int, array<string, mixed>>
 */
function snfcc_get_clubs_ordered() {
	$clubs = array_values( snfcc_get_clubs() );
	usort(
		$clubs,
		static function ( $a, $b ) {
			return (int) ( $a['order'] ?? 0 ) <=> (int) ( $b['order'] ?? 0 );
		}
	);
	return $clubs;
}

/**
 * Resolve a club by slug.
 *
 * @param string $slug Club slug.
 * @return array<string, mixed>|null
 */
function snfcc_get_club( $slug = '' ) {
	$slug  = $slug ? sanitize_title( $slug ) : '';
	$clubs = snfcc_get_clubs();
	return isset( $clubs[ $slug ] ) ? $clubs[ $slug ] : null;
}

/**
 * Permalink helper for named circuit pages.
 *
 * @param string $slug Page slug.
 * @return string
 */
function snfcc_get_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	if ( $page instanceof WP_Post ) {
		return get_permalink( $page );
	}
	return home_url( '/' . trailingslashit( $slug ) );
}

/**
 * Checkout URL for a selected plan and/or club membership hold.
 *
 * @param string $plan_or_club Plan id or club slug.
 * @return string
 */
function snfcc_membership_checkout_url( $plan_or_club = '' ) {
	$url = function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : home_url( '/checkout/' );
	$key = sanitize_title( (string) $plan_or_club );
	if ( '' === $key ) {
		return $url;
	}

	if ( function_exists( 'snfcc_get_membership_plan' ) ) {
		$plan = snfcc_get_membership_plan( $key );
		if ( $plan ) {
			$url = add_query_arg( 'plan', $key, $url );
			$club = sanitize_title( (string) ( $plan['club_slug'] ?? '' ) );
			if ( $club && snfcc_get_club( $club ) ) {
				$url = add_query_arg( 'club', $club, $url );
			}
			return $url;
		}
	}

	if ( snfcc_get_club( $key ) ) {
		$url = add_query_arg( 'club', $key, $url );
	}

	return $url;
}
