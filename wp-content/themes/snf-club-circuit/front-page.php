<?php
/**
 * Front page — circuit inquiry landing.
 *
 * @package SNF_Club_Circuit
 */

get_header();

get_template_part(
	'template-parts/inquiry-landing',
	null,
	array(
		'club'          => array(
			'slug'        => '',
			'title'       => __( 'The Super Ninety Four Events Company', 'snf-club-circuit' ),
			'mark_label'  => __( 'CLUB CIRCUIT', 'snf-club-circuit' ),
			'scope'       => __( 'Invite only', 'snf-club-circuit' ),
			'lede'        => __( 'Private events for highly probable principals.', 'snf-club-circuit' ),
			'about_title' => __( 'About The Super Ninety Four Events Company', 'snf-club-circuit' ),
			'about_body'  => __( 'The Super Ninety Four Events Company is powered by a closed reciprocal circuit — four clubs, one membership standard for road trips, parties, and hospitality.', 'snf-club-circuit' ),
			'hero_image'  => snfcc_asset_uri( 'assets/images/inquiry/heroes/city-clubs.jpg' ),
		),
		'show_club_nav' => true,
	)
);

get_footer();
