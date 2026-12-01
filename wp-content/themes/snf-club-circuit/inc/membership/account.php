<?php
/**
 * My Account endpoints, menu, and club portal pages.
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Custom My Account endpoints (slug => label).
 *
 * @return array<string, string>
 */
function snfcc_get_account_endpoints() {
	return array(
		'club-events'       => __( 'Club events', 'snf-club-circuit' ),
		'member-directory'  => __( 'Member directory', 'snf-club-circuit' ),
		'messages'          => __( 'Messages', 'snf-club-circuit' ),
		'xciv-social'       => __( 'XCIV Social', 'snf-club-circuit' ),
		'find-clubs'        => __( 'Find Other Clubs', 'snf-club-circuit' ),
		'billing'           => __( 'Billing', 'snf-club-circuit' ),
		'membership'        => __( 'Membership', 'snf-club-circuit' ),
		'account-settings'  => __( 'Account', 'snf-club-circuit' ),
	);
}

/**
 * Register rewrite endpoints.
 */
function snfcc_register_account_endpoints() {
	foreach ( array_keys( snfcc_get_account_endpoints() ) as $endpoint ) {
		add_rewrite_endpoint( $endpoint, EP_ROOT | EP_PAGES );
	}
}
add_action( 'init', 'snfcc_register_account_endpoints' );

/**
 * Flush rewrites once after endpoint registration.
 */
function snfcc_maybe_flush_account_rewrites() {
	if ( get_option( 'snfcc_account_endpoints_flushed' ) === SNFCC_VERSION ) {
		return;
	}
	flush_rewrite_rules( false );
	update_option( 'snfcc_account_endpoints_flushed', SNFCC_VERSION, false );
	delete_option( 'snfcc_membership_endpoint_flushed' );
}
add_action( 'init', 'snfcc_maybe_flush_account_rewrites', 99 );

/**
 * Query vars for custom endpoints.
 *
 * @param array $vars Query vars.
 * @return array
 */
function snfcc_account_query_vars( $vars ) {
	foreach ( array_keys( snfcc_get_account_endpoints() ) as $endpoint ) {
		$vars[] = $endpoint;
	}
	return $vars;
}
add_filter( 'woocommerce_get_query_vars', 'snfcc_account_query_vars' );

/**
 * Flat WooCommerce account menu (used for URL helpers / fallbacks).
 *
 * @param array $items Menu items.
 * @return array
 */
function snfcc_account_menu_items( $items ) {
	$custom = array(
		'dashboard'         => __( 'Home', 'snf-club-circuit' ),
		'club-events'       => __( 'Events', 'snf-club-circuit' ),
		'member-directory'  => __( 'Members', 'snf-club-circuit' ),
		'messages'          => __( 'Messages', 'snf-club-circuit' ),
		'xciv-social'       => __( 'XCIV Social', 'snf-club-circuit' ),
		'find-clubs'        => __( 'Clubs', 'snf-club-circuit' ),
		'billing'           => __( 'Billing', 'snf-club-circuit' ),
		'edit-account'      => __( 'Profile', 'snf-club-circuit' ),
		'account-settings'  => __( 'Account', 'snf-club-circuit' ),
	);

	$logout = isset( $items['customer-logout'] ) ? array( 'customer-logout' => $items['customer-logout'] ) : array();

	return array_merge( $custom, $logout );
}
add_filter( 'woocommerce_account_menu_items', 'snfcc_account_menu_items' );

/**
 * Nested account navigation for the custom template (flat portal destinations).
 *
 * @return array<int, array<string, mixed>>
 */
function snfcc_get_account_nav_tree() {
	return array(
		array(
			'endpoint' => 'dashboard',
			'label'    => __( 'Home', 'snf-club-circuit' ),
		),
		array(
			'endpoint' => 'club-events',
			'label'    => __( 'Events', 'snf-club-circuit' ),
		),
		array(
			'endpoint' => 'member-directory',
			'label'    => __( 'Members', 'snf-club-circuit' ),
		),
		array(
			'endpoint' => 'messages',
			'label'    => __( 'Messages', 'snf-club-circuit' ),
		),
		array(
			'endpoint' => 'xciv-social',
			'label'    => __( 'XCIV Social', 'snf-club-circuit' ),
		),
		array(
			'endpoint' => 'find-clubs',
			'label'    => __( 'Clubs', 'snf-club-circuit' ),
		),
		array(
			'endpoint' => 'billing',
			'label'    => __( 'Billing', 'snf-club-circuit' ),
		),
		array(
			'endpoint' => 'edit-account',
			'label'    => __( 'Profile', 'snf-club-circuit' ),
		),
		array(
			'endpoint' => 'account-settings',
			'label'    => __( 'Account', 'snf-club-circuit' ),
		),
		array(
			'endpoint' => 'customer-logout',
			'label'    => __( 'Log out', 'woocommerce' ),
		),
	);
}

