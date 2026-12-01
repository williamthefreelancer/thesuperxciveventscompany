<?php
/**
 * Shared inquiry landing — cinematic one-pager for home + club desks.
 *
 * @package SNF_Club_Circuit
 *
 * @var array $args {
 *   @type array  $club Club registry row.
 *   @type bool   $show_club_nav Whether to show sibling club links.
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args = wp_parse_args(
	$args ?? array(),
	array(
		'club'          => null,
		'show_club_nav' => true,
	)
);

$club = is_array( $args['club'] ) ? $args['club'] : null;
if ( ! $club ) {
	$club = array(
		'slug'        => '',
		'title'       => __( 'The Super Ninety Four Events Company', 'snf-club-circuit' ),
		'mark_label'  => __( 'CLUB CIRCUIT', 'snf-club-circuit' ),
		'scope'       => __( 'Invite only', 'snf-club-circuit' ),
		'lede'        => __( 'Private events for highly probable principals.', 'snf-club-circuit' ),
		'about_title' => __( 'About The Super Ninety Four Events Company', 'snf-club-circuit' ),
		'about_body'  => __( 'The Super Ninety Four Events Company powers four reciprocal clubs — one membership standard for road trips, parties, and hospitality across the circuit.', 'snf-club-circuit' ),
		'hero_image'  => snfcc_asset_uri( 'assets/images/inquiry/heroes/city-clubs.jpg' ),
	);
}

$media        = snfcc_inquiry_media();
$checkout_url = snfcc_membership_checkout_url( (string) ( $club['slug'] ?? '' ) );
$portal_url   = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/my-account/' );
$club_title   = (string) $club['title'];
$is_home      = empty( $club['slug'] );
?>
<main id="main" class="snfcc-inquiry">
	<?php
	get_template_part(
		'template-parts/hero',
		null,
		array(
			'eyebrow'             => (string) ( $club['mark_label'] ?? '' ),
			'title'               => $club_title,
			'lede'                => (string) ( $club['lede'] ?? '' ),
			'image'               => (string) ( $club['hero_image'] ?? '' ),
			'image_alt'           => $club_title,
			'cta_label'           => __( 'Place membership hold', 'snf-club-circuit' ),
			'cta_url'             => $checkout_url . '#snfcc-hold-form',
			'cta_secondary_label' => is_user_logged_in() ? __( 'Portal', 'snf-club-circuit' ) : __( 'Member Login', 'snf-club-circuit' ),
			'cta_secondary_url'   => is_user_logged_in() ? $portal_url : snfcc_get_page_url( 'member-login' ),
		)
	);
	?>

	<section id="invitation" class="snfcc-section snfcc-inquiry__path">
		<div class="snfcc-frame">
			<div class="snfcc-section__head snfcc-section__head--wide">
				<p class="snfcc-section__eyebrow"><?php esc_html_e( 'Invitation', 'snf-club-circuit' ); ?></p>
				<h2 class="snfcc-section__title snfcc-display"><?php esc_html_e( 'You are invited', 'snf-club-circuit' ); ?></h2>
				<p class="snfcc-section__lede">
					<?php esc_html_e( 'A multi-week immerse lifestyle event in Harris–Houston–Harrisburg, NC — invite-only for principals who love road trips, parties, and hospitality.', 'snf-club-circuit' ); ?>
				</p>
			</div>

			<ol class="snfcc-path">
				<li class="snfcc-path__item">
					<span class="snfcc-path__index" aria-hidden="true">01</span>
					<div>
						<h3 class="snfcc-path__title"><?php esc_html_e( 'Attend the route', 'snf-club-circuit' ); ?></h3>
						<p class="snfcc-path__copy"><?php esc_html_e( 'Experience The Township Backways Route and feel the circuit in person.', 'snf-club-circuit' ); ?></p>
					</div>
				</li>
				<li class="snfcc-path__item">
					<span class="snfcc-path__index" aria-hidden="true">02</span>
					<div>
						<h3 class="snfcc-path__title"><?php esc_html_e( 'Inquire by name', 'snf-club-circuit' ); ?></h3>
						<p class="snfcc-path__copy"><?php esc_html_e( 'Share your name and phone. We call or video to review membership fit.', 'snf-club-circuit' ); ?></p>
					</div>
				</li>
				<li class="snfcc-path__item">
					<span class="snfcc-path__index" aria-hidden="true">03</span>
					<div>
						<h3 class="snfcc-path__title"><?php esc_html_e( 'Hold your card', 'snf-club-circuit' ); ?></h3>
						<p class="snfcc-path__copy"><?php esc_html_e( 'Card on file — not charged — until approval. Review takes at least two weeks. Twenty-five spots.', 'snf-club-circuit' ); ?></p>
					</div>
				</li>
			</ol>

			<p class="snfcc-inquiry__path-cta">
				<a class="snfcc-btn snfcc-btn--solid" href="<?php echo esc_url( $checkout_url ); ?>">
					<?php esc_html_e( 'Start 3-step hold', 'snf-club-circuit' ); ?>
				</a>
			</p>
		</div>
	</section>

	<section class="snfcc-feature-image" aria-label="<?php esc_attr_e( 'Immersion', 'snf-club-circuit' ); ?>">
		<img
			src="<?php echo esc_url( $media['feature'] ); ?>"
			alt=""
			width="1920"
			height="1080"
			loading="lazy"
			decoding="async"
		>
		<div class="snfcc-feature-image__caption snfcc-frame">
			<p class="snfcc-feature-image__eyebrow"><?php esc_html_e( 'Immersion', 'snf-club-circuit' ); ?></p>
			<p class="snfcc-feature-image__copy">
				<?php
				echo $is_home
					? esc_html__( 'Four reciprocal desks. One membership standard across the SUPER NINETY FOUR circuit.', 'snf-club-circuit' )
					: esc_html( (string) ( $club['about_body'] ?? '' ) );
				?>
			</p>
		</div>
	</section>

	<?php if ( ! empty( $args['show_club_nav'] ) ) : ?>
		<section id="circuit" class="snfcc-section snfcc-inquiry__circuit">
			<div class="snfcc-frame">
				<div class="snfcc-section__head">
					<p class="snfcc-section__eyebrow"><?php esc_html_e( 'The circuit', 'snf-club-circuit' ); ?></p>
					<h2 class="snfcc-section__title snfcc-display"><?php esc_html_e( 'Choose your reciprocal desk', 'snf-club-circuit' ); ?></h2>
					<p class="snfcc-section__lede">
						<?php esc_html_e( 'Four desks. One hold. Affluent principals only.', 'snf-club-circuit' ); ?>
					</p>
				</div>
			</div>

			<div class="snfcc-club-list" role="list">
				<?php foreach ( snfcc_get_clubs_ordered() as $item ) : ?>
					<?php
					$is_current = ! empty( $club['slug'] ) && $club['slug'] === $item['slug'];
					$url        = snfcc_get_page_url( $item['slug'] );
					?>
					<article class="snfcc-club-row<?php echo $is_current ? ' is-current' : ''; ?>" role="listitem">
						<a class="snfcc-club-row__link" href="<?php echo esc_url( $url ); ?>">
							<div class="snfcc-club-row__media">
								<img
									src="<?php echo esc_url( (string) $item['hero_image'] ); ?>"
									alt=""
									loading="lazy"
									decoding="async"
								>
							</div>
							<div class="snfcc-club-row__body">
								<p class="snfcc-club-row__mark"><?php echo esc_html( (string) $item['mark_label'] ); ?></p>
								<h3 class="snfcc-club-row__title snfcc-display"><?php echo esc_html( (string) $item['title'] ); ?></h3>
								<p class="snfcc-club-row__scope"><?php echo esc_html( (string) $item['scope'] ); ?></p>
								<p class="snfcc-club-row__lede"><?php echo esc_html( (string) $item['lede'] ); ?></p>
								<span class="snfcc-club-row__cta"><?php esc_html_e( 'Open desk', 'snf-club-circuit' ); ?></span>
							</div>
						</a>
					</article>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>

	<section id="hold" class="snfcc-section snfcc-inquiry__cta">
		<div class="snfcc-frame snfcc-inquiry__cta-inner">
			<div class="snfcc-section__head">
				<p class="snfcc-section__eyebrow"><?php esc_html_e( 'Membership hold', 'snf-club-circuit' ); ?></p>
				<h2 class="snfcc-section__title snfcc-display"><?php esc_html_e( 'Place your hold', 'snf-club-circuit' ); ?></h2>
				<p class="snfcc-section__lede">
					<?php esc_html_e( 'Three steps: identity, interests, billing. Card held for review — charged only if approved.', 'snf-club-circuit' ); ?>
				</p>
			</div>
			<div class="snfcc-inquiry__cta-actions">
				<a id="snfcc-hold-form" class="snfcc-btn snfcc-btn--solid" href="<?php echo esc_url( $checkout_url ); ?>">
					<?php
					printf(
						/* translators: %s: club name */
						esc_html__( 'Hold for %s', 'snf-club-circuit' ),
						esc_html( $club_title )
					);
					?>
				</a>
				<a class="snfcc-btn" href="tel:9804619980">980-461-9980</a>
			</div>
		</div>
	</section>
</main>
