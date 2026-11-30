<?php
/**
 * Custom checkout form.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package SNF_Club_Circuit
 * @version 9.4.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

do_action( 'woocommerce_before_checkout_form', $checkout );

if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
	echo esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'You must be logged in to checkout.', 'woocommerce' ) ) );
	return;
}
?>

<section class="snfcc-wc-checkout">
	<header class="snfcc-wc-checkout__intro">
		<p class="snfcc-wc-eyebrow"><?php esc_html_e( 'Checkout', 'snf-club-circuit' ); ?></p>
		<h1 class="snfcc-display snfcc-wc-title"><?php esc_html_e( 'Complete your membership', 'snf-club-circuit' ); ?></h1>
	</header>

	<form name="checkout" method="post" class="checkout woocommerce-checkout snfcc-wc-checkout__form" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data" aria-label="<?php echo esc_attr__( 'Checkout', 'woocommerce' ); ?>">

		<?php if ( $checkout->get_checkout_fields() ) : ?>

			<?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>

			<div class="snfcc-wc-checkout__grid" id="customer_details">
				<div class="snfcc-wc-checkout__customer">
					<?php do_action( 'woocommerce_checkout_billing' ); ?>
					<?php do_action( 'woocommerce_checkout_shipping' ); ?>
				</div>

				<div class="snfcc-wc-checkout__review">
					<?php do_action( 'woocommerce_checkout_before_order_review_heading' ); ?>
					<h2 id="order_review_heading" class="snfcc-display snfcc-wc-subtitle"><?php esc_html_e( 'Your order', 'woocommerce' ); ?></h2>
					<?php do_action( 'woocommerce_checkout_before_order_review' ); ?>
					<div id="order_review" class="woocommerce-checkout-review-order">
						<?php do_action( 'woocommerce_checkout_order_review' ); ?>
					</div>
					<?php do_action( 'woocommerce_checkout_after_order_review' ); ?>
				</div>
			</div>

			<?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>

		<?php else : ?>

			<?php do_action( 'woocommerce_checkout_before_order_review_heading' ); ?>
			<h2 id="order_review_heading" class="snfcc-display snfcc-wc-subtitle"><?php esc_html_e( 'Your order', 'woocommerce' ); ?></h2>
			<?php do_action( 'woocommerce_checkout_before_order_review' ); ?>
			<div id="order_review" class="woocommerce-checkout-review-order">
				<?php do_action( 'woocommerce_checkout_order_review' ); ?>
			</div>
			<?php do_action( 'woocommerce_checkout_after_order_review' ); ?>

		<?php endif; ?>

	</form>
</section>

<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>
