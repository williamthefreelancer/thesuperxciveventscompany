<?php
/**
 * My Account — Account settings (email, password, SSO).
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$user = wp_get_current_user();
?>

<section class="snfcc-account-settings">
	<form class="woocommerce-EditAccountForm edit-account snfcc-account-settings__form" action="" method="post">

		<div class="snfcc-profile__section">
			<h2 class="snfcc-profile__section-title"><?php esc_html_e( 'Sign-in', 'snf-club-circuit' ); ?></h2>

			<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
				<label for="account_email"><?php esc_html_e( 'Email address', 'woocommerce' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span></label>
				<input type="email" class="woocommerce-Input woocommerce-Input--email input-text" name="account_email" id="account_email" autocomplete="email" value="<?php echo esc_attr( $user->user_email ); ?>" aria-required="true" />
			</p>
		</div>

		<div class="snfcc-profile__section">
			<h2 class="snfcc-profile__section-title"><?php esc_html_e( 'Password', 'snf-club-circuit' ); ?></h2>

			<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
				<label for="password_current"><?php esc_html_e( 'Current password', 'woocommerce' ); ?></label>
				<input type="password" class="woocommerce-Input woocommerce-Input--password input-text" name="password_current" id="password_current" autocomplete="current-password" />
			</p>
			<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
				<label for="password_1"><?php esc_html_e( 'New password', 'woocommerce' ); ?></label>
				<input type="password" class="woocommerce-Input woocommerce-Input--password input-text" name="password_1" id="password_1" autocomplete="new-password" />
			</p>
			<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
				<label for="password_2"><?php esc_html_e( 'Confirm new password', 'woocommerce' ); ?></label>
				<input type="password" class="woocommerce-Input woocommerce-Input--password input-text" name="password_2" id="password_2" autocomplete="new-password" />
			</p>
		</div>

		<?php
		if ( function_exists( 'snfcc_account_xciv_sso_fields' ) ) {
			snfcc_account_xciv_sso_fields();
		}
		?>

		<input type="hidden" name="account_first_name" value="<?php echo esc_attr( $user->first_name ); ?>" />
		<input type="hidden" name="account_last_name" value="<?php echo esc_attr( $user->last_name ); ?>" />
		<input type="hidden" name="account_display_name" value="<?php echo esc_attr( $user->display_name ); ?>" />
		<input type="hidden" name="snfcc_account_settings" value="1" />

		<p class="snfcc-profile__submit">
			<?php wp_nonce_field( 'save_account_details', 'save-account-details-nonce' ); ?>
			<button type="submit" class="woocommerce-Button button snfcc-btn snfcc-btn--solid" name="save_account_details" value="<?php esc_attr_e( 'Save account', 'snf-club-circuit' ); ?>">
				<?php esc_html_e( 'Save account', 'snf-club-circuit' ); ?>
			</button>
			<input type="hidden" name="action" value="save_account_details" />
		</p>
	</form>
</section>