/**
 * Whether the visitor is on the logged-in My Account portal.
 *
 * @return bool
 */
function snfcc_is_account_portal() {
	return function_exists( 'is_account_page' ) && is_account_page() && is_user_logged_in();
}

/**
 * Title for the current account endpoint (center column header).
 *
 * @return string
 */
function snfcc_get_account_page_title() {
	$labels = array(
		'dashboard'         => __( 'Home', 'snf-club-circuit' ),
		'club-events'       => __( 'Events', 'snf-club-circuit' ),
		'member-directory'  => __( 'Members', 'snf-club-circuit' ),
		'messages'          => __( 'Messages', 'snf-club-circuit' ),
		'xciv-social'       => __( 'XCIV Social', 'snf-club-circuit' ),
		'find-clubs'        => __( 'Clubs', 'snf-club-circuit' ),
		'billing'           => __( 'Billing', 'snf-club-circuit' ),
		'membership'        => __( 'Membership', 'snf-club-circuit' ),
		'orders'            => __( 'Orders', 'snf-club-circuit' ),
		'payment-methods'   => __( 'Payment methods', 'snf-club-circuit' ),
		'edit-address'      => __( 'Addresses', 'snf-club-circuit' ),
		'edit-account'      => __( 'Profile', 'snf-club-circuit' ),
		'account-settings'  => __( 'Account', 'snf-club-circuit' ),
		'customer-logout'   => __( 'Log out', 'woocommerce' ),
	);

	foreach ( $labels as $endpoint => $label ) {
		if ( 'dashboard' === $endpoint ) {
			continue;
		}
		if ( function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url( $endpoint ) ) {
			return $label;
		}
	}

	return $labels['dashboard'];
}

/**
 * Whether an account endpoint (or any of its children) is current.
 *
 * @param array $item Nav item.
 * @return bool
 */
function snfcc_is_account_nav_item_current( $item ) {
	$endpoint = isset( $item['endpoint'] ) ? $item['endpoint'] : '';

	if ( ! empty( $item['children'] ) && is_array( $item['children'] ) ) {
		foreach ( $item['children'] as $child ) {
			if ( snfcc_is_account_nav_item_current( $child ) ) {
				return true;
			}
		}
		return false;
	}

	if ( 'billing' === $endpoint ) {
		foreach ( array( 'billing', 'membership', 'orders', 'payment-methods', 'edit-address' ) as $related ) {
			if ( is_wc_endpoint_url( $related ) ) {
				return true;
			}
		}
		return false;
	}

	if ( function_exists( 'wc_is_current_account_menu_item' ) ) {
		return wc_is_current_account_menu_item( $endpoint );
	}

	return is_wc_endpoint_url( $endpoint );
}

/**
 * Highlight menu item classes for custom endpoints.
 *
 * @param array  $classes Classes.
 * @param string $endpoint Endpoint.
 * @return array
 */
function snfcc_account_menu_item_classes( $classes, $endpoint ) {
	$custom = array_keys( snfcc_get_account_endpoints() );
	if ( in_array( $endpoint, $custom, true ) && is_wc_endpoint_url( $endpoint ) ) {
		$classes[] = 'is-active';
	}
	return $classes;
}
add_filter( 'woocommerce_account_menu_item_classes', 'snfcc_account_menu_item_classes', 10, 2 );

/**
 * Render a custom account endpoint template when present.
 *
 * @param string $endpoint Endpoint slug.
 */
function snfcc_render_account_endpoint( $endpoint ) {
	$template = SNFCC_DIR . '/woocommerce/myaccount/' . $endpoint . '.php';
	if ( file_exists( $template ) ) {
		include $template;
		return;
	}
	echo '<p>' . esc_html__( 'This page is unavailable.', 'snf-club-circuit' ) . '</p>';
}

/**
 * Bind endpoint content callbacks.
 */
function snfcc_register_account_endpoint_content() {
	foreach ( array_keys( snfcc_get_account_endpoints() ) as $endpoint ) {
		add_action(
			'woocommerce_account_' . $endpoint . '_endpoint',
			static function () use ( $endpoint ) {
				snfcc_render_account_endpoint( $endpoint );
			}
		);
	}
}
snfcc_register_account_endpoint_content();

/**
 * Save home club from My Profile (edit-account).
 *
 * @param int $user_id User ID.
 */
