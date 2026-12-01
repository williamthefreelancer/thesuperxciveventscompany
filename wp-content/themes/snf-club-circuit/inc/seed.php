<?php
/**
 * Seed pages and menus — inquiry home, four clubs, WooCommerce pages only.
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
	snfcc_seed_circuit_pages( true );
}
add_action( 'after_switch_theme', 'snfcc_seed_on_switch' );

/**
 * Re-seed when theme version bumps so live/local stay aligned.
 */
function snfcc_maybe_reseed_pages() {
	$version = defined( 'SNFCC_VERSION' ) ? SNFCC_VERSION : '0';
	$flag    = 'snfcc_pages_seeded_v' . $version;
	if ( get_option( $flag ) === '1' ) {
		return;
	}

	snfcc_seed_circuit_pages( false );
	update_option( $flag, '1', false );
}
add_action( 'admin_init', 'snfcc_maybe_reseed_pages', 20 );
add_action( 'init', 'snfcc_maybe_reseed_pages', 25 );

/**
 * Ensure required pages exist and retire obsolete ones.
 *
 * @param bool $force_menus Rebuild menus even if pages already exist.
 */
function snfcc_seed_circuit_pages( $force_menus = false ) {
	$club_template    = 'page-templates/template-club-inquiry.php';
	$login_template   = 'page-templates/template-member-login.php';
	$qualify_template = 'page-templates/template-qualify.php';

	$pages = array(
		'home' => array(
			'title'    => __( 'Home', 'snf-club-circuit' ),
			'template' => '',
		),
		'member-login' => array(
			'title'    => __( 'Member Login', 'snf-club-circuit' ),
			'template' => $login_template,
		),
		'get-qualified' => array(
			'title'    => __( 'Get Qualified', 'snf-club-circuit' ),
			'template' => $qualify_template,
		),
	);

	foreach ( snfcc_get_clubs() as $slug => $club ) {
		$pages[ $slug ] = array(
			'title'    => (string) $club['title'],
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
			// Keep titles in sync for club pages.
			if ( $slug !== 'home' && $existing->post_title !== $data['title'] ) {
				wp_update_post(
					array(
						'ID'         => $existing->ID,
						'post_title' => $data['title'],
					)
				);
			}
			continue;
		}

		$page_id = wp_insert_post(
			array(
				'post_title'   => $data['title'],
				'post_name'    => $slug,
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'post_content' => '',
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

	snfcc_retire_obsolete_pages();
	snfcc_seed_menus( $ids );
}

/**
 * Trash non-essential pages (keep WooCommerce + home + clubs + member-login + get-qualified).
 */
function snfcc_retire_obsolete_pages() {
	$keep = array(
		'home',
		'member-login',
		'get-qualified',
		'shop',
		'cart',
		'checkout',
		'my-account',
	);

	foreach ( array_keys( snfcc_get_clubs() ) as $slug ) {
		$keep[] = $slug;
	}

	$wc_ids = array();
	foreach ( array( 'shop', 'cart', 'checkout', 'myaccount' ) as $key ) {
		if ( function_exists( 'wc_get_page_id' ) ) {
			$id = (int) wc_get_page_id( $key === 'myaccount' ? 'myaccount' : $key );
			if ( $id > 0 ) {
				$wc_ids[] = $id;
			}
		}
	}

	$front_id = (int) get_option( 'page_on_front' );

	$query = new WP_Query(
		array(
			'post_type'      => 'page',
			'post_status'    => array( 'publish', 'draft', 'private' ),
			'posts_per_page' => -1,
			'fields'         => 'ids',
		)
	);

	foreach ( $query->posts as $page_id ) {
		$page_id = (int) $page_id;
		$slug    = (string) get_post_field( 'post_name', $page_id );

		if ( in_array( $slug, $keep, true ) ) {
			continue;
		}
		if ( in_array( $page_id, $wc_ids, true ) || $page_id === $front_id ) {
			continue;
		}

		// Retire legacy marketing pages that duplicate the inquiry home.
		if ( in_array( $slug, array( 'inquire', 'sample-page' ), true ) ) {
			wp_trash_post( $page_id );
			continue;
		}

		// Trash unknown non-WC pages to prevent duplicates.
		$template = (string) get_post_meta( $page_id, '_wp_page_template', true );
		if ( 'page-templates/template-inquire.php' === $template ) {
			wp_trash_post( $page_id );
		}
	}
}

/**
 * Build primary and footer menus.
 *
 * @param array<string, int> $ids Page IDs by slug.
 */
function snfcc_seed_menus( $ids ) {
	$primary_id = snfcc_ensure_menu( 'SNF Club Primary', 'primary' );
	$footer_id  = snfcc_ensure_menu( 'SNF Club Footer', 'footer' );

	$nav = array(
		'home' => __( 'Inquire', 'snf-club-circuit' ),
	);
	foreach ( snfcc_get_clubs_ordered() as $club ) {
		$nav[ $club['slug'] ] = (string) $club['mark_label'];
	}

	$custom_links = array(
		array(
			'title' => __( 'XCIV Social', 'snf-club-circuit' ),
			'url'   => 'https://xcivsocial.com/',
		),
		array(
			'title' => __( 'Super Ninety Four', 'snf-club-circuit' ),
			'url'   => 'https://superninetyfour.com/',
		),
		array(
			'title' => __( 'Club Circuit', 'snf-club-circuit' ),
			'url'   => home_url( '/' ),
		),
	);

	foreach ( array( $primary_id, $footer_id ) as $menu_id ) {
		if ( ! $menu_id ) {
			continue;
		}
		snfcc_clear_menu_items( $menu_id );
		$order = 1;
		foreach ( $nav as $slug => $title ) {
			if ( empty( $ids[ $slug ] ) ) {
				continue;
			}
			snfcc_add_menu_page_item( $menu_id, $ids[ $slug ], $title, $order );
			++$order;
		}
		foreach ( $custom_links as $link ) {
			snfcc_add_menu_custom_item( $menu_id, $link['title'], $link['url'], $order );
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

/**
 * Add a custom URL menu item.
 *
 * @param int    $menu_id Menu term ID.
 * @param string $title   Label.
 * @param string $url     URL.
 * @param int    $order   Position.
 */
function snfcc_add_menu_custom_item( $menu_id, $title, $url, $order ) {
	wp_update_nav_menu_item(
		$menu_id,
		0,
		array(
			'menu-item-title'    => $title,
			'menu-item-url'      => esc_url_raw( $url ),
			'menu-item-type'     => 'custom',
			'menu-item-status'   => 'publish',
			'menu-item-position' => $order,
		)
	);
}
