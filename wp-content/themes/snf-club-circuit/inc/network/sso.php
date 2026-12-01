<?php
/**
 * XCIV network SSO bridge — club portal ↔ XCIV Social ↔ XCIV Courier.
 *
 * Partner sites redeem signed handoff tokens issued from this portal.
 * Shared secret: SNFCC_XCIV_SSO_SECRET (wp-config / env / deploy mu-plugin). No AUTH_KEY fallback.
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
 * XCIV Social handoff URL that signs an events-company user in via network SSO.
 *
 * @param string $redirect Optional post-login destination on this site.
 * @return string
 */
function snfcc_xciv_social_login_url( $redirect = '' ) {
	$consume = home_url( '/sso/consume/' );
	if ( $redirect ) {
		$consume = add_query_arg( 'redirect_to', esc_url_raw( $redirect ), $consume );
	}

	$url = add_query_arg(
		array(
			'aud'         => 'snf-club-circuit',
			'redirect_to' => $consume,
		),
		'https://xcivsocial.com/sso/handoff/'
	);

	/**
	 * Filter the XCIV Social SSO login URL used by Club Circuit.
	 *
	 * @param string $url      Handoff URL.
	 * @param string $redirect Optional redirect.
	 */
	return apply_filters( 'snfcc_xciv_social_login_url', $url, $redirect );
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
 * SSO signing secret (shared across XCIV network sites). Empty when unset — fail closed.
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
	return '';
}

/**
 * Whether the shared XCIV SSO secret is configured.
 *
 * @return bool
 */
function snfcc_xciv_sso_is_configured() {
	return snfcc_xciv_sso_secret() !== '';
}

/**
 * Admin notice when network SSO secret is missing (production fail-closed).
 */
function snfcc_xciv_sso_admin_notice() {
	if ( ! current_user_can( 'manage_options' ) || snfcc_xciv_sso_is_configured() ) {
		return;
	}
	if ( ! is_admin() ) {
		return;
	}
	echo '<div class="notice notice-warning"><p>';
	echo esc_html__(
		'Club Circuit: SNFCC_XCIV_SSO_SECRET is not set. Network SSO and the XCIV qualification webhook are disabled until you define the shared secret (wp-config, env, or deploy mu-plugin).',
		'snf-club-circuit'
	);
	echo '</p></div>';
}
add_action( 'admin_notices', 'snfcc_xciv_sso_admin_notice' );

/**
 * Allowed inbound SSO issuers (partner sites + self).
 *
 * @return string[]
 */
