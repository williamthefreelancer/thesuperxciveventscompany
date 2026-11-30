<?php
/**
 * Reciprocal club registry — all four programs public on this site.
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
 * All reciprocal clubs for the official club circuit site.
 *
 * @return array<string, array<string, mixed>>
 */
function snfcc_get_clubs() {
	$img = snfcc_asset_uri( 'assets/images/reciprocal/' );

	$clubs = array(
		'the-badlands-bra-club'               => array(
			'slug'        => 'the-badlands-bra-club',
			'title'       => __( 'The Badlands Bra Club', 'snf-club-circuit' ),
			'mark'        => 'BB',
			'mark_label'  => __( 'BADLANDS BRA', 'snf-club-circuit' ),
			'scope'       => __( 'Private members circuit', 'snf-club-circuit' ),
			'lede'        => __( 'Private members-only gatherings with road travel and adventurous vibes.', 'snf-club-circuit' ),
			'about_title' => __( 'About The Badlands Bra Club', 'snf-club-circuit' ),
			'about_body'  => __( 'BADLANDS BRA gathers reciprocal members for high-energy private parties, interstate travel, and discreet hospitality across the circuit.', 'snf-club-circuit' ),
			'card_image'  => $img . 'the-badlands-bra-club.webp',
			'hero_image'  => $img . 'badlands-hero.webp',
			'order'       => 1,
		),
		'the-clubs-at-back-creek'             => array(
			'slug'        => 'the-clubs-at-back-creek',
			'title'       => __( 'The Clubs at Back Creek', 'snf-club-circuit' ),
			'mark'        => 'BC',
			'mark_label'  => __( 'BACK CREEK', 'snf-club-circuit' ),
			'scope'       => __( 'North Carolina only', 'snf-club-circuit' ),
			'lede'        => __( 'Charlotte ↔ outside Boston. Credentials that travel the backway.', 'snf-club-circuit' ),
			'about_title' => __( 'About The Clubs at Back Creek', 'snf-club-circuit' ),
			'about_body'  => __( 'North Carolina only. Back Creek is the Harrisburg / Harris Houston / Back Creek desk — road immersions, guest credentials, and a private desk on the Charlotte backway that points toward outside Boston.', 'snf-club-circuit' ),
			'card_image'  => $img . 'the-clubs-at-back-creek.webp',
			'hero_image'  => $img . 'back-creek-hero.webp',
			'order'       => 2,
		),
		'the-clubs-at-wyoma-square'           => array(
			'slug'        => 'the-clubs-at-wyoma-square',
			'title'       => __( 'The Clubs at Wyoma Square', 'snf-club-circuit' ),
			'mark'        => 'WS',
			'mark_label'  => __( 'WYOMA SQUARE', 'snf-club-circuit' ),
			'scope'       => __( 'Massachusetts North Shore & New Hampshire only', 'snf-club-circuit' ),
			'lede'        => __( 'Plaza hospitality without the plaza crowd.', 'snf-club-circuit' ),
			'about_title' => __( 'About The Clubs at Wyoma Square', 'snf-club-circuit' ),
			'about_body'  => __( 'Massachusetts specifically — North Shore area and New Hampshire only. Plaza hospitality without the plaza crowd: member evenings and reciprocal hospitality on the square, linked into the broader circuit with discretion on and off the road.', 'snf-club-circuit' ),
			'card_image'  => $img . 'the-clubs-at-wyoma-square.webp',
			'hero_image'  => $img . 'the-clubs-at-wyoma-square.webp',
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
			'about_body'  => __( 'City to city interstate — coach, not chaos. The corridor starts in the neighborhoods of Harrisburg, NC and Harris Houston / Back Creek and runs to the North Shore. Credentials, discretion, and a desk that follows the route.', 'snf-club-circuit' ),
			'card_image'  => $img . 'the-city-clubs-at-super-ninety-four.webp',
			'hero_image'  => snfcc_asset_uri( 'assets/images/events/home-hero.webp' ),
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
 * Permalink for a club page (by slug).
 *
 * @param string $slug Club slug.
 * @return string
 */
function snfcc_get_club_url( $slug ) {
	$page = get_page_by_path( $slug );
	if ( $page instanceof WP_Post ) {
		return get_permalink( $page );
	}
	return home_url( '/' . trailingslashit( $slug ) );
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
