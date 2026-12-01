<?php
/**
 * Shop archive — Meetup-inspired discovery layout within SNF tokens.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package SNF_Club_Circuit
 * @version 8.6.0
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

do_action( 'woocommerce_before_main_content' );

$user_id    = get_current_user_id();
$user       = $user_id ? get_userdata( $user_id ) : null;
$club       = $user_id && function_exists( 'snfcc_get_user_home_club' ) ? snfcc_get_user_home_club( $user_id ) : null;
$account    = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/my-account/' );
$cart_url   = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' );
$search_q   = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
?>

<section class="snfcc-shop" data-snfcc-shop>
	<header class="snfcc-shop__intro">
		<p class="snfcc-wc-eyebrow"><?php esc_html_e( 'Membership store', 'snf-club-circuit' ); ?></p>
		<h1 class="snfcc-display snfcc-wc-title">
			<?php woocommerce_page_title(); ?>
		</h1>
		<p class="snfcc-shop__lede">
			<?php esc_html_e( 'Reciprocal circuit access and club membership products.', 'snf-club-circuit' ); ?>
		</p>
	</header>

	<div class="snfcc-shop__layout">
		<aside class="snfcc-shop__rail" aria-label="<?php esc_attr_e( 'Your circuit', 'snf-club-circuit' ); ?>">
			<?php if ( $user instanceof WP_User ) : ?>
				<div class="snfcc-shop-rail-card">
					<p class="snfcc-shop-rail-card__name"><?php echo esc_html( $user->display_name ); ?></p>
					<?php if ( $club ) : ?>
						<p class="snfcc-shop-rail-card__meta"><?php echo esc_html( $club['title'] ); ?></p>
					<?php else : ?>
						<p class="snfcc-shop-rail-card__meta"><?php esc_html_e( 'Circuit member', 'snf-club-circuit' ); ?></p>
					<?php endif; ?>
					<p class="snfcc-shop-rail-card__actions">
						<a class="snfcc-btn" href="<?php echo esc_url( $account ); ?>"><?php esc_html_e( 'My account', 'snf-club-circuit' ); ?></a>
						<a class="snfcc-btn" href="<?php echo esc_url( $cart_url ); ?>"><?php esc_html_e( 'Cart', 'snf-club-circuit' ); ?></a>
					</p>
				</div>
			<?php else : ?>
				<div class="snfcc-shop-rail-card">
					<p class="snfcc-shop-rail-card__name"><?php esc_html_e( 'Join the circuit', 'snf-club-circuit' ); ?></p>
					<p class="snfcc-shop-rail-card__meta"><?php esc_html_e( 'Shop memberships, then enter with club credentials.', 'snf-club-circuit' ); ?></p>
					<p class="snfcc-shop-rail-card__actions">
						<a class="snfcc-btn snfcc-btn--solid" href="<?php echo esc_url( $account ); ?>"><?php esc_html_e( 'Member login', 'snf-club-circuit' ); ?></a>
					</p>
				</div>
			<?php endif; ?>

			<div class="snfcc-shop-rail-card snfcc-shop-rail-card--soft">
				<p class="snfcc-wc-eyebrow"><?php esc_html_e( 'Going / saved', 'snf-club-circuit' ); ?></p>
				<p class="snfcc-shop-rail-card__meta"><?php esc_html_e( 'Event RSVPs live on XCIV Social after you qualify.', 'snf-club-circuit' ); ?></p>
				<p class="snfcc-shop-rail-card__actions">
					<a class="snfcc-btn" href="https://www.xcivsocial.com/events/" target="_blank" rel="noopener noreferrer">
						<?php esc_html_e( 'Find events', 'snf-club-circuit' ); ?>
					</a>
				</p>
			</div>
		</aside>

		<div class="snfcc-shop__main">
			<form class="snfcc-shop__search" role="search" method="get" action="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">
				<label class="snfcc-shop__search-field">
					<span class="screen-reader-text"><?php esc_html_e( 'Search products', 'snf-club-circuit' ); ?></span>
					<input
						type="search"
						name="s"
						value="<?php echo esc_attr( $search_q ); ?>"
						placeholder="<?php esc_attr_e( 'Search memberships…', 'snf-club-circuit' ); ?>"
					>
				</label>
				<input type="hidden" name="post_type" value="product">
				<button type="submit" class="snfcc-btn snfcc-btn--solid"><?php esc_html_e( 'Search', 'snf-club-circuit' ); ?></button>
				<div class="snfcc-shop__ordering">
					<?php woocommerce_catalog_ordering(); ?>
				</div>
			</form>

			<?php if ( woocommerce_product_loop() ) : ?>
				<?php
				// Notices only — result count / ordering handled in the search strip.
				woocommerce_output_all_notices();
				?>

				<section class="snfcc-shop-section" aria-labelledby="snfcc-shop-for-you">
					<header class="snfcc-shop-section__head">
						<h2 id="snfcc-shop-for-you" class="snfcc-shop-section__title">
							<?php esc_html_e( 'For you', 'snf-club-circuit' ); ?>
						</h2>
						<p class="snfcc-shop-section__meta"><?php esc_html_e( 'Memberships', 'snf-club-circuit' ); ?></p>
					</header>

					<?php
					woocommerce_product_loop_start();

					if ( wc_get_loop_prop( 'total' ) ) {
						while ( have_posts() ) {
							the_post();
							do_action( 'woocommerce_shop_loop' );
							wc_get_template_part( 'content', 'product' );
						}
					}

					woocommerce_product_loop_end();
					?>
				</section>

				<?php do_action( 'woocommerce_after_shop_loop' ); ?>
			<?php else : ?>
				<?php do_action( 'woocommerce_no_products_found' ); ?>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php
do_action( 'woocommerce_after_main_content' );
do_action( 'woocommerce_sidebar' );
get_footer( 'shop' );
