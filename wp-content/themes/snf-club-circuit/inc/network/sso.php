<?php
/**
 * XCIV network SSO bridge — club portal ↔ XCIV Social ↔ XCIV Courier.
 *
 * Partner sites redeem signed handoff tokens issued from this portal.
 * Shared secret: prefer SNFCC_XCIV_SSO_SECRET in wp-config, else AUTH_KEY.
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SNFCC_XCIV_LINKED_ACCOUNTS', '_snfcc_xciv_linked_accounts' );

/**
 * Partner network sites.
 *
 * @return array<string, array<string, string>>
 */
function snfcc_get_xciv_network_sites() {
	$sites = array(
		'xcivsocial'  => array(
			'id'          => 'xcivsocial',
			'label'       => __( 'XCIV Social', 'snf-club-circuit' ),
			'home_url'    => 'https://xcivsocial.com/',
			'login_url'   => 'https://xcivsocial.com/login/',
			'handoff_url' => 'https://xcivsocial.com/sso/consume/',
			'description' => __( 'Private social network for circuit operators. Create an account after The Township Backways Route to inquire about membership.', 'snf-club-circuit' ),
		),
		'xcivcourier' => array(
			'id'          => 'xcivcourier',
			'label'       => __( 'XCIV Courier', 'snf-club-circuit' ),
			'home_url'    => 'https://xcivcourier.com/',
			'login_url'   => 'https://xcivcourier.com/login/',
			'handoff_url' => 'https://xcivcourier.com/sso/consume/',
			'description' => __( 'Courier and desk routing across the XCIV network.', 'snf-club-circuit' ),
		),
	);

	/**
	 * Filter XCIV network partner sites.
	 *
	 * @param array<string, array<string, string>> $sites Sites.
	 */
	return apply_filters( 'snfcc_xciv_network_sites', $sites );
}

/**
 * Waiting-list deep link on XCIV Social (Township Backways Route).
 *
 * @param string $event_slug Event slug.
 * @return string
 */
function snfcc_get_xciv_social_waitlist_url( $event_slug = 'township-backways-route' ) {
	$url = add_query_arg(
		array(
			'waitlist' => sanitize_title( $event_slug ),
			'from'     => 'snf-club-circuit',
		),
		'https://xcivsocial.com/'
	);

	/**
	 * Filter XCIV Social waiting-list URL.
	 *
	 * @param string $url URL.
	 * @param string $event_slug Event slug.
	 */
	return apply_filters( 'snfcc_xciv_social_waitlist_url', $url, $event_slug );
}

/**
 * SSO signing secret.
 *
 * @return string
 */
function snfcc_xciv_sso_secret() {
	if ( defined( 'SNFCC_XCIV_SSO_SECRET' ) && SNFCC_XCIV_SSO_SECRET ) {
		return (string) SNFCC_XCIV_SSO_SECRET;
	}
	$env = getenv( 'SNFCC_XCIV_SSO_SECRET' );
	if ( is_string( $env ) && $env !== '' ) {
		return $env;
	}
	if ( defined( 'AUTH_KEY' ) && AUTH_KEY ) {
		return (string) AUTH_KEY;
	}
	return wp_salt( 'auth' );
}

/**
 * Linked partner accounts for a user.
 *
 * @param int $user_id User ID.
 * @return array<string, array<string, mixed>>
 */
function snfcc_get_xciv_linked_accounts( $user_id = 0 ) {
	$user_id = absint( $user_id ? $user_id : get_current_user_id() );
	if ( ! $user_id ) {
		return array();
	}

	$raw = get_user_meta( $user_id, SNFCC_XCIV_LINKED_ACCOUNTS, true );
	return is_array( $raw ) ? $raw : array();
}

/**
 * Whether a partner site is marked linked for the user.
 *
 * @param string $site_id Site ID.
 * @param int    $user_id User ID.
 * @return bool
 */
function snfcc_xciv_account_is_linked( $site_id, $user_id = 0 ) {
	$linked = snfcc_get_xciv_linked_accounts( $user_id );
	return ! empty( $linked[ $site_id ]['linked'] );
}

/**
 * Mark / unmark a partner link (local preference until live OAuth returns).
 *
 * @param int    $user_id User ID.
 * @param string $site_id Site ID.
 * @param bool   $linked  Linked state.
 * @param string $remote_user Optional remote username/email.
 */
function snfcc_set_xciv_linked_account( $user_id, $site_id, $linked, $remote_user = '' ) {
	$user_id = absint( $user_id );
	$sites   = snfcc_get_xciv_network_sites();
	if ( ! $user_id || ! isset( $sites[ $site_id ] ) ) {
		return;
	}

	$accounts = snfcc_get_xciv_linked_accounts( $user_id );
	if ( $linked ) {
		$accounts[ $site_id ] = array(
			'linked'      => true,
			'remote_user' => sanitize_text_field( $remote_user ),
			'linked_at'   => time(),
		);
	} else {
		unset( $accounts[ $site_id ] );
	}

	update_user_meta( $user_id, SNFCC_XCIV_LINKED_ACCOUNTS, $accounts );
}

/**
 * Build a short-lived signed SSO handoff token.
 *
 * @param int    $user_id User ID.
 * @param string $site_id Target site ID.
 * @return string|WP_Error
 */
