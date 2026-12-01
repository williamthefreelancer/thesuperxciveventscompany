<?php
/**
 * WooCommerce theme integration.
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Declare WooCommerce support.
 */
function snfcc_woocommerce_setup() {
	add_theme_support( 'woocommerce', array(
		'thumbnail_image_width' => 480,
		'single_image_width'    => 720,
	) );
	// Product gallery zoom/lightbox/slider intentionally omitted for membership storefront.
}
add_action( 'after_setup_theme', 'snfcc_woocommerce_setup' );

/**
 * Keep cart/checkout live — membership applications cannot sit behind Coming Soon.
 */
function snfcc_disable_woocommerce_coming_soon() {
	if ( 'yes' === get_option( 'woocommerce_coming_soon' ) ) {
		update_option( 'woocommerce_coming_soon', 'no' );
	}
}
add_action( 'init', 'snfcc_disable_woocommerce_coming_soon', 5 );

/**
 * Enqueue WooCommerce-specific styles on relevant pages.
 */
function snfcc_enqueue_woocommerce_assets() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	$is_wc = is_woocommerce() || is_cart() || is_checkout() || is_account_page();
	if ( ! $is_wc ) {
		return;
	}

	wp_enqueue_style(
		'snfcc-woocommerce',
		SNFCC_URI . '/assets/css/woocommerce.css',
		array( 'snfcc-main' ),
		SNFCC_VERSION
	);

	if ( function_exists( 'snfcc_is_account_portal' ) && snfcc_is_account_portal() ) {
		wp_enqueue_script(
			'snfcc-portal',
			SNFCC_URI . '/assets/js/portal.js',
			array(),
			SNFCC_VERSION,
			true
		);
	}

	if ( is_checkout() && ! is_wc_endpoint_url() ) {
		wp_enqueue_script(
			'snfcc-checkout',
			SNFCC_URI . '/assets/js/checkout.js',
			array(),
			SNFCC_VERSION,
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'snfcc_enqueue_woocommerce_assets', 20 );

/**
 * Force classic shortcode pages so theme cart/checkout templates are used.
 *
 * WooCommerce Blocks bypass theme PHP templates.
 *
 * @param string $page   Page key: checkout|cart.
 * @param string $flag   Option flag key.
 * @param string $shortcode Shortcode markup.
 */
function snfcc_ensure_classic_wc_page( $page, $flag, $shortcode ) {
	if ( ! function_exists( 'wc_get_page_id' ) ) {
		return;
	}

	$page_id = wc_get_page_id( $page );
	if ( $page_id <= 0 ) {
		return;
	}

	$block_name = 'checkout' === $page ? 'woocommerce/checkout' : 'woocommerce/cart';
	if ( get_option( $flag ) === (string) $page_id ) {
		$content = (string) get_post_field( 'post_content', $page_id );
		if ( $content && false !== strpos( $content, $shortcode ) && ! has_block( $block_name, $page_id ) ) {
			return;
		}
	}

	$post = get_post( $page_id );
	if ( ! $post instanceof WP_Post ) {
		return;
	}

	$needs_shortcode = has_block( $block_name, $post ) || false === strpos( (string) $post->post_content, $shortcode );
	if ( $needs_shortcode ) {
		wp_update_post(
			array(
				'ID'           => $page_id,
				'post_content' => '<!-- wp:shortcode -->' . $shortcode . '<!-- /wp:shortcode -->',
			)
		);
	}

	update_option( $flag, (string) $page_id, false );
}

/**
 * Keep classic shortcode checkout so the multi-step theme template is used.
 */
function snfcc_ensure_classic_checkout_page() {
	snfcc_ensure_classic_wc_page( 'checkout', 'snfcc_classic_checkout_v1', '[woocommerce_checkout]' );
}
add_action( 'init', 'snfcc_ensure_classic_checkout_page', 40 );

/**
 * Keep classic shortcode cart so theme cart.php is used (not Blocks skeleton).
 */
function snfcc_ensure_classic_cart_page() {
	snfcc_ensure_classic_wc_page( 'cart', 'snfcc_classic_cart_v1', '[woocommerce_cart]' );
}
add_action( 'init', 'snfcc_ensure_classic_cart_page', 41 );

/**
 * Shop archive renders its own header/search strip — drop default WC loop chrome.
 */
function snfcc_shop_remove_default_loop_chrome() {
	if ( ! is_shop() && ! is_product_taxonomy() ) {
		return;
	}
	remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
	remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
	remove_action( 'woocommerce_shop_loop_header', 'woocommerce_product_taxonomy_archive_header', 10 );
}
add_action( 'wp', 'snfcc_shop_remove_default_loop_chrome' );

/**
 * Wrap WooCommerce content in theme frame.
 */
function snfcc_woocommerce_wrapper_start() {
	$frame_class = 'snfcc-frame';
	if ( function_exists( 'snfcc_is_account_portal' ) && snfcc_is_account_portal() ) {
		$frame_class .= ' snfcc-frame--portal';
	}
	echo '<main id="main" class="snfcc-content snfcc-woocommerce"><div class="' . esc_attr( $frame_class ) . '">';
}
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
add_action( 'woocommerce_before_main_content', 'snfcc_woocommerce_wrapper_start', 10 );

/**
 * Close WooCommerce content wrapper.
 */
function snfcc_woocommerce_wrapper_end() {
	echo '</div></main>';
}
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
add_action( 'woocommerce_after_main_content', 'snfcc_woocommerce_wrapper_end', 10 );

/**
 * Remove default WooCommerce sidebar for this membership-focused theme.
 */
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

/**
 * Drop storefront breadcrumbs — theme pages use their own titles.
 */
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );

