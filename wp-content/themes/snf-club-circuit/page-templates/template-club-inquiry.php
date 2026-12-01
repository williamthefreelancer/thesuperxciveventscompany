<?php
/**
 * Template Name: Club Inquiry
 * Template Post Type: page
 *
 * @package SNF_Club_Circuit
 */

get_header();

$slug = get_post_field( 'post_name', get_queried_object_id() );
$club = snfcc_get_club( (string) $slug );

if ( ! $club ) {
	$club = array(
		'slug'        => (string) $slug,
		'title'       => get_the_title(),
		'mark_label'  => __( 'CLUB CIRCUIT', 'snf-club-circuit' ),
		'scope'       => __( 'Invite only', 'snf-club-circuit' ),
		'lede'        => __( 'Private events for highly probable principals.', 'snf-club-circuit' ),
		'about_title' => sprintf(
			/* translators: %s: club title */
			__( 'About %s', 'snf-club-circuit' ),
			get_the_title()
		),
		'about_body'  => __( 'Powered by The Super Ninety Four Events Company — reciprocal membership for road trips, parties, and hospitality.', 'snf-club-circuit' ),
		'hero_image'  => snfcc_asset_uri( 'assets/images/inquiry/heroes/city-clubs.jpg' ),
	);
}

get_template_part(
	'template-parts/inquiry-landing',
	null,
	array(
		'club'          => $club,
		'show_club_nav' => true,
	)
);

get_footer();
