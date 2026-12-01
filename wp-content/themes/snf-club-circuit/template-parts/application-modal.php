<?php
/**
 * Multi-step membership application modal (courier-style popup).
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$plans      = snfcc_membership_plans_ordered();
$interests  = snfcc_interest_options();
$prefill    = function_exists( 'snfcc_get_application_prefill' ) ? snfcc_get_application_prefill() : array();
$plan_id    = sanitize_title( (string) ( $prefill['plan'] ?? '' ) );
$name       = (string) ( $prefill['name'] ?? '' );
$email      = (string) ( $prefill['email'] ?? '' );
$phone      = (string) ( $prefill['phone'] ?? '' );
$selected_i = isset( $prefill['interests'] ) && is_array( $prefill['interests'] ) ? $prefill['interests'] : array();
$steps      = array(
	1 => __( 'Plan', 'snf-club-circuit' ),
	2 => __( 'Contact', 'snf-club-circuit' ),
	3 => __( 'Fit', 'snf-club-circuit' ),
	4 => __( 'Confirm', 'snf-club-circuit' ),
);
?>
<div
	class="snfcc-app-modal"
	data-snfcc-application-modal
	hidden
	inert
	aria-hidden="true"
	role="dialog"
	aria-modal="true"
	aria-labelledby="snfcc-app-modal-title"
>
	<div class="snfcc-app-modal__panel" data-snfcc-application-panel>
		<button
			type="button"
			class="snfcc-app-modal__close"
			data-snfcc-application-close
			aria-label="<?php esc_attr_e( 'Close application form', 'snf-club-circuit' ); ?>"
		>
			×
		</button>

		<div class="snfcc-app-modal__body">
			<p class="snfcc-app-modal__eyebrow"><?php esc_html_e( 'Application', 'snf-club-circuit' ); ?></p>
			<h2 class="snfcc-display snfcc-app-modal__title" id="snfcc-app-modal-title">
				<?php esc_html_e( 'Start your application', 'snf-club-circuit' ); ?>
			</h2>

			<form
				class="snfcc-app-form"
				method="post"
				action="#"
				novalidate
				data-snfcc-application-form
				data-snfcc-step="1"
				data-snfcc-step-count="4"
			>
				<div class="snfcc-app-form__progress" role="navigation" aria-label="<?php esc_attr_e( 'Application steps', 'snf-club-circuit' ); ?>">
					<ol class="snfcc-app-form__steps">
						<?php foreach ( $steps as $num => $label ) : ?>
							<li
								class="snfcc-app-form__step-item<?php echo 1 === (int) $num ? ' is-active' : ''; ?>"
								data-snfcc-step-item="<?php echo esc_attr( (string) $num ); ?>"
								aria-current="<?php echo 1 === (int) $num ? 'step' : 'false'; ?>"
							>
								<span class="snfcc-app-form__step-num"><?php echo esc_html( (string) $num ); ?></span>
								<span class="snfcc-app-form__step-label"><?php echo esc_html( $label ); ?></span>
							</li>
						<?php endforeach; ?>
					</ol>
					<p class="snfcc-app-form__step-status" data-snfcc-step-status aria-live="polite">
						<?php esc_html_e( 'Step 1 of 4', 'snf-club-circuit' ); ?>
					</p>
				</div>

				<fieldset class="snfcc-app-form__section" data-snfcc-step-panel="1">
					<legend class="snfcc-app-form__legend"><?php esc_html_e( '1 · Choose your plan', 'snf-club-circuit' ); ?></legend>
					<p class="snfcc-app-form__hint">
						<?php esc_html_e( 'One reciprocal desk per plan. Card held for desk review — charged only if approved.', 'snf-club-circuit' ); ?>
					</p>
					<div class="snfcc-app-form__choices" role="radiogroup" aria-label="<?php esc_attr_e( 'Membership plan', 'snf-club-circuit' ); ?>">
						<?php foreach ( $plans as $index => $plan ) : ?>
							<?php
							$pid      = (string) $plan['id'];
							$checked  = $plan_id ? ( $plan_id === $pid ) : ( 0 === (int) $index );
							$annual   = snfcc_format_plan_money( $plan['annual'] );
							$event    = snfcc_format_plan_money( $plan['event'] );
							?>
							<label class="snfcc-app-form__choice">
								<input
									type="radio"
									name="plan"
									value="<?php echo esc_attr( $pid ); ?>"
									required
									data-snfcc-plan
									data-club="<?php echo esc_attr( (string) $plan['club_slug'] ); ?>"
									data-annual="<?php echo esc_attr( (string) $plan['annual'] ); ?>"
									data-label="<?php echo esc_attr( (string) $plan['label'] ); ?>"
									<?php checked( $checked ); ?>
								>
								<span class="snfcc-app-form__choice-body">
									<span class="snfcc-app-form__choice-label"><?php echo esc_html( (string) $plan['label'] ); ?></span>
									<span class="snfcc-app-form__choice-desc"><?php echo esc_html( (string) $plan['blurb'] ); ?></span>
									<span class="snfcc-app-form__choice-price">
										<?php
										printf(
											/* translators: 1: annual price, 2: event price */
											esc_html__( '%1$s / year · %2$s / event', 'snf-club-circuit' ),
											esc_html( $annual ),
											esc_html( $event )
										);
										?>
									</span>
								</span>
							</label>
						<?php endforeach; ?>
					</div>
				</fieldset>

				<fieldset class="snfcc-app-form__section" data-snfcc-step-panel="2" hidden>
					<legend class="snfcc-app-form__legend"><?php esc_html_e( '2 · Contact', 'snf-club-circuit' ); ?></legend>
					<p class="snfcc-app-form__hint">
						<?php esc_html_e( 'How the membership desk reaches you after review.', 'snf-club-circuit' ); ?>
					</p>
					<div class="snfcc-app-form__row">
						<label for="snfcc-app-name"><?php esc_html_e( 'Full name', 'snf-club-circuit' ); ?></label>
						<input id="snfcc-app-name" name="full_name" type="text" required autocomplete="name" value="<?php echo esc_attr( $name ); ?>">
					</div>
					<div class="snfcc-app-form__grid">
						<div class="snfcc-app-form__row">
							<label for="snfcc-app-email"><?php esc_html_e( 'Email', 'snf-club-circuit' ); ?></label>
							<input id="snfcc-app-email" name="email" type="email" required autocomplete="email" value="<?php echo esc_attr( $email ); ?>">
						</div>
						<div class="snfcc-app-form__row">
							<label for="snfcc-app-phone"><?php esc_html_e( 'Phone', 'snf-club-circuit' ); ?></label>
							<input id="snfcc-app-phone" name="phone" type="tel" required autocomplete="tel" value="<?php echo esc_attr( $phone ); ?>">
						</div>
					</div>
				</fieldset>

				<fieldset class="snfcc-app-form__section" data-snfcc-step-panel="3" hidden>
					<legend class="snfcc-app-form__legend"><?php esc_html_e( '3 · Interests', 'snf-club-circuit' ); ?></legend>
					<p class="snfcc-app-form__hint">
						<?php esc_html_e( 'Select every interest that fits — the desk uses this for placement.', 'snf-club-circuit' ); ?>
					</p>
					<div class="snfcc-app-form__interests" role="group" aria-label="<?php esc_attr_e( 'Interests', 'snf-club-circuit' ); ?>">
						<?php foreach ( $interests as $value => $label ) : ?>
							<label class="snfcc-app-form__interest">
								<input
									type="checkbox"
									name="interests[]"
									value="<?php echo esc_attr( $value ); ?>"
									data-snfcc-interest
									<?php checked( in_array( $value, $selected_i, true ) ); ?>
								>
								<span><?php echo esc_html( $label ); ?></span>
							</label>
						<?php endforeach; ?>
					</div>
				</fieldset>

				<fieldset class="snfcc-app-form__section" data-snfcc-step-panel="4" hidden>
					<legend class="snfcc-app-form__legend"><?php esc_html_e( '4 · Confirm', 'snf-club-circuit' ); ?></legend>
					<div class="snfcc-app-form__summary" data-snfcc-summary>
						<p data-snfcc-summary-plan></p>
						<p data-snfcc-summary-contact></p>
						<p data-snfcc-summary-interests></p>
					</div>
					<p class="snfcc-app-form__hint">
						<?php esc_html_e( 'Next step authorizes your card for annual dues. Application stays on hold for at least two weeks — charged only if approved.', 'snf-club-circuit' ); ?>
					</p>
					<label class="snfcc-app-form__check">
						<input type="checkbox" name="agreement" value="1" required data-snfcc-agree>
						<span><?php esc_html_e( 'I understand admission is selective, card details are held for desk review, and dues are charged only after approval.', 'snf-club-circuit' ); ?></span>
					</label>
				</fieldset>

				<p class="snfcc-app-form__status" data-snfcc-status hidden role="status"></p>

				<div class="snfcc-app-form__nav">
					<button type="button" class="snfcc-btn snfcc-app-form__nav-btn snfcc-app-form__nav-btn--ghost" data-snfcc-prev hidden>
						<?php esc_html_e( 'Back', 'snf-club-circuit' ); ?>
					</button>
					<button type="button" class="snfcc-btn snfcc-btn--solid snfcc-app-form__nav-btn" data-snfcc-next>
						<?php esc_html_e( 'Continue', 'snf-club-circuit' ); ?>
					</button>
					<button type="submit" class="snfcc-btn snfcc-btn--solid snfcc-app-form__nav-btn" data-snfcc-submit hidden>
						<?php esc_html_e( 'Continue to checkout', 'snf-club-circuit' ); ?>
					</button>
				</div>
			</form>
		</div>
	</div>
</div>
