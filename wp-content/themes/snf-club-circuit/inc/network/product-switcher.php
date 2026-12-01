<?php
/**
 * Sister-product switcher (Club Circuit / Social / Courier / SN4).
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sister products for the Uber-style product switcher.
 *
 * @return array<int, array{id:string,label:string,short:string,glyph:string,blurb:string,url:string,current:bool,external:bool}>
 */
function snfcc_product_switcher_items() {
	$items = array(
		array(
			'id'       => 'clubcircuit',
			'label'    => __( 'Club Circuit', 'snf-club-circuit' ),
			'short'    => __( 'Clubs', 'snf-club-circuit' ),
			'glyph'    => 'CC',
				'blurb'    => __( 'Private events & reciprocal clubs', 'snf-club-circuit' ),
			'url'      => home_url( '/' ),
			'current'  => true,
			'external' => false,
		),
		array(
			'id'       => 'xcivsocial',
			'label'    => __( 'XCIV Social', 'snf-club-circuit' ),
			'short'    => __( 'Social', 'snf-club-circuit' ),
			'glyph'    => 'S',
			'blurb'    => __( 'Connect with the community', 'snf-club-circuit' ),
			'url'      => 'https://xcivsocial.com/',
			'current'  => false,
			'external' => true,
		),
		array(
			'id'       => 'courier',
			'label'    => __( 'XCIV Courier', 'snf-club-circuit' ),
			'short'    => __( 'Courier', 'snf-club-circuit' ),
			'glyph'    => 'C',
			'blurb'    => __( 'On-demand delivery & pickup', 'snf-club-circuit' ),
			'url'      => 'https://xcivcourier.com/',
			'current'  => false,
			'external' => true,
		),
		array(
			'id'       => 'superninetyfour',
			'label'    => __( 'Super Ninety Four', 'snf-club-circuit' ),
			'short'    => __( 'SN4', 'snf-club-circuit' ),
			'glyph'    => '94',
			'blurb'    => __( 'Culture, drops & merch', 'snf-club-circuit' ),
			'url'      => 'https://www.superninetyfour.com/',
			'current'  => false,
			'external' => true,
		),
		array(
			'id'       => 'litterpickup',
			'label'    => __( 'Litter Pickup Service', 'snf-club-circuit' ),
			'short'    => __( 'Litter', 'snf-club-circuit' ),
			'glyph'    => 'L',
			'blurb'    => __( 'Exterior litter pickup routes', 'snf-club-circuit' ),
			'url'      => 'https://www.litterpickupserviceatsuperninetyfour.com/',
			'current'  => false,
			'external' => true,
		),
		array(
			'id'       => 'holdings',
			'label'    => __( 'SUPR XCIV Holdings', 'snf-club-circuit' ),
			'short'    => __( 'Holdings', 'snf-club-circuit' ),
			'glyph'    => 'H',
			'blurb'    => __( 'Parent company & platforms', 'snf-club-circuit' ),
			'url'      => 'https://www.suprxcivplatformholdings.com/',
			'current'  => false,
			'external' => true,
		),
	);

	/**
	 * Filter product switcher destinations.
	 *
	 * @param array<int, array{id:string,label:string,short:string,glyph:string,blurb:string,url:string,current:bool,external:bool}> $items Products.
	 */
	return apply_filters( 'snfcc_product_switcher_items', $items );
}

/**
 * Render header product switcher markup.
 */
function snfcc_render_product_switcher() {
	$items   = snfcc_product_switcher_items();
	$current = array(
		'id'    => 'clubcircuit',
		'short' => __( 'Clubs', 'snf-club-circuit' ),
		'glyph' => 'CC',
		'label' => __( 'Club Circuit', 'snf-club-circuit' ),
	);

	foreach ( $items as $item ) {
		if ( ! empty( $item['current'] ) ) {
			$current['id']    = (string) $item['id'];
			$current['short'] = (string) ( $item['short'] ?? $item['label'] );
			$current['glyph'] = (string) ( $item['glyph'] ?? ( function_exists( 'mb_substr' ) ? mb_substr( $current['short'], 0, 1 ) : substr( $current['short'], 0, 1 ) ) );
			$current['label'] = (string) $item['label'];
			break;
		}
	}

	$switch_label = sprintf(
		/* translators: %s: current product short name */
		__( 'Switch product, current: %s', 'snf-club-circuit' ),
		$current['short']
	);
	?>
	<div class="snfcc-product-switcher" data-snfcc-product-switcher>
		<button
			type="button"
			class="snfcc-product-switcher__trigger"
			data-snfcc-product-switcher-trigger
			aria-expanded="false"
			aria-haspopup="menu"
			aria-controls="snfcc-product-switcher-menu"
			aria-label="<?php echo esc_attr( $switch_label ); ?>"
		>
			<span class="snfcc-product-switcher__glyph" aria-hidden="true"><?php echo esc_html( $current['glyph'] ); ?></span>
			<span class="snfcc-product-switcher__current"><?php echo esc_html( $current['short'] ); ?></span>
			<svg class="snfcc-product-switcher__chevron" width="12" height="12" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
				<path d="M6 9l6 6 6-6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
			</svg>
		</button>

		<div
			id="snfcc-product-switcher-menu"
			class="snfcc-product-switcher__menu"
			data-snfcc-product-switcher-menu
			role="menu"
			aria-label="<?php esc_attr_e( 'Switch product', 'snf-club-circuit' ); ?>"
			hidden
		>
			<?php foreach ( $items as $item ) : ?>
				<?php
				$is_current = ! empty( $item['current'] );
				$classes    = 'snfcc-product-switcher__item';
				if ( $is_current ) {
					$classes .= ' is-current';
				}
				$glyph = (string) ( $item['glyph'] ?? '' );
				$blurb = (string) ( $item['blurb'] ?? '' );
				?>
				<a
					class="<?php echo esc_attr( $classes ); ?>"
					role="menuitem"
					href="<?php echo esc_url( (string) $item['url'] ); ?>"
					<?php echo $is_current ? 'aria-current="page"' : ''; ?>
					<?php echo ! empty( $item['external'] ) ? 'rel="noopener noreferrer"' : ''; ?>
					data-snfcc-product="<?php echo esc_attr( (string) $item['id'] ); ?>"
				>
					<span class="snfcc-product-switcher__item-glyph" aria-hidden="true"><?php echo esc_html( $glyph ); ?></span>
					<span class="snfcc-product-switcher__item-text">
						<span class="snfcc-product-switcher__item-label"><?php echo esc_html( (string) $item['label'] ); ?></span>
						<?php if ( $blurb !== '' ) : ?>
							<span class="snfcc-product-switcher__item-blurb"><?php echo esc_html( $blurb ); ?></span>
						<?php endif; ?>
					</span>
					<?php if ( $is_current ) : ?>
						<svg class="snfcc-product-switcher__check" width="14" height="14" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
							<path d="M5 12.5l4.5 4.5L19 7.5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
						</svg>
					<?php else : ?>
						<span class="snfcc-product-switcher__check-spacer" aria-hidden="true"></span>
					<?php endif; ?>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
}
