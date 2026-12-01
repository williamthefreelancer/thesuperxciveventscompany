<?php
/**
 * Multi-step membership hold checkout.
 *
 * Steps: Identity → Interests → Billing (card hold)
 *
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

$club_slug = isset( $_GET['club'] ) ? sanitize_title( wp_unslash( (string) $_GET['club'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$plan_id   = isset( $_GET['plan'] ) ? sanitize_title( wp_unslash( (string) $_GET['plan'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$plan      = $plan_id ? snfcc_get_membership_plan( $plan_id ) : null;
if ( $plan && empty( $club_slug ) ) {
	$club_slug = (string) ( $plan['club_slug'] ?? '' );
}
$club  = $club_slug ? snfcc_get_club( $club_slug ) : null;
$steps = array(
	1 => __( 'Identity', 'snf-club-circuit' ),
	2 => __( 'Plan', 'snf-club-circuit' ),
	3 => __( 'Billing', 'snf-club-circuit' ),
);
?>

<section class="snfcc-wc-checkout snfcc-wc-checkout--steps" data-snfcc-checkout-steps data-selected-club="<?php echo esc_attr( $club_slug ); ?>" data-selected-plan="<?php echo esc_attr( $plan_id ); ?>">
	<header class="snfcc-wc-checkout__intro">
		<p class="snfcc-wc-eyebrow"><?php esc_html_e( 'Application', 'snf-club-circuit' ); ?></p>
		<h1 class="snfcc-display snfcc-wc-title">
			<?php
			if ( $plan ) {
				printf(
					/* translators: %s: plan name */
					esc_html__( 'Apply — %s', 'snf-club-circuit' ),
					esc_html( (string) $plan['label'] )
				);
			} elseif ( $club ) {
				printf(
					/* translators: %s: club name */
					esc_html__( 'Apply — %s', 'snf-club-circuit' ),
					esc_html( (string) $club['title'] )
				);
			} else {
				esc_html_e( 'Start your application', 'snf-club-circuit' );
			}
			?>
		</h1>
		<p class="snfcc-checkout-panel__lede">
			<?php esc_html_e( 'Backways & Meet Market $1,000 / year · Regions $3,000 · Interstate $5,000 · $250 per event. Card held for desk review — charged only if approved.', 'snf-club-circuit' ); ?>
		</p>
	</header>

	<?php
	snfcc_render_membership_plans_panel(
		array(
			'selected' => $plan_id,
			'context'  => 'checkout',
		)
	);
	?>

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
						id="snfcc-checkout-step-identity"
						aria-labelledby="snfcc-checkout-step-identity-title"
					>
						<h2 id="snfcc-checkout-step-identity-title" class="snfcc-display snfcc-wc-subtitle">
							<?php esc_html_e( 'Your name, email & phone', 'snf-club-circuit' ); ?>
						</h2>
						<p class="snfcc-checkout-panel__lede">
							<?php esc_html_e( 'Identity for the membership desk.', 'snf-club-circuit' ); ?>
						</p>
						<div class="snfcc-checkout-panel__fields snfcc-checkout-panel__fields--identity" data-checkout-identity-mount>
							<?php do_action( 'woocommerce_checkout_billing' ); ?>
							<?php do_action( 'woocommerce_checkout_shipping' ); ?>
						</div>
					</section>

					<section
						class="snfcc-checkout-panel"
						data-checkout-panel="2"
						id="snfcc-checkout-step-interests"
						hidden
						aria-labelledby="snfcc-checkout-step-interests-title"
					>
						<h2 id="snfcc-checkout-step-interests-title" class="snfcc-display snfcc-wc-subtitle">
							<?php esc_html_e( 'Choose your plan & interests', 'snf-club-circuit' ); ?>
						</h2>
						<p class="snfcc-checkout-panel__lede">
							<?php esc_html_e( 'One plan per reciprocal desk. Select every interest that fits.', 'snf-club-circuit' ); ?>
						</p>
						<div class="snfcc-checkout-panel__fields snfcc-checkout-panel__fields--interests" data-checkout-interests-mount>
							<?php
							$interest_options = snfcc_interest_options();
							$selected_club    = $club_slug;
							$selected_plan    = $plan_id;
							$prefill          = function_exists( 'snfcc_get_application_prefill' ) ? snfcc_get_application_prefill() : array();
							$prefill_interests = isset( $prefill['interests'] ) && is_array( $prefill['interests'] ) ? $prefill['interests'] : array();
							if ( ! $selected_plan && ! empty( $prefill['plan'] ) ) {
								$selected_plan = sanitize_title( (string) $prefill['plan'] );
							}
							if ( ! $selected_plan && $selected_club ) {
								foreach ( snfcc_membership_plans() as $candidate ) {
									if ( (string) ( $candidate['club_slug'] ?? '' ) === $selected_club ) {
										$selected_plan = (string) $candidate['id'];
										break;
									}
								}
							}
							if ( $selected_plan && ! $selected_club ) {
								$plan_row = snfcc_get_membership_plan( $selected_plan );
								if ( $plan_row ) {
									$selected_club = (string) ( $plan_row['club_slug'] ?? '' );
								}
							}
							?>
							<p class="form-row form-row-wide validate-required" id="snfcc_plan_choice_field">
								<label for="snfcc_plan_choice">
									<?php esc_html_e( 'Membership plan', 'snf-club-circuit' ); ?>&nbsp;<abbr class="required" title="<?php esc_attr_e( 'required', 'woocommerce' ); ?>">*</abbr>
								</label>
								<select name="snfcc_plan_choice" id="snfcc_plan_choice" required data-snfcc-plan-choice>
									<option value=""><?php esc_html_e( 'Select plan…', 'snf-club-circuit' ); ?></option>
									<?php foreach ( snfcc_membership_plans_ordered() as $option ) : ?>
										<option
											value="<?php echo esc_attr( (string) $option['id'] ); ?>"
											data-club="<?php echo esc_attr( (string) $option['club_slug'] ); ?>"
											<?php selected( $selected_plan, (string) $option['id'] ); ?>
										>
											<?php
											echo esc_html(
												sprintf(
													/* translators: 1: plan label, 2: annual price */
													__( '%1$s — $%2$s / year', 'snf-club-circuit' ),
													(string) $option['label'],
													number_format( (float) $option['annual'], 2 )
												)
											);
											?>
										</option>
									<?php endforeach; ?>
								</select>
							</p>
							<input type="hidden" name="snfcc_club_choice" id="snfcc_club_choice" value="<?php echo esc_attr( $selected_club ); ?>">
							<p class="form-row form-row-wide validate-required" id="snfcc_interests_field" data-priority="10">
								<label for="snfcc_interests_interstate-travel">
									<?php esc_html_e( 'Interests', 'snf-club-circuit' ); ?>&nbsp;<abbr class="required" title="<?php esc_attr_e( 'required', 'woocommerce' ); ?>">*</abbr>
								</label>
								<span class="snfcc-interest-grid" role="group" aria-label="<?php esc_attr_e( 'Interests', 'snf-club-circuit' ); ?>">
									<?php foreach ( $interest_options as $value => $label ) : ?>
										<label class="snfcc-interest-option">
											<input
												type="checkbox"
												name="snfcc_interests[]"
												id="snfcc_interests_<?php echo esc_attr( $value ); ?>"
												value="<?php echo esc_attr( $value ); ?>"
												data-interest-required="1"
												<?php checked( in_array( $value, $prefill_interests, true ) ); ?>
											>
											<span><?php echo esc_html( $label ); ?></span>
										</label>
									<?php endforeach; ?>
								</span>
							</p>
						</div>
					</section>

					<section
						class="snfcc-checkout-panel"
						data-checkout-panel="3"
						id="snfcc-checkout-step-billing"
						hidden
						aria-labelledby="snfcc-checkout-step-billing-title"
					>
						<h2 id="snfcc-checkout-step-billing-title" class="snfcc-display snfcc-wc-subtitle">
							<?php esc_html_e( 'Billing for your application', 'snf-club-circuit' ); ?>
						</h2>
						<p class="snfcc-checkout-panel__lede">
							<?php esc_html_e( 'Authorize your card for the selected plan’s annual dues. Application stays on hold for at least two weeks — charged only if approved.', 'snf-club-circuit' ); ?>
						</p>
						<div class="snfcc-checkout-panel__fields snfcc-checkout-panel__fields--billing" data-checkout-billing-mount></div>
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
					<h2 id="order_review_heading" class="snfcc-display snfcc-wc-subtitle"><?php esc_html_e( 'Application summary', 'snf-club-circuit' ); ?></h2>
					<p class="snfcc-checkout-panel__lede">
						<?php esc_html_e( 'Plan dues authorize at checkout · $250 / event · desk review ≥ 14 days', 'snf-club-circuit' ); ?>
					</p>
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