/**
 * Prefer virtual products at checkout: disable shipping by default for membership storefront.
 *
 * @param bool $enabled Whether shipping is enabled.
 * @return bool
 */
function snfcc_disable_shipping_for_membership_store( $enabled ) {
	return false;
}
add_filter( 'wc_shipping_enabled', 'snfcc_disable_shipping_for_membership_store' );

/**
 * Slim checkout fields for the 3-step membership hold.
 *
 * @param array $fields Checkout fields.
 * @return array
 */
function snfcc_membership_hold_checkout_fields( $fields ) {
	$keep_billing = array(
		'billing_first_name',
		'billing_last_name',
		'billing_email',
		'billing_phone',
		'billing_country',
		'billing_address_1',
		'billing_address_2',
		'billing_city',
		'billing_state',
		'billing_postcode',
	);

	if ( isset( $fields['billing'] ) && is_array( $fields['billing'] ) ) {
		foreach ( array_keys( $fields['billing'] ) as $key ) {
			if ( ! in_array( $key, $keep_billing, true ) ) {
				unset( $fields['billing'][ $key ] );
			}
		}

		$fields['billing']['billing_first_name']['label']    = __( 'Your name', 'snf-club-circuit' );
		$fields['billing']['billing_first_name']['priority'] = 10;
		$fields['billing']['billing_first_name']['class']    = array( 'form-row-first' );
		$fields['billing']['billing_last_name']['label']     = __( 'Last name', 'snf-club-circuit' );
		$fields['billing']['billing_last_name']['priority']  = 20;
		$fields['billing']['billing_last_name']['class']     = array( 'form-row-last' );
		$fields['billing']['billing_email']['label']         = __( 'Your email', 'snf-club-circuit' );
		$fields['billing']['billing_email']['priority']      = 30;
		$fields['billing']['billing_email']['class']         = array( 'form-row-wide' );
		$fields['billing']['billing_phone']['label']         = __( 'Your phone', 'snf-club-circuit' );
		$fields['billing']['billing_phone']['required']      = true;
		$fields['billing']['billing_phone']['priority']      = 40;
		$fields['billing']['billing_phone']['class']         = array( 'form-row-wide' );
	}

	unset( $fields['shipping'] );
	unset( $fields['order']['order_comments'] );

	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'snfcc_membership_hold_checkout_fields', 30 );

