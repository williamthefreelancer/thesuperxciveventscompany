<?php
/**
 * Seed pages and menus on theme activation.
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Create circuit pages, assign templates, set front page, build menus.
 */
function snfcc_seed_on_switch() {
	$club_template        = 'page-templates/template-club.php';
	$reciprocity_template = 'page-templates/template-reciprocity.php';
	$inquire_template     = 'page-templates/template-inquire.php';

	$pages = array(
		'home' => array(
			'title'    => __( 'Home', 'snf-club-circuit' ),
			'content'  => '',
			'template' => '',
		),
		'reciprocity' => array(
			'title'    => __( 'Reciprocity', 'snf-club-circuit' ),
			'content'  => '',
			'template' => $reciprocity_template,
		),
		'inquire' => array(
			'title'    => __( 'Inquire', 'snf-club-circuit' ),
			'content'  => '',
			'template' => $inquire_template,
		),
	);

	foreach ( snfcc_get_clubs() as $slug => $club ) {
		$pages[ $slug ] = array(
			'title'    => $club['title'],
			'content'  => '',
			'template' => $club_template,
		);
	}

	$ids = array();
	foreach ( $pages as $slug => $data ) {
		$existing = get_page_by_path( $slug );
		if ( $existing instanceof WP_Post ) {
			$ids[ $slug ] = (int) $existing->ID;
			if ( ! empty( $data['template'] ) ) {
				update_post_meta( $existing->ID, '_wp_page_template', $data['template'] );
			}
			continue;
		}

		$page_id = wp_insert_post(
			array(
				'post_title'   => $data['title'],
				'post_name'    => $slug,
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'post_content' => $data['content'],
			),
			true
		);

		if ( is_wp_error( $page_id ) ) {
			continue;
		}

		$ids[ $slug ] = (int) $page_id;
		if ( ! empty( $data['template'] ) ) {
			update_post_meta( $page_id, '_wp_page_template', $data['template'] );
		}
	}

	if ( ! empty( $ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['home'] );
	}

	snfcc_seed_menus( $ids );
}
add_action( 'after_switch_theme', 'snfcc_seed_on_switch' );

/**
 * Build primary and footer menus.
 *
 * @param array<string, int> $ids Page IDs by slug.
 */
function snfcc_seed_menus( $ids ) {
	$primary_id = snfcc_ensure_menu( 'SNF Club Primary', 'primary' );
	$footer_id  = snfcc_ensure_menu( 'SNF Club Footer', 'footer' );

	if ( $primary_id ) {
		snfcc_clear_menu_items( $primary_id );

		if ( ! empty( $ids['home'] ) ) {
			snfcc_add_menu_page_item( $primary_id, $ids['home'], __( 'Home', 'snf-club-circuit' ), 1 );
		}

		$order = 2;
		foreach ( snfcc_get_clubs_ordered() as $club ) {
			$slug = $club['slug'];
			if ( empty( $ids[ $slug ] ) ) {
				continue;
			}
			snfcc_add_menu_page_item( $primary_id, $ids[ $slug ], $club['title'], $order );
			++$order;
		}

		if ( ! empty( $ids['reciprocity'] ) ) {
			snfcc_add_menu_page_item( $primary_id, $ids['reciprocity'], __( 'Reciprocity', 'snf-club-circuit' ), $order );
			++$order;
		}
		if ( ! empty( $ids['inquire'] ) ) {
			snfcc_add_menu_page_item( $primary_id, $ids['inquire'], __( 'Inquire', 'snf-club-circuit' ), $order );
		}
	}

	if ( $footer_id ) {
		snfcc_clear_menu_items( $footer_id );
		$order = 1;
		foreach ( array( 'reciprocity', 'inquire' ) as $slug ) {
			if ( empty( $ids[ $slug ] ) ) {
				continue;
			}
			$title = 'reciprocity' === $slug ? __( 'Reciprocity', 'snf-club-circuit' ) : __( 'Inquire', 'snf-club-circuit' );
			snfcc_add_menu_page_item( $footer_id, $ids[ $slug ], $title, $order );
			++$order;
		}
		foreach ( snfcc_get_clubs_ordered() as $club ) {
			$slug = $club['slug'];
			if ( empty( $ids[ $slug ] ) ) {
				continue;
			}
			snfcc_add_menu_page_item( $footer_id, $ids[ $slug ], $club['title'], $order );
			++$order;
		}
	}
}

/**
 * Ensure a nav menu exists and is assigned to a location.
 *
 * @param string $name     Menu name.
 * @param string $location Theme location.
 * @return int Menu term ID or 0.
 */
function snfcc_ensure_menu( $name, $location ) {
	$menu = wp_get_nav_menu_object( $name );
	if ( ! $menu ) {
		$menu_id = wp_create_nav_menu( $name );
		if ( is_wp_error( $menu_id ) ) {
			return 0;
		}
	} else {
		$menu_id = (int) $menu->term_id;
	}

	$locations              = get_theme_mod( 'nav_menu_locations', array() );
	$locations[ $location ] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );

	return $menu_id;
}

/**
 * Remove all items from a menu.
 *
 * @param int $menu_id Menu term ID.
 */
function snfcc_clear_menu_items( $menu_id ) {
	$items = wp_get_nav_menu_items( $menu_id );
	if ( ! $items ) {
		return;
	}
	foreach ( $items as $item ) {
		wp_delete_post( $item->ID, true );
	}
}

/**
 * Add a page to a nav menu.
 *
 * @param int    $menu_id Menu term ID.
 * @param int    $page_id Page ID.
 * @param string $title   Menu label.
 * @param int    $order   Menu order.
 */
function snfcc_add_menu_page_item( $menu_id, $page_id, $title, $order ) {
	wp_update_nav_menu_item(
		$menu_id,
		0,
		array(
			'menu-item-title'     => $title,
			'menu-item-object'    => 'page',
			'menu-item-object-id' => $page_id,
			'menu-item-type'      => 'post_type',
			'menu-item-status'    => 'publish',
			'menu-item-position'  => $order,
		)
	);
}