function snfcc_xciv_sso_allowed_issuers() {
	$issuers = array( 'snf-club-circuit', 'clubcircuit', 'xcivsocial', 'xcivcourier' );
	/**
	 * Filter allowed SSO token issuers.
	 *
	 * @param string[] $issuers Issuer IDs.
	 */
	return apply_filters( 'snfcc_xciv_sso_allowed_issuers', $issuers );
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
	if ( ! snfcc_xciv_sso_is_configured() ) {
		return new WP_Error( 'snfcc_sso_unconfigured', __( 'Network SSO is not configured on this site.', 'snf-club-circuit' ) );
	}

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
		<legend><?php esc_html_e( 'Network SSO', 'snf-club-circuit' ); ?></legend>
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

/**
 * Register inbound SSO consume rewrite.
 */
function snfcc_register_sso_consume_rewrite() {
	add_rewrite_rule( '^sso/consume/?$', 'index.php?snfcc_sso_consume=1', 'top' );
}
add_action( 'init', 'snfcc_register_sso_consume_rewrite', 5 );

/**
 * Query var for SSO consume.
 *
 * @param array $vars Vars.
 * @return array
 */
function snfcc_sso_consume_query_vars( $vars ) {
	$vars[] = 'snfcc_sso_consume';
	return $vars;
}
add_filter( 'query_vars', 'snfcc_sso_consume_query_vars' );

/**
 * Flush rewrite once after SSO consume route is introduced.
 */
function snfcc_maybe_flush_sso_rewrites() {
	if ( get_option( 'snfcc_sso_consume_rewrites' ) === '1.0' ) {
		return;
	}
	snfcc_register_sso_consume_rewrite();
	flush_rewrite_rules( false );
	update_option( 'snfcc_sso_consume_rewrites', '1.0', false );
}
add_action( 'init', 'snfcc_maybe_flush_sso_rewrites', 99 );

/**
 * Decode and verify an inbound SSO token.
 *
 * @param string $token Token.
 * @return array<string, mixed>|WP_Error
 */
function snfcc_xciv_verify_sso_token( $token ) {
	if ( ! snfcc_xciv_sso_is_configured() ) {
		return new WP_Error( 'snfcc_sso_unconfigured', __( 'Network SSO is not configured on this site.', 'snf-club-circuit' ) );
	}

	$token = (string) $token;
	$parts = explode( '.', $token, 2 );
	if ( 2 !== count( $parts ) ) {
		return new WP_Error( 'snfcc_sso_malformed', __( 'Malformed SSO token.', 'snf-club-circuit' ) );
	}

	list( $body_b64, $sig ) = $parts;
	$body = base64_decode( strtr( $body_b64, '-_', '+/' ), true );
	if ( false === $body ) {
		return new WP_Error( 'snfcc_sso_malformed', __( 'Malformed SSO token body.', 'snf-club-circuit' ) );
	}

	$expected = hash_hmac( 'sha256', $body, snfcc_xciv_sso_secret() );
	if ( ! hash_equals( $expected, $sig ) ) {
		return new WP_Error( 'snfcc_sso_signature', __( 'Invalid SSO signature.', 'snf-club-circuit' ) );
	}

	$payload = json_decode( $body, true );
	if ( ! is_array( $payload ) ) {
		return new WP_Error( 'snfcc_sso_payload', __( 'Invalid SSO payload.', 'snf-club-circuit' ) );
	}

	$exp = absint( $payload['exp'] ?? 0 );
	if ( ! $exp || $exp < time() ) {
		return new WP_Error( 'snfcc_sso_expired', __( 'SSO token expired.', 'snf-club-circuit' ) );
	}

	$iss = sanitize_key( (string) ( $payload['iss'] ?? '' ) );
	if ( '' === $iss || ! in_array( $iss, snfcc_xciv_sso_allowed_issuers(), true ) ) {
		return new WP_Error( 'snfcc_sso_iss', __( 'SSO token issuer is not allowed.', 'snf-club-circuit' ) );
	}

	$aud = (string) ( $payload['aud'] ?? '' );
	$allowed_aud = array( 'snf-club-circuit', 'clubcircuit' );
	if ( $aud === '' || ! in_array( $aud, $allowed_aud, true ) ) {
		return new WP_Error( 'snfcc_sso_aud', __( 'SSO token is for a different site.', 'snf-club-circuit' ) );
	}

	$nonce = sanitize_text_field( (string) ( $payload['nonce'] ?? '' ) );
	if ( '' === $nonce ) {
		return new WP_Error( 'snfcc_sso_nonce', __( 'SSO token nonce is missing.', 'snf-club-circuit' ) );
	}
	if ( snfcc_xciv_sso_nonce_was_used( $nonce ) ) {
		return new WP_Error( 'snfcc_sso_replay', __( 'SSO token was already used.', 'snf-club-circuit' ) );
	}
	snfcc_xciv_sso_mark_nonce_used( $nonce, $exp );

	return $payload;
}

/**
 * Whether an SSO nonce was already consumed.
 *
 * @param string $nonce Nonce.
 * @return bool
 */
function snfcc_xciv_sso_nonce_was_used( $nonce ) {
	$used = get_option( 'snfcc_sso_used_nonces', array() );
	if ( ! is_array( $used ) ) {
		return false;
	}
	$until = isset( $used[ $nonce ] ) ? (int) $used[ $nonce ] : 0;
	return $until >= time();
}

/**
 * Record an SSO nonce as used until expiry.
 *
 * @param string $nonce Nonce.
 * @param int    $exp   Expiry timestamp.
 */
function snfcc_xciv_sso_mark_nonce_used( $nonce, $exp ) {
	$used = get_option( 'snfcc_sso_used_nonces', array() );
	if ( ! is_array( $used ) ) {
		$used = array();
	}
	$now = time();
	foreach ( $used as $key => $until ) {
		if ( (int) $until < $now ) {
			unset( $used[ $key ] );
		}
	}
	$used[ $nonce ] = max( (int) $exp, $now + 5 * MINUTE_IN_SECONDS );
	update_option( 'snfcc_sso_used_nonces', $used, false );
}

/**
 * Find or create a local user from SSO payload.
 *
 * @param array<string, mixed> $payload Payload.
 * @return WP_User|WP_Error
 */
function snfcc_xciv_user_from_sso_payload( array $payload ) {
	$email = sanitize_email( (string) ( $payload['email'] ?? '' ) );
	if ( ! is_email( $email ) ) {
		return new WP_Error( 'snfcc_sso_email', __( 'SSO payload missing email.', 'snf-club-circuit' ) );
	}

	$user = get_user_by( 'email', $email );
	if ( $user instanceof WP_User ) {
		return $user;
	}

	$login = sanitize_user( current( explode( '@', $email ) ), true );
	if ( ! $login ) {
		$login = 'xciv' . wp_generate_password( 6, false, false );
	}
	if ( username_exists( $login ) ) {
		$login .= wp_generate_password( 4, false, false );
	}

	$user_id = wp_insert_user(
		array(
			'user_login'   => $login,
			'user_email'   => $email,
			'user_pass'    => wp_generate_password( 24, true, true ),
			'display_name' => sanitize_text_field( (string) ( $payload['name'] ?? $login ) ),
			'role'         => 'customer',
		)
	);

	if ( is_wp_error( $user_id ) ) {
		return $user_id;
	}

	return get_userdata( $user_id );
}

/**
 * Handle inbound SSO consume requests.
 */
function snfcc_handle_sso_consume() {
	$is_consume = (int) get_query_var( 'snfcc_sso_consume' ) === 1;
	if ( ! $is_consume && empty( $_GET['snfcc_sso_consume'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		// Also accept pretty path via REQUEST_URI fallback before rewrites flush.
		$request_uri = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_unslash( $_SERVER['REQUEST_URI'] ) : '';
		if ( ! preg_match( '#/sso/consume/?(\?|$)#', $request_uri ) ) {
			return;
		}
	}

	$token  = isset( $_GET['token'] ) ? (string) wp_unslash( $_GET['token'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$source = isset( $_GET['source'] ) ? sanitize_key( wp_unslash( $_GET['source'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	$payload = snfcc_xciv_verify_sso_token( $token );
	if ( is_wp_error( $payload ) ) {
		wp_safe_redirect( add_query_arg( 'login', 'sso_failed', snfcc_get_page_url( 'member-login' ) ) );
		exit;
	}

	$user = snfcc_xciv_user_from_sso_payload( $payload );
	if ( is_wp_error( $user ) ) {
		wp_safe_redirect( add_query_arg( 'login', 'sso_failed', snfcc_get_page_url( 'member-login' ) ) );
		exit;
	}

	$site_id = $source && isset( snfcc_get_xciv_network_sites()[ $source ] ) ? $source : 'xcivsocial';
	snfcc_set_xciv_linked_account( $user->ID, $site_id, true, (string) ( $payload['email'] ?? '' ) );

	wp_set_current_user( $user->ID );
	wp_set_auth_cookie( $user->ID, true, is_ssl() );
	do_action( 'wp_login', $user->user_login, $user );

	$redirect = function_exists( 'snfcc_get_login_redirect_url' ) ? snfcc_get_login_redirect_url() : home_url( '/' );
	$requested = isset( $_GET['redirect_to'] ) ? esc_url_raw( wp_unslash( (string) $_GET['redirect_to'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( $requested && wp_validate_redirect( $requested, false ) ) {
		$redirect = $requested;
	}
	/**
	 * Filter post-SSO redirect.
	 *
	 * @param string  $redirect URL.
	 * @param WP_User $user     User.
	 * @param array   $payload  Payload.
	 */
	$redirect = apply_filters( 'snfcc_sso_consume_redirect', $redirect, $user, $payload );

	wp_safe_redirect( $redirect );
	exit;
}
add_action( 'template_redirect', 'snfcc_handle_sso_consume', 1 );
