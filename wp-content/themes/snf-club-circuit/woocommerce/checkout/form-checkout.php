<?php
/**
 * Multi-step checkout form.
 *
 * Steps: Contact → Billing → Pay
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

$steps = array(
	1 => __( 'Contact', 'snf-club-circuit' ),
	2 => __( 'Billing', 'snf-club-circuit' ),
	3 => __( 'Pay', 'snf-club-circuit' ),
);
?>

<section class="snfcc-wc-checkout snfcc-wc-checkout--steps" data-snfcc-checkout-steps>
	<header class="snfcc-wc-checkout__intro">
		<p class="snfcc-wc-eyebrow"><?php esc_html_e( 'Checkout', 'snf-club-circuit' ); ?></p>
		<h1 class="snfcc-display snfcc-wc-title"><?php esc_html_e( 'Complete your membership', 'snf-club-circuit' ); ?></h1>
	</header>

	<nav class="snfcc-checkout-progress" aria-label="<?php esc_attr_e( 'Checkout progress', 'snf-club-circuit' ); ?>">
		<ol class="snfcc-checkout-progress__list">
			<?php foreach ( $steps as $num => $label ) : ?>
				<li class="snfcc-checkout-progress__slot">
					<button
						type="button"
						class="snfcc-checkout-progress__item<?php echo 1 === (int) $num ? ' is-active' : ''; ?>"
						data-checkout-progress="<?php echo esc_attr( (string) $num ); ?>"
						aria-current="<?php echo 1 === (int) $num ? 'step' : 'false'; ?>"
					>
						<span class="snfcc-checkout-progress__index" aria-hidden="true"><?php echo esc_html( (string) $num ); ?></span>
						<span class="snfcc-checkout-progress__label"><?php echo esc_html( $label ); ?></span>
					</button>
				</li>
			<?php endforeach; ?>
		</ol>
	</nav>

	<form name="checkout" method="post" class="checkout woocommerce-checkout snfcc-wc-checkout__form" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data" aria-label="<?php echo esc_attr__( 'Checkout', 'woocommerce' ); ?>" data-checkout-step="1">

		<?php if ( $checkout->get_checkout_fields() ) : ?>

			<?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>

			<div class="snfcc-wc-checkout__layout" id="customer_details">
				<div class="snfcc-wc-checkout__panels">
					<section
						class="snfcc-checkout-panel is-active"
						data-checkout-panel="1"
						id="snfcc-checkout-step-contact"
						aria-labelledby="snfcc-checkout-step-contact-title"
					>
						<h2 id="snfcc-checkout-step-contact-title" class="snfcc-display snfcc-wc-subtitle">
							<?php esc_html_e( 'Contact', 'snf-club-circuit' ); ?>
						</h2>
						<p class="snfcc-checkout-panel__lede">
							<?php esc_html_e( 'Where should we send your membership confirmation?', 'snf-club-circuit' ); ?>
						</p>
						<div class="snfcc-checkout-panel__fields snfcc-checkout-panel__fields--contact">
							<?php do_action( 'woocommerce_checkout_billing' ); ?>
							<?php do_action( 'woocommerce_checkout_shipping' ); ?>
						</div>
					</section>

					<section
						class="snfcc-checkout-panel"
						data-checkout-panel="2"
						id="snfcc-checkout-step-billing"
						hidden
						aria-labelledby="snfcc-checkout-step-billing-title"
					>
						<h2 id="snfcc-checkout-step-billing-title" class="snfcc-display snfcc-wc-subtitle">
							<?php esc_html_e( 'Billing', 'snf-club-circuit' ); ?>
						</h2>
						<p class="snfcc-checkout-panel__lede">
							<?php esc_html_e( 'Billing details for your membership invoice.', 'snf-club-circuit' ); ?>
						</p>
						<div class="snfcc-checkout-panel__fields snfcc-checkout-panel__fields--billing" data-checkout-billing-mount></div>
					</section>

					<section
						class="snfcc-checkout-panel"
						data-checkout-panel="3"
						id="snfcc-checkout-step-pay"
						hidden
						aria-labelledby="snfcc-checkout-step-pay-title"
					>
						<h2 id="snfcc-checkout-step-pay-title" class="snfcc-display snfcc-wc-subtitle">
							<?php esc_html_e( 'Pay', 'snf-club-circuit' ); ?>
						</h2>
						<p class="snfcc-checkout-panel__lede">
							<?php esc_html_e( 'Review your order and complete payment.', 'snf-club-circuit' ); ?>
						</p>
						<div class="snfcc-checkout-panel__pay" data-checkout-pay-mount></div>
					</section>

					<p class="snfcc-checkout-nav" data-checkout-nav>
						<button type="button" class="snfcc-btn" data-checkout-prev hidden>
							<?php esc_html_e( 'Back', 'snf-club-circuit' ); ?>
						</button>
						<button type="button" class="snfcc-btn snfcc-btn--solid" data-checkout-next>
							<?php esc_html_e( 'Continue', 'snf-club-circuit' ); ?>
						</button>
					</p>
					<p class="snfcc-checkout-nav__error" data-checkout-error hidden role="alert"></p>
				</div>

				<aside class="snfcc-wc-checkout__review" aria-label="<?php esc_attr_e( 'Order summary', 'snf-club-circuit' ); ?>">
					<?php do_action( 'woocommerce_checkout_before_order_review_heading' ); ?>
					<h2 id="order_review_heading" class="snfcc-display snfcc-wc-subtitle"><?php esc_html_e( 'Your order', 'woocommerce' ); ?></h2>
					<?php do_action( 'woocommerce_checkout_before_order_review' ); ?>
					<div id="order_review" class="woocommerce-checkout-review-order" data-checkout-order-review>
						<?php do_action( 'woocommerce_checkout_order_review' ); ?>
					</div>
					<?php do_action( 'woocommerce_checkout_after_order_review' ); ?>
				</aside>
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
