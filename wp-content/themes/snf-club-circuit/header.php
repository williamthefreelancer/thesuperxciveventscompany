<?php
/**
 * Header template.
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'snf-club-circuit' ); ?></a>

<header class="snfcc-header" data-snfcc-header>
	<div class="snfcc-header__inner">
		<div class="snfcc-header__brand-row">
			<?php if ( function_exists( 'snfcc_render_product_switcher' ) ) : ?>
				<?php snfcc_render_product_switcher(); ?>
			<?php endif; ?>
			<a class="snfcc-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<img
					class="snfcc-brand__logo"
					src="<?php echo esc_url( snfcc_asset_uri( 'assets/icons/logo-white.svg' ) ); ?>"
					alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
					width="209"
					height="20"
					decoding="async"
				>
			</a>
		</div>

		<nav class="snfcc-nav" aria-label="<?php esc_attr_e( 'Primary', 'snf-club-circuit' ); ?>">
			<?php
			// Front page always uses the one-pager anchors; assigned menus stay for interior pages.
			if ( is_front_page() ) {
				snfcc_fallback_primary_menu();
			} else {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'fallback_cb'    => 'snfcc_fallback_primary_menu',
						'depth'          => 1,
					)
				);
			}
			?>
		</nav>

		<div class="snfcc-header__actions">
			<a class="snfcc-phone" href="tel:9804619980">980-461-9980</a>
			<?php if ( is_user_logged_in() ) : ?>
				<a class="snfcc-btn" href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/my-account/' ) ); ?>">
					<?php esc_html_e( 'Portal', 'snf-club-circuit' ); ?>
				</a>
			<?php else : ?>
				<a class="snfcc-header__link" href="<?php echo esc_url( snfcc_get_page_url( 'member-login' ) ); ?>">
					<?php esc_html_e( 'Member Login', 'snf-club-circuit' ); ?>
				</a>
				<a class="snfcc-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php esc_html_e( 'Inquire', 'snf-club-circuit' ); ?>
				</a>
			<?php endif; ?>
			<button
				class="snfcc-nav-toggle"
				type="button"
				aria-expanded="false"
				aria-controls="snfcc-mobile-nav"
				aria-label="<?php esc_attr_e( 'Open menu', 'snf-club-circuit' ); ?>"
			>
				<span></span>
				<span></span>
				<span></span>
			</button>
		</div>
	</div>
</header>

<nav id="snfcc-mobile-nav" class="snfcc-mobile-nav" aria-label="<?php esc_attr_e( 'Mobile', 'snf-club-circuit' ); ?>">
	<?php
	if ( is_front_page() ) {
		snfcc_fallback_primary_menu_list();
	} else {
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'fallback_cb'    => 'snfcc_fallback_primary_menu_list',
				'depth'          => 1,
			)
		);
	}
	?>
</nav>
