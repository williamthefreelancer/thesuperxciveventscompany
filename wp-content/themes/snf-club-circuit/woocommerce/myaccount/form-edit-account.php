<?php
/**
 * Profile page — member identity.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package SNF_Club_Circuit
 * @version 11.0.0
 */

defined( 'ABSPATH' ) || exit;

$user_id    = (int) $user->ID;
$club       = snfcc_get_user_home_club( $user_id );
$membership = snfcc_get_membership( $user_id );
$active     = snfcc_user_has_active_membership( $user_id );
$avatar     = get_avatar_url( $user_id, array( 'size' => 192 ) );
$account    = wc_get_account_endpoint_url( 'account-settings' );

/**
 * Hook - woocommerce_before_edit_account_form.
 *
 * @since 2.6.0
 */
do_action( 'woocommerce_before_edit_account_form' );
?>

<section class="snfcc-profile">
	<div class="snfcc-profile__hero">
		<span class="snfcc-profile__avatar" aria-hidden="true">
			<?php if ( $avatar ) : ?>
				<img src="<?php echo esc_url( $avatar ); ?>" alt="">
			<?php else : ?>
				<?php echo esc_html( snfcc_portal_initials( $user->display_name ) ); ?>
			<?php endif; ?>
		</span>
		<div class="snfcc-profile__intro">
			<p class="snfcc-profile__display-name"><?php echo esc_html( $user->display_name ); ?></p>
			<?php if ( $club ) : ?>
				<p class="snfcc-profile__club"><?php echo esc_html( $club['title'] ); ?></p>
			<?php endif; ?>
			<p class="snfcc-profile__status">
				<?php
				if ( $active ) {
					printf(
						/* translators: %s: expiry date */
						esc_html__( 'Reciprocal member · through %s', 'snf-club-circuit' ),
						esc_html( snfcc_format_membership_date( $membership['expires_at'] ) )
					);
				} elseif ( 'expired' === $membership['status'] ) {
					esc_html_e( 'Membership expired', 'snf-club-circuit' );
				} else {
					esc_html_e( 'Member account', 'snf-club-circuit' );
				}
				?>
			</p>
		</div>
		<p class="snfcc-profile__hero-actions">
			<a class="snfcc-btn" href="<?php echo esc_url( $account ); ?>">
				<?php esc_html_e( 'Account settings', 'snf-club-circuit' ); ?>
			</a>
		</p>
	</div>

	<form class="woocommerce-EditAccountForm edit-account snfcc-profile__form" action="" method="post" <?php do_action( 'woocommerce_edit_account_form_tag' ); ?>>

		<?php do_action( 'woocommerce_edit_account_form_start' ); ?>

		<div class="snfcc-profile__section">
			<h2 class="snfcc-profile__section-title"><?php esc_html_e( 'Identity', 'snf-club-circuit' ); ?></h2>

			<p class="woocommerce-form-row woocommerce-form-row--first form-row form-row-first">
				<label for="account_first_name"><?php esc_html_e( 'First name', 'woocommerce' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span></label>
				<input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="account_first_name" id="account_first_name" autocomplete="given-name" value="<?php echo esc_attr( $user->first_name ); ?>" aria-required="true" />
			</p>
			<p class="woocommerce-form-row woocommerce-form-row--last form-row form-row-last">
				<label for="account_last_name"><?php esc_html_e( 'Last name', 'woocommerce' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span></label>
				<input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="account_last_name" id="account_last_name" autocomplete="family-name" value="<?php echo esc_attr( $user->last_name ); ?>" aria-required="true" />
			</p>
			<div class="clear"></div>

			<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
				<label for="account_display_name"><?php esc_html_e( 'Display name', 'woocommerce' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span></label>
				<input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="account_display_name" id="account_display_name" value="<?php echo esc_attr( $user->display_name ); ?>" aria-required="true" />
			</p>
			<div class="clear"></div>

			<?php
			/**
			 * Home club + other profile fields.
			 *
			 * @since 8.7.0
			 */
			do_action( 'woocommerce_edit_account_form_fields' );
			do_action( 'woocommerce_edit_account_form' );
			?>
		</div>

		<input type="hidden" name="account_email" value="<?php echo esc_attr( $user->user_email ); ?>" />

		<p class="snfcc-profile__submit">
			<?php wp_nonce_field( 'save_account_details', 'save-account-details-nonce' ); ?>
			<button type="submit" class="woocommerce-Button button snfcc-btn snfcc-btn--solid<?php echo esc_attr( wc_wp_theme_get_element_class_name( 'button' ) ? ' ' . wc_wp_theme_get_element_class_name( 'button' ) : '' ); ?>" name="save_account_details" value="<?php esc_attr_e( 'Save profile', 'snf-club-circuit' ); ?>">
				<?php esc_html_e( 'Save profile', 'snf-club-circuit' ); ?>
			</button>
			<input type="hidden" name="action" value="save_account_details" />
		</p>

		<?php do_action( 'woocommerce_edit_account_form_end' ); ?>
	</form>
</section>

<?php do_action( 'woocommerce_after_edit_account_form' ); ?>
