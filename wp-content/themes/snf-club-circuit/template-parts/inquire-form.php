<?php
/**
 * Inquire form.
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$status = isset( $_GET['inquire'] ) ? sanitize_key( wp_unslash( $_GET['inquire'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$clubs  = snfcc_get_clubs_ordered();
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
	<?php endif; ?>

	<input type="hidden" name="action" value="snfcc_inquire">
	<?php wp_nonce_field( 'snfcc_inquire', 'snfcc_inquire_nonce' ); ?>

	<label>
		<?php esc_html_e( 'Name', 'snf-club-circuit' ); ?>
		<input type="text" name="snfcc_name" required autocomplete="name">
	</label>

	<label>
		<?php esc_html_e( 'Email', 'snf-club-circuit' ); ?>
		<input type="email" name="snfcc_email" required autocomplete="email">
	</label>

	<label>
		<?php esc_html_e( 'Phone', 'snf-club-circuit' ); ?>
		<input type="tel" name="snfcc_phone" autocomplete="tel">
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
		<?php
		printf(
			/* translators: %s: XCIV Social URL */
			esc_html__( 'After The Township Backways Route, create your account on %s to join the membership waiting list.', 'snf-club-circuit' ),
			'xcivsocial.com'
		);
		?>
		<a href="https://xcivsocial.com/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Open XCIV Social', 'snf-club-circuit' ); ?></a>
	</p>
</form>
