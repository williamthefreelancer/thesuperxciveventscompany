<?php
/**
 * Inquire form (invite-gated eligibility).
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$status       = isset( $_GET['inquire'] ) ? sanitize_key( wp_unslash( $_GET['inquire'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$clubs        = snfcc_get_clubs_ordered();
$can_inquire  = function_exists( 'snfcc_can_access_inquire_form' ) ? snfcc_can_access_inquire_form() : false;
$invite_token = function_exists( 'snfcc_get_request_invite_token' ) ? snfcc_get_request_invite_token() : '';
$invite       = ( $invite_token && function_exists( 'snfcc_get_qualification_by_invite_token' ) )
	? snfcc_get_qualification_by_invite_token( $invite_token )
	: null;
$prefill_name  = is_array( $invite ) ? (string) ( $invite['name'] ?? '' ) : '';
$prefill_email = is_array( $invite ) ? (string) ( $invite['email'] ?? '' ) : '';
$prefill_phone = is_array( $invite ) ? (string) ( $invite['phone'] ?? '' ) : '';
$qualify_url   = snfcc_get_page_url( 'get-qualified' );
?>

<?php if ( ! $can_inquire ) : ?>
	<div class="snfcc-inquire-gate" role="region" aria-label="<?php esc_attr_e( 'Eligibility required', 'snf-club-circuit' ); ?>">
		<p class="snfcc-form__status is-error" role="status">
			<?php esc_html_e( 'Inquiry is invite-only. Create an XCIV Social account, attend The Township Backways Route, then use the link we send by email or SMS.', 'snf-club-circuit' ); ?>
		</p>
		<?php get_template_part( 'template-parts/qualify-steps' ); ?>
		<p class="snfcc-inquire-gate__actions">
			<a class="snfcc-btn snfcc-btn--solid" href="<?php echo esc_url( $qualify_url ); ?>">
				<?php esc_html_e( 'View qualification path', 'snf-club-circuit' ); ?>
			</a>
			<a class="snfcc-btn" href="https://xcivsocial.com/" target="_blank" rel="noopener noreferrer">
				<?php esc_html_e( 'Open XCIV Social', 'snf-club-circuit' ); ?>
			</a>
		</p>
	</div>
	<?php
	return;
endif;
?>

<form class="snfcc-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
	<?php if ( 'sent' === $status ) : ?>
		<p class="snfcc-form__status is-success" role="status">
			<?php esc_html_e( 'Inquiry received. The desk will respond if a seat opens.', 'snf-club-circuit' ); ?>
		</p>
	<?php elseif ( in_array( $status, array( 'missing', 'invalid' ), true ) ) : ?>
		<p class="snfcc-form__status is-error" role="alert">
			<?php esc_html_e( 'Please provide a name and a valid email.', 'snf-club-circuit' ); ?>
		</p>
	<?php elseif ( 'unauthorized' === $status ) : ?>
		<p class="snfcc-form__status is-error" role="alert">
			<?php esc_html_e( 'That invite link is missing or expired. Attend The Township Backways Route to receive a new one.', 'snf-club-circuit' ); ?>
		</p>
	<?php elseif ( $invite_token ) : ?>
		<p class="snfcc-form__status is-success" role="status">
			<?php esc_html_e( 'Invite verified. You are eligible to inquire.', 'snf-club-circuit' ); ?>
		</p>
	<?php endif; ?>

	<input type="hidden" name="action" value="snfcc_inquire">
	<?php if ( $invite_token ) : ?>
		<input type="hidden" name="snfcc_invite" value="<?php echo esc_attr( $invite_token ); ?>">
	<?php endif; ?>
	<?php wp_nonce_field( 'snfcc_inquire', 'snfcc_inquire_nonce' ); ?>

	<label>
		<?php esc_html_e( 'Name', 'snf-club-circuit' ); ?>
		<input type="text" name="snfcc_name" required autocomplete="name" value="<?php echo esc_attr( $prefill_name ); ?>">
	</label>

	<label>
		<?php esc_html_e( 'Email', 'snf-club-circuit' ); ?>
		<input type="email" name="snfcc_email" required autocomplete="email" value="<?php echo esc_attr( $prefill_email ); ?>">
	</label>

	<label>
		<?php esc_html_e( 'Phone', 'snf-club-circuit' ); ?>
		<input type="tel" name="snfcc_phone" autocomplete="tel" value="<?php echo esc_attr( $prefill_phone ); ?>">
	</label>

	<label>
		<?php esc_html_e( 'Club interest', 'snf-club-circuit' ); ?>
		<select name="snfcc_club">
			<option value=""><?php esc_html_e( 'Select a club', 'snf-club-circuit' ); ?></option>
			<?php foreach ( $clubs as $club ) : ?>
				<option value="<?php echo esc_attr( $club['title'] ); ?>"><?php echo esc_html( $club['title'] ); ?></option>
			<?php endforeach; ?>
			<option value="Reciprocity / circuit"><?php esc_html_e( 'Reciprocity / full circuit', 'snf-club-circuit' ); ?></option>
		</select>
	</label>

	<label>
		<?php esc_html_e( 'Message', 'snf-club-circuit' ); ?>
		<textarea name="snfcc_message" rows="5"></textarea>
	</label>

	<button class="snfcc-btn snfcc-btn--solid" type="submit">
		<?php esc_html_e( 'Submit inquiry', 'snf-club-circuit' ); ?>
	</button>

	<p class="snfcc-form__note">
		<?php esc_html_e( 'Your invite confirms attendance at The Township Backways Route on XCIV Social.', 'snf-club-circuit' ); ?>
	</p>
</form>