function snfcc_save_account_home_club( $user_id ) {
	if ( ! isset( $_POST['snfcc_home_club'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		return;
	}

	$slug = sanitize_title( wp_unslash( $_POST['snfcc_home_club'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
	if ( $slug && snfcc_get_club( $slug ) ) {
		update_user_meta( $user_id, SNFCC_HOME_CLUB, $slug );
		return;
	}

	delete_user_meta( $user_id, SNFCC_HOME_CLUB );
}
add_action( 'woocommerce_save_account_details', 'snfcc_save_account_home_club' );

/**
 * Associate a selected club with the logged-in account from Find Clubs.
 */
function snfcc_handle_select_home_club() {
	if ( ! is_user_logged_in() ) {
		return;
	}

	if ( empty( $_POST['snfcc_action'] ) || 'select_home_club' !== sanitize_key( wp_unslash( $_POST['snfcc_action'] ) ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		return;
	}

	if ( empty( $_POST['snfcc_select_home_club_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['snfcc_select_home_club_nonce'] ) ), 'snfcc_select_home_club' ) ) {
		return;
	}

	$user_id = get_current_user_id();
	$slug    = isset( $_POST['snfcc_home_club'] ) ? sanitize_title( wp_unslash( $_POST['snfcc_home_club'] ) ) : '';
	$status  = ( $slug && snfcc_get_club( $slug ) ) ? 'saved' : 'invalid';

	if ( 'saved' === $status ) {
		update_user_meta( $user_id, SNFCC_HOME_CLUB, $slug );
	}

	$redirect = function_exists( 'wc_get_account_endpoint_url' )
		? wc_get_account_endpoint_url( 'find-clubs' )
		: home_url( '/my-account/find-clubs/' );

	wp_safe_redirect( add_query_arg( 'snfcc_club', $status, $redirect ) );
	exit;
}
add_action( 'template_redirect', 'snfcc_handle_select_home_club' );

/**
 * Hard membership entitlement gate on the portal.
 *
 * Logged-in users without an active membership may only renew / manage billing.
 */
function snfcc_gate_inactive_membership_portal() {
	if ( ! function_exists( 'is_account_page' ) || ! is_account_page() || ! is_user_logged_in() ) {
		return;
	}

	if ( ! function_exists( 'snfcc_user_has_active_membership' ) || snfcc_user_has_active_membership( get_current_user_id() ) ) {
		return;
	}

	$allowed = array( 'billing', 'membership', 'orders', 'payment-methods', 'edit-address', 'customer-logout', 'edit-account', 'account-settings' );
	foreach ( $allowed as $endpoint ) {
		if ( function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url( $endpoint ) ) {
			return;
		}
	}

	// Dashboard / custom social endpoints → send inactive members to billing renew.
	if ( function_exists( 'wc_get_account_endpoint_url' ) ) {
		wp_safe_redirect( add_query_arg( 'snfcc_gate', 'inactive', wc_get_account_endpoint_url( 'billing' ) ) );
		exit;
	}
}
add_action( 'template_redirect', 'snfcc_gate_inactive_membership_portal', 20 );

/**
 * Home club field on My Profile.
 */
function snfcc_account_home_club_field() {
	$user_id = get_current_user_id();
	$current = snfcc_get_user_home_club_slug( $user_id );
	$clubs   = snfcc_get_clubs_ordered();
	?>
	<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide snfcc-wc-home-club">
		<label for="snfcc_home_club"><?php esc_html_e( 'Home club', 'snf-club-circuit' ); ?></label>
		<select class="woocommerce-Input woocommerce-Input--select input-select" name="snfcc_home_club" id="snfcc_home_club">
			<option value=""><?php esc_html_e( 'Select your club', 'snf-club-circuit' ); ?></option>
			<?php foreach ( $clubs as $club ) : ?>
				<option value="<?php echo esc_attr( $club['slug'] ); ?>" <?php selected( $current, $club['slug'] ); ?>>
					<?php echo esc_html( $club['title'] ); ?>
				</option>
			<?php endforeach; ?>
		</select>
	</p>
	<?php
}
add_action( 'woocommerce_edit_account_form', 'snfcc_account_home_club_field' );

/**
 * After saving from Account settings, stay on that endpoint.
 *
 * Runs inside woocommerce_save_account_details before WooCommerce redirects to Profile.
 *
 * @param int $user_id User ID.
 */
function snfcc_redirect_account_settings_save( $user_id ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter.Found
	if ( empty( $_POST['snfcc_account_settings'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
		return;
	}

	if ( 0 !== wc_notice_count( 'error' ) ) {
		return;
	}

	wc_add_notice( __( 'Account details changed successfully.', 'woocommerce' ) );
	wp_safe_redirect( wc_get_account_endpoint_url( 'account-settings' ) );
	exit;
}
add_action( 'woocommerce_save_account_details', 'snfcc_redirect_account_settings_save', 100 );
