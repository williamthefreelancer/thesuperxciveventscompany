<?php
/**
 * The Super Ninety Four Events Company Theme functions.
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SNFCC_VERSION', '1.0.0' );
define( 'SNFCC_DIR', get_template_directory() );
define( 'SNFCC_URI', get_template_directory_uri() );

require_once SNFCC_DIR . '/inc/clubs.php';
require_once SNFCC_DIR . '/inc/setup.php';
require_once SNFCC_DIR . '/inc/seed.php';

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
	if ( is_page_template( 'page-templates/template-club.php' ) ) {
		$classes[] = 'snfcc-club';
	}
	return $classes;
}
add_filter( 'body_class', 'snfcc_body_classes' );