/**
 * Persist selected plan into the WooCommerce session.
 *
 * @param string $plan_id Plan id.
 */
function snfcc_set_selected_plan( $plan_id ) {
	$plan_id = sanitize_title( (string) $plan_id );
	if ( ! snfcc_get_membership_plan( $plan_id ) || ! function_exists( 'WC' ) || ! WC()->session ) {
		return;
	}
	WC()->session->set( 'snfcc_selected_plan', $plan_id );
}

/**
 * Selected plan id from session, request, or empty.
 *
 * @return string
 */
function snfcc_get_selected_plan_id() {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing, WordPress.Security.NonceVerification.Recommended
	if ( isset( $_POST['snfcc_plan_choice'] ) ) {
		$from_post = sanitize_title( wp_unslash( (string) $_POST['snfcc_plan_choice'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
		if ( snfcc_get_membership_plan( $from_post ) ) {
			return $from_post;
		}
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( isset( $_GET['plan'] ) ) {
		$from_get = sanitize_title( wp_unslash( (string) $_GET['plan'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( snfcc_get_membership_plan( $from_get ) ) {
			return $from_get;
		}
	}
	if ( function_exists( 'WC' ) && WC()->session ) {
		$from_session = sanitize_title( (string) WC()->session->get( 'snfcc_selected_plan', '' ) );
		if ( snfcc_get_membership_plan( $from_session ) ) {
			return $from_session;
		}
	}
	return '';
}

/**
 * Capture plan deep-links / checkout posts into session.
 */
function snfcc_capture_selected_plan() {
	if ( is_admin() || ! function_exists( 'WC' ) ) {
		return;
	}
	$plan_id = snfcc_get_selected_plan_id();
	if ( $plan_id ) {
		snfcc_set_selected_plan( $plan_id );
	}
}
add_action( 'template_redirect', 'snfcc_capture_selected_plan', 15 );

/**
 * Capture plan from checkout AJAX refresh payload.
 *
 * @param string $posted_data Serialized checkout fields.
 */
function snfcc_capture_selected_plan_from_checkout_ajax( $posted_data ) {
	if ( ! is_string( $posted_data ) || $posted_data === '' ) {
		return;
	}
	parse_str( $posted_data, $data );
	if ( empty( $data['snfcc_plan_choice'] ) ) {
		return;
	}
	snfcc_set_selected_plan( (string) $data['snfcc_plan_choice'] );
}
add_action( 'woocommerce_checkout_update_order_review', 'snfcc_capture_selected_plan_from_checkout_ajax', 5 );

/**
 * Price the membership cart line from the selected plan.
 *
 * @param WC_Cart $cart Cart.
 */
function snfcc_apply_plan_price_to_cart( $cart ) {
	if ( is_admin() && ! defined( 'DOING_AJAX' ) ) {
		return;
	}
	if ( ! $cart instanceof WC_Cart ) {
		return;
	}

	$plan_id = snfcc_get_selected_plan_id();
	$amount  = (float) snfcc_plan_annual_amount( $plan_id );
	if ( $amount <= 0 ) {
		return;
	}

	$product_id = absint( get_option( 'snfcc_membership_product_id' ) );
	if ( ! $product_id ) {
		return;
	}

	foreach ( $cart->get_cart() as $item ) {
		if ( empty( $item['data'] ) || ! ( $item['data'] instanceof WC_Product ) ) {
			continue;
		}
		if ( (int) $item['product_id'] !== $product_id ) {
			continue;
		}
		$item['data']->set_price( $amount );
	}
}
add_action( 'woocommerce_before_calculate_totals', 'snfcc_apply_plan_price_to_cart', 20 );

/**
 * Ensure membership product is in cart when opening cart or checkout.
 */
function snfcc_ensure_membership_in_cart() {
	if ( is_admin() || ! function_exists( 'WC' ) || ! WC()->cart ) {
		return;
	}

	if ( ( ! is_checkout() && ! is_cart() ) || is_wc_endpoint_url() ) {
		return;
	}

	$product_id = absint( get_option( 'snfcc_membership_product_id' ) );
	if ( ! $product_id ) {
		return;
	}

	$product = wc_get_product( $product_id );
	if ( ! $product || 'publish' !== $product->get_status() ) {
		// Allow draft product only when explicitly enabled for hold testing.
		if ( ! $product || 'yes' !== get_option( 'snfcc_allow_draft_membership_checkout', 'no' ) ) {
			return;
		}
	}

	foreach ( WC()->cart->get_cart() as $item ) {
		if ( ! empty( $item['product_id'] ) && (int) $item['product_id'] === $product_id ) {
			return;
		}
	}

	WC()->cart->empty_cart();
	WC()->cart->add_to_cart( $product_id, 1 );
}
add_action( 'template_redirect', 'snfcc_ensure_membership_in_cart', 20 );

/**
 * Validate interests + plan / club choice on checkout.
 */
function snfcc_validate_membership_hold_fields() {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- WooCommerce checkout nonce handled upstream.
	$interests = isset( $_POST['snfcc_interests'] ) ? (array) wp_unslash( $_POST['snfcc_interests'] ) : array();
	$interests = array_filter( array_map( 'sanitize_key', $interests ) );
	$allowed   = array_keys( snfcc_interest_options() );
	$interests = array_values( array_intersect( $interests, $allowed ) );

	if ( empty( $interests ) ) {
		wc_add_notice( __( 'Select at least one interest.', 'snf-club-circuit' ), 'error' );
	}

	$plan = isset( $_POST['snfcc_plan_choice'] ) ? sanitize_title( wp_unslash( (string) $_POST['snfcc_plan_choice'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	$club = isset( $_POST['snfcc_club_choice'] ) ? sanitize_title( wp_unslash( (string) $_POST['snfcc_club_choice'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing

	$plan_row = $plan ? snfcc_get_membership_plan( $plan ) : null;
	if ( $plan_row ) {
		$club = (string) ( $plan_row['club_slug'] ?? $club );
	}

	if ( ! $plan_row ) {
		wc_add_notice( __( 'Select a membership plan.', 'snf-club-circuit' ), 'error' );
	}

	if ( ! $club || ! snfcc_get_club( $club ) ) {
		wc_add_notice( __( 'Select a valid reciprocal plan desk.', 'snf-club-circuit' ), 'error' );
	}
}
add_action( 'woocommerce_checkout_process', 'snfcc_validate_membership_hold_fields' );

/**
 * Persist application metadata on the order.
 *
 * @param int $order_id Order ID.
 */
function snfcc_save_membership_hold_meta( $order_id ) {
	$order = wc_get_order( $order_id );
	if ( ! $order instanceof WC_Order ) {
		return;
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Missing
	$interests = isset( $_POST['snfcc_interests'] ) ? (array) wp_unslash( $_POST['snfcc_interests'] ) : array();
	$interests = array_filter( array_map( 'sanitize_key', $interests ) );
	$allowed   = array_keys( snfcc_interest_options() );
	$interests = array_values( array_intersect( $interests, $allowed ) );

	$plan = isset( $_POST['snfcc_plan_choice'] ) ? sanitize_title( wp_unslash( (string) $_POST['snfcc_plan_choice'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	$club = isset( $_POST['snfcc_club_choice'] ) ? sanitize_title( wp_unslash( (string) $_POST['snfcc_club_choice'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing

	$plan_row = $plan ? snfcc_get_membership_plan( $plan ) : null;
	if ( $plan_row ) {
		$club = (string) ( $plan_row['club_slug'] ?? $club );
	} else {
		$plan = '';
	}

	if ( ! snfcc_get_club( $club ) ) {
		$club = '';
	}

	$review_until = time() + ( DAY_IN_SECONDS * 14 );

	$order->update_meta_data( '_snfcc_interests', $interests );
	$order->update_meta_data( '_snfcc_plan_choice', $plan );
	$order->update_meta_data( '_snfcc_club_choice', $club );
	$order->update_meta_data( '_snfcc_membership_hold', 'yes' );
	$order->update_meta_data( '_snfcc_review_until', $review_until );
	$order->add_order_note(
		sprintf(
			/* translators: 1: plan id, 2: club slug, 3: review date */
			__( 'Membership application for plan %1$s (%2$s). Desk review until at least %3$s. Card authorized — charge only after approval.', 'snf-club-circuit' ),
			$plan ? $plan : 'unspecified',
			$club ? $club : 'unspecified',
			gmdate( 'Y-m-d', $review_until )
		)
	);
	$order->save();

	if ( $order->get_user_id() && $club ) {
		update_user_meta( $order->get_user_id(), SNFCC_HOME_CLUB, $club );
		update_user_meta( $order->get_user_id(), SNFCC_MEMBERSHIP_STATUS, 'on_hold' );
		if ( $plan ) {
			update_user_meta( $order->get_user_id(), '_snfcc_plan_choice', $plan );
		}
	}
}
add_action( 'woocommerce_checkout_update_order_meta', 'snfcc_save_membership_hold_meta', 20 );

/**
 * Keep membership applications on-hold for desk review (do not auto-complete).
 *
 * @param string $status   Default status.
 * @param int    $order_id Order ID.
 * @return string
 */
function snfcc_membership_hold_payment_complete_status( $status, $order_id ) {
	$order = wc_get_order( $order_id );
	if ( ! $order instanceof WC_Order ) {
		return $status;
	}
	if ( 'yes' === $order->get_meta( '_snfcc_membership_hold' ) ) {
		return 'on-hold';
	}
	return $status;
}
add_filter( 'woocommerce_payment_complete_order_status', 'snfcc_membership_hold_payment_complete_status', 20, 2 );

/**
 * Stripe / card gateways: authorize only (manual capture) for membership holds.
 *
 * Mirrors private-club application desks that store card details and charge after approval.
 *
 * @param array    $args  PaymentIntent args.
 * @param WC_Order $order Order.
 * @return array
 */
function snfcc_stripe_manual_capture_for_hold( $args, $order = null ) {
	if ( $order instanceof WC_Order && 'yes' === $order->get_meta( '_snfcc_membership_hold' ) ) {
		$args['capture_method'] = 'manual';
		return $args;
	}

	// During intent creation meta may not be saved yet — membership cart = hold.
	if ( function_exists( 'WC' ) && WC()->cart ) {
		foreach ( WC()->cart->get_cart() as $item ) {
			$pid = isset( $item['product_id'] ) ? (int) $item['product_id'] : 0;
			if ( $pid && function_exists( 'snfcc_product_is_membership' ) && snfcc_product_is_membership( $pid ) ) {
				$args['capture_method'] = 'manual';
				break;
			}
		}
	}

	return $args;
}
add_filter( 'wc_stripe_payment_intent_args', 'snfcc_stripe_manual_capture_for_hold', 20, 2 );
add_filter( 'wc_stripe_generate_create_intent_request', 'snfcc_stripe_manual_capture_for_hold', 20, 2 );

/**
 * Force Stripe gateway capture setting off when possible.
 *
 * @param string $value Capture setting.
 * @return string
 */
function snfcc_stripe_force_authorize_only( $value ) {
	if ( is_checkout() || ( defined( 'WOOCOMMERCE_CHECKOUT' ) && WOOCOMMERCE_CHECKOUT ) ) {
		return 'no';
	}
	return $value;
}
add_filter( 'option_woocommerce_stripe_capture', 'snfcc_stripe_force_authorize_only' );
