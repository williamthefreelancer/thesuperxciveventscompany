<?php
/**
 * Product card in shop loops — Meetup-style discovery card.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package SNF_Club_Circuit
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) {
	return;
}

$permalink = get_permalink( $product->get_id() );
?>
<li <?php wc_product_class( 'snfcc-product-card', $product ); ?>>
	<a class="snfcc-product-card__media" href="<?php echo esc_url( $permalink ); ?>">
		<?php echo $product->get_image( 'woocommerce_thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WC product image HTML. ?>
	</a>
	<div class="snfcc-product-card__body">
		<p class="snfcc-product-card__eyebrow"><?php esc_html_e( 'Membership', 'snf-club-circuit' ); ?></p>
		<h2 class="snfcc-product-card__title">
			<a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $product->get_name() ); ?></a>
		</h2>
		<?php if ( $product->get_short_description() ) : ?>
			<p class="snfcc-product-card__desc">
				<?php echo esc_html( wp_strip_all_tags( $product->get_short_description() ) ); ?>
			</p>
		<?php endif; ?>
		<div class="snfcc-product-card__footer">
			<span class="snfcc-product-card__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
			<?php
			woocommerce_template_loop_add_to_cart(
				array(
					'class' => 'button snfcc-btn snfcc-btn--solid product_type_' . $product->get_type(),
				)
			);
			?>
		</div>
	</div>
</li>
