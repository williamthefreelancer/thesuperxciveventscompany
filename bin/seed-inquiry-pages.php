<?php
/**
 * One-off seed for inquiry rebuild.
 *
 * @package SNF_Club_Circuit
 */

define( 'WP_USE_THEMES', false );
require dirname( __DIR__ ) . '/wp-load.php';

if ( function_exists( 'snfcc_seed_circuit_pages' ) ) {
	snfcc_seed_circuit_pages( true );
	echo "seeded pages\n";
}

if ( function_exists( 'snfcc_publish_membership_product_for_hold' ) ) {
	snfcc_publish_membership_product_for_hold();
	echo "membership product ready\n";
}

$query = new WP_Query(
	array(
		'post_type'      => 'page',
		'posts_per_page' => -1,
		'post_status'    => array( 'publish', 'trash', 'draft' ),
		'orderby'        => 'name',
		'order'          => 'ASC',
	)
);

foreach ( $query->posts as $page ) {
	echo $page->post_status . ' | ' . $page->post_name . ' | ' . $page->post_title . "\n";
}
