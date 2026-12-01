<?php
/**
 * Dual member login desk — club credentials + returning users.
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$clubs   = function_exists( 'snfcc_get_clubs_ordered' ) ? snfcc_get_clubs_ordered() : array();
$status  = isset( $_GET['login'] ) ? sanitize_key( wp_unslash( $_GET['login'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
$posted  = isset( $_POST['snfcc_club'] ) ? sanitize_title( wp_unslash( $_POST['snfcc_club'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
$lost_url = wp_lostpassword_url( snfcc_get_page_url( 'member-login' ) );

$messages = array(
	'invalid'    => __( 'Those credentials did not match a membership on file. Check the club, number, and name as printed on your card.', 'snf-club-circuit' ),
	'missing'    => __( 'Select your club and enter your membership number, first name, and last name.', 'snf-club-circuit' ),
	'failed'     => __( 'Username or password is incorrect.', 'snf-club-circuit' ),
	'empty'      => __( 'Enter your username and password.', 'snf-club-circuit' ),
	'inactive'   => __( 'This membership is not active. Get qualified on XCIV Social or contact the desk at 980-461-9980.', 'snf-club-circuit' ),
	'sso_failed' => __( 'Network sign-in failed or expired. Try again from XCIV Social, or use club credentials.', 'snf-club-circuit' ),
	'locked'     => __( 'Too many failed sign-in attempts. Wait about 15 minutes, then try again.', 'snf-club-circuit' ),
);

$qualify_url = snfcc_get_page_url( 'get-qualified' );
?>
<div class="snfcc-login-desk" id="member-login">
	<?php if ( $status && isset( $messages[ $status ] ) ) : ?>
		<p class="snfcc-form__status is-error snfcc-login-desk__status" role="alert">
			<?php echo esc_html( $messages[ $status ] ); ?>
		</p>
	<?php endif; ?>

	<div class="snfcc-login-desk__grid">
		<section class="snfcc-login-panel snfcc-login-panel--club" aria-labelledby="snfcc-club-entry-title">
			<header class="snfcc-login-panel__head">
				<p class="snfcc-login-panel__eyebrow"><?php esc_html_e( 'First visit', 'snf-club-circuit' ); ?></p>
				<h2 id="snfcc-club-entry-title" class="snfcc-display snfcc-login-panel__title">
					<?php esc_html_e( 'Club credentials', 'snf-club-circuit' ); ?>
				</h2>
				<p class="snfcc-login-panel__lede">
					<?php esc_html_e( 'Use the details on your membership card or as provided by your club.', 'snf-club-circuit' ); ?>
				</p>
			</header>

			<form class="snfcc-form snfcc-login-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
				<input type="hidden" name="action" value="snfcc_club_login">
				<?php wp_nonce_field( 'snfcc_club_login', 'snfcc_club_login_nonce' ); ?>

				<label for="snfcc_club">
					<?php esc_html_e( 'Select your Club', 'snf-club-circuit' ); ?>
					<select name="snfcc_club" id="snfcc_club" required>
						<option value=""><?php esc_html_e( 'Choose a club…', 'snf-club-circuit' ); ?></option>
						<?php foreach ( $clubs as $club ) : ?>
							<option value="<?php echo esc_attr( $club['slug'] ); ?>" <?php selected( $posted, $club['slug'] ); ?>>
								<?php echo esc_html( $club['title'] ); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</label>

				<div class="snfcc-login-field">
					<div class="snfcc-login-field__label-row">
						<label for="snfcc_membership_number">
							<?php esc_html_e( 'Membership Number (5 Characters)', 'snf-club-circuit' ); ?>
						</label>
						<button
							type="button"
							class="snfcc-login-help"
							data-snfcc-help-toggle
							aria-expanded="false"
							aria-controls="snfcc-membership-help"
						>
							<?php esc_html_e( "What's This?", 'snf-club-circuit' ); ?>
						</button>
					</div>
					<p id="snfcc-membership-help" class="snfcc-login-help__panel" hidden>
						<?php esc_html_e( 'Your five-character membership number appears on your club card and in the welcome note from the desk. Letters and numbers only — no spaces.', 'snf-club-circuit' ); ?>
					</p>
					<input
						type="text"
						name="snfcc_membership_number"
						id="snfcc_membership_number"
						inputmode="text"
						autocomplete="off"
						spellcheck="false"
						maxlength="5"
						minlength="5"
						pattern="[A-Za-z0-9]{5}"
						required
						aria-describedby="snfcc-membership-help"
						placeholder="•••••"
					>
				</div>

				<label for="snfcc_first_name">
					<?php esc_html_e( 'First Name (as it appears on your membership card or was provided to you by the Club)', 'snf-club-circuit' ); ?>
					<input type="text" name="snfcc_first_name" id="snfcc_first_name" autocomplete="given-name" required>
				</label>

				<label for="snfcc_last_name">
					<?php esc_html_e( 'Last Name (as it appears on your membership card or was provided to you by the Club)', 'snf-club-circuit' ); ?>
					<input type="text" name="snfcc_last_name" id="snfcc_last_name" autocomplete="family-name" required>
				</label>

				<button class="snfcc-btn snfcc-btn--solid" type="submit">
					<?php esc_html_e( 'Enter the circuit', 'snf-club-circuit' ); ?>
				</button>
			</form>
		</section>

		<div class="snfcc-login-desk__divider" aria-hidden="true">
			<span class="snfcc-login-desk__divider-line"></span>
			<span class="snfcc-login-desk__divider-mark snfcc-display">or</span>
			<span class="snfcc-login-desk__divider-line"></span>
		</div>

		<section class="snfcc-login-panel snfcc-login-panel--return" aria-labelledby="snfcc-return-entry-title" id="returning-users">
			<header class="snfcc-login-panel__head">
				<p class="snfcc-login-panel__eyebrow"><?php esc_html_e( 'Returning Users', 'snf-club-circuit' ); ?></p>
				<h2 id="snfcc-return-entry-title" class="snfcc-display snfcc-login-panel__title">
					<?php esc_html_e( 'Already registered?', 'snf-club-circuit' ); ?>
				</h2>
				<p class="snfcc-login-panel__lede">
					<?php esc_html_e( 'Use your XCIV Social account, or log in with a circuit username.', 'snf-club-circuit' ); ?>
				</p>
			</header>

			<?php if ( function_exists( 'snfcc_xciv_social_login_url' ) ) : ?>
				<p class="snfcc-login-sso">
					<a class="snfcc-btn snfcc-btn--solid" href="<?php echo esc_url( snfcc_xciv_social_login_url() ); ?>">
						<?php esc_html_e( 'Continue with XCIV Social', 'snf-club-circuit' ); ?>
					</a>
				</p>
				<p class="snfcc-login-desk__divider-mark snfcc-display snfcc-login-sso__or" aria-hidden="true">or</p>
			<?php endif; ?>

			<form class="snfcc-form snfcc-login-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
				<input type="hidden" name="action" value="snfcc_member_login">
				<?php wp_nonce_field( 'snfcc_member_login', 'snfcc_member_login_nonce' ); ?>

				<label for="snfcc_username">
					<?php esc_html_e( 'Username', 'snf-club-circuit' ); ?>
					<input type="text" name="username" id="snfcc_username" autocomplete="username" required>
				</label>

				<label for="snfcc_password">
					<?php esc_html_e( 'Password', 'snf-club-circuit' ); ?>
					<input type="password" name="password" id="snfcc_password" autocomplete="current-password" required>
				</label>

				<label class="snfcc-login-remember">
					<input type="checkbox" name="rememberme" value="forever">
					<span><?php esc_html_e( 'Keep me logged in for 30 days unless I log out.', 'snf-club-circuit' ); ?></span>
				</label>

				<button class="snfcc-btn snfcc-btn--solid" type="submit" name="login" value="1">
					<?php esc_html_e( 'Log in', 'snf-club-circuit' ); ?>
				</button>

				<p class="snfcc-login-lost">
					<a href="<?php echo esc_url( $lost_url ); ?>">
						<?php esc_html_e( 'Forgot your password or username?', 'snf-club-circuit' ); ?>
					</a>
				</p>
			</form>
		</section>
	</div>

	<p class="snfcc-login-desk__qualify">
		<?php esc_html_e( 'No account yet?', 'snf-club-circuit' ); ?>
		<a href="<?php echo esc_url( $qualify_url ); ?>">
			<?php esc_html_e( 'Create a free XCIV Social account & attend with William', 'snf-club-circuit' ); ?>
		</a>
	</p>
</div>
