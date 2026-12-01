<?php
/**
 * Header template.
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$xciv_home = 'https://xcivsocial.com/';
if ( function_exists( 'snfcc_get_xciv_network_sites' ) ) {
	$sites = snfcc_get_xciv_network_sites();
	if ( ! empty( $sites['xcivsocial']['home_url'] ) ) {
		$xciv_home = (string) $sites['xcivsocial']['home_url'];
	}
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

		<div class="snfcc-header__actions">
			<a class="snfcc-btn" href="<?php echo esc_url( $xciv_home ); ?>" rel="noopener noreferrer">
				<?php esc_html_e( 'Back to xcivsocial.com', 'snf-club-circuit' ); ?>
			</a>
		</div>
	</div>
</header>