function snfcc_xciv_create_sso_token( $user_id, $site_id ) {
	$user = get_userdata( absint( $user_id ) );
	$sites = snfcc_get_xciv_network_sites();
	if ( ! $user || ! isset( $sites[ $site_id ] ) ) {
		return new WP_Error( 'snfcc_sso_invalid', __( 'Unable to start SSO for that account.', 'snf-club-circuit' ) );
	}

	$payload = array(
		'iss'   => 'snf-club-circuit',
		'aud'   => $site_id,
		'sub'   => (string) $user->ID,
		'email' => $user->user_email,
		'name'  => $user->display_name,
		'iat'   => time(),
		'exp'   => time() + 5 * MINUTE_IN_SECONDS,
		'nonce' => wp_generate_password( 16, false, false ),
	);

	$body = wp_json_encode( $payload );
	$sig  = hash_hmac( 'sha256', $body, snfcc_xciv_sso_secret() );
	return rtrim( strtr( base64_encode( $body ), '+/', '-_' ), '=' ) . '.' . $sig;
}

/**
 * Absolute handoff URL for a partner site (opens SSO consume endpoint).
 *
 * @param string $site_id Site ID.
 * @param int    $user_id User ID.
 * @return string
 */
function snfcc_xciv_get_handoff_url( $site_id, $user_id = 0 ) {
	$user_id = absint( $user_id ? $user_id : get_current_user_id() );
	$sites   = snfcc_get_xciv_network_sites();
	if ( ! $user_id || empty( $sites[ $site_id ]['handoff_url'] ) ) {
		return '';
	}

	$token = snfcc_xciv_create_sso_token( $user_id, $site_id );
	if ( is_wp_error( $token ) ) {
		return $sites[ $site_id ]['login_url'];
	}

	return add_query_arg(
		array(
			'token'  => $token,
			'source' => 'snf-club-circuit',
		),
		$sites[ $site_id ]['handoff_url']
	);
}

/**
 * Save linked XCIV accounts from Profile form.
 *
 * @param int $user_id User ID.
 */
function snfcc_save_xciv_linked_accounts( $user_id ) {
	if ( ! isset( $_POST['snfcc_xciv_sso_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['snfcc_xciv_sso_nonce'] ) ), 'snfcc_xciv_sso' ) ) {
		return;
	}

	$sites   = snfcc_get_xciv_network_sites();
	$posted  = isset( $_POST['snfcc_xciv_linked'] ) && is_array( $_POST['snfcc_xciv_linked'] )
		? array_map( 'sanitize_key', wp_unslash( $_POST['snfcc_xciv_linked'] ) )
		: array();

	foreach ( array_keys( $sites ) as $site_id ) {
		$want = in_array( $site_id, $posted, true );
		snfcc_set_xciv_linked_account( $user_id, $site_id, $want );
	}
}
add_action( 'woocommerce_save_account_details', 'snfcc_save_xciv_linked_accounts', 20 );

/**
 * Profile fields — XCIV network SSO preferences.
 */
function snfcc_account_xciv_sso_fields() {
	$user_id = get_current_user_id();
	$sites   = snfcc_get_xciv_network_sites();
	?>
	<fieldset class="snfcc-xciv-sso">
		<legend><?php esc_html_e( 'XCIV network · single sign-on', 'snf-club-circuit' ); ?></legend>
		<p class="snfcc-xciv-sso__lede">
			<?php esc_html_e( 'Use one selected account across the club portal, XCIV Social, and XCIV Courier. Mark sites you already use, then continue with SSO.', 'snf-club-circuit' ); ?>
		</p>
		<?php wp_nonce_field( 'snfcc_xciv_sso', 'snfcc_xciv_sso_nonce' ); ?>
		<ul class="snfcc-xciv-sso__list">
			<?php foreach ( $sites as $site_id => $site ) : ?>
				<?php
				$linked     = snfcc_xciv_account_is_linked( $site_id, $user_id );
				$handoff    = snfcc_xciv_get_handoff_url( $site_id, $user_id );
				$home       = $site['home_url'];
				?>
				<li class="snfcc-xciv-sso__item">
					<label class="snfcc-xciv-sso__check">
						<input
							type="checkbox"
							name="snfcc_xciv_linked[]"
							value="<?php echo esc_attr( $site_id ); ?>"
							<?php checked( $linked ); ?>
						>
						<span>
							<strong><?php echo esc_html( $site['label'] ); ?></strong>
							<span class="snfcc-xciv-sso__desc"><?php echo esc_html( $site['description'] ); ?></span>
						</span>
					</label>
					<p class="snfcc-xciv-sso__actions">
						<a class="snfcc-btn" href="<?php echo esc_url( $home ); ?>" target="_blank" rel="noopener noreferrer">
							<?php esc_html_e( 'Open site', 'snf-club-circuit' ); ?>
						</a>
						<?php if ( $linked && $handoff ) : ?>
							<a class="snfcc-btn snfcc-btn--solid" href="<?php echo esc_url( $handoff ); ?>" rel="noopener noreferrer">
								<?php esc_html_e( 'Continue with SSO', 'snf-club-circuit' ); ?>
							</a>
						<?php endif; ?>
					</p>
				</li>
			<?php endforeach; ?>
		</ul>
	</fieldset>
	<?php
}
add_action( 'woocommerce_edit_account_form', 'snfcc_account_xciv_sso_fields', 20 );
