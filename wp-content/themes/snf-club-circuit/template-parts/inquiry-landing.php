<?php
/**
 * Shared inquiry landing sections for home + club pages.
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

$media         = snfcc_inquiry_media();
$checkout_url  = snfcc_membership_checkout_url( (string) ( $club['slug'] ?? '' ) );
$portal_url    = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/my-account/' );
$club_title    = (string) $club['title'];
?>
<main id="main" class="snfcc-inquiry">
	<?php
	get_template_part(
		'template-parts/hero',
		null,
		array(
			'eyebrow'              => (string) ( $club['mark_label'] ?? '' ),
			'title'                => $club_title,
			'lede'                 => (string) ( $club['lede'] ?? '' ),
			'image'                => (string) ( $club['hero_image'] ?? '' ),
			'image_alt'            => $club_title,
			'cta_label'            => __( 'Place membership hold', 'snf-club-circuit' ),
			'cta_url'              => $checkout_url . '#snfcc-hold-form',
			'cta_secondary_label'  => is_user_logged_in() ? __( 'Portal', 'snf-club-circuit' ) : __( 'Member Login', 'snf-club-circuit' ),
			'cta_secondary_url'    => is_user_logged_in() ? $portal_url : snfcc_get_page_url( 'member-login' ),
		)
	);
	?>

	<section class="snfcc-section snfcc-inquiry__invite">
		<div class="snfcc-frame">
			<div class="snfcc-section__head">
				<p class="snfcc-section__eyebrow"><?php esc_html_e( 'Invitation', 'snf-club-circuit' ); ?></p>
				<h2 class="snfcc-section__title snfcc-display"><?php esc_html_e( 'You are invited', 'snf-club-circuit' ); ?></h2>
				<p class="snfcc-section__lede">
					<?php esc_html_e( 'You are invited to a multi-week immerse lifestyle event. Come experience Harris–Houston–Harrisburg, NC — invite-only events community for those who have a love for road trips, parties, and hospitality.', 'snf-club-circuit' ); ?>
				</p>
			</div>
			<p class="snfcc-inquiry__hold-note">
				<?php esc_html_e( 'Your card is held — not charged — until membership is approved. Review takes at least two weeks. (Same desk pattern as private clubs that collect card details at application and charge only after acceptance.)', 'snf-club-circuit' ); ?>
			</p>
			<p>
				<a class="snfcc-btn snfcc-btn--solid" href="<?php echo esc_url( $checkout_url ); ?>">
					<?php esc_html_e( 'Start 3-step hold', 'snf-club-circuit' ); ?>
				</a>
			</p>
		</div>
	</section>

	<section class="snfcc-urgency" aria-label="<?php esc_attr_e( 'Limited time', 'snf-club-circuit' ); ?>">
		<div class="snfcc-frame snfcc-urgency__inner">
			<p class="snfcc-urgency__kicker"><?php esc_html_e( 'LIMITED TIME', 'snf-club-circuit' ); ?></p>
			<p class="snfcc-urgency__copy"><?php esc_html_e( 'Only 25 spots, SO ACT NOW', 'snf-club-circuit' ); ?></p>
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
	</section>

	<section class="snfcc-section snfcc-inquiry__about">
		<div class="snfcc-frame">
			<div class="snfcc-section__head">
				<p class="snfcc-section__eyebrow"><?php esc_html_e( 'About', 'snf-club-circuit' ); ?></p>
				<h2 class="snfcc-section__title snfcc-display"><?php echo esc_html( (string) $club['about_title'] ); ?></h2>
				<p class="snfcc-section__lede"><?php echo esc_html( (string) $club['about_body'] ); ?></p>
			</div>
		</div>
	</section>

	<section class="snfcc-image-grid" aria-label="<?php esc_attr_e( 'Circuit imagery', 'snf-club-circuit' ); ?>">
		<div class="snfcc-frame">
			<div class="snfcc-image-grid__row">
				<?php foreach ( $media['grid'] as $index => $src ) : ?>
					<figure class="snfcc-image-grid__item">
						<img
							src="<?php echo esc_url( $src ); ?>"
							alt=""
							width="900"
							height="1100"
							loading="lazy"
							decoding="async"
						>
					</figure>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<?php if ( ! empty( $args['show_club_nav'] ) ) : ?>
		<section class="snfcc-section snfcc-section--grad snfcc-inquiry__clubs">
			<div class="snfcc-frame">
				<div class="snfcc-section__head">
					<p class="snfcc-section__eyebrow"><?php esc_html_e( 'The Super Ninety Four Events Company', 'snf-club-circuit' ); ?></p>
					<h2 class="snfcc-section__title snfcc-display"><?php esc_html_e( 'Choose your reciprocal desk', 'snf-club-circuit' ); ?></h2>
					<p class="snfcc-section__lede">
						<?php esc_html_e( 'Four inquiry pages. One membership hold. Affluent principals only.', 'snf-club-circuit' ); ?>
					</p>
				</div>
				<div class="snfcc-club-list">
					<?php foreach ( snfcc_get_clubs_ordered() as $item ) : ?>
						<?php
						$is_current = ! empty( $club['slug'] ) && $club['slug'] === $item['slug'];
						$url        = snfcc_get_page_url( $item['slug'] );
						?>
						<article class="snfcc-club-card<?php echo $is_current ? ' is-current' : ''; ?>">
							<a class="snfcc-club-card__link" href="<?php echo esc_url( $url ); ?>">
								<div class="snfcc-club-card__media">
									<img src="<?php echo esc_url( (string) $item['hero_image'] ); ?>" alt="" loading="lazy" decoding="async">
								</div>
								<div class="snfcc-club-card__body">
									<p class="snfcc-club-card__mark"><?php echo esc_html( (string) $item['mark_label'] ); ?></p>
									<h3 class="snfcc-club-card__title"><?php echo esc_html( (string) $item['title'] ); ?></h3>
									<p class="snfcc-club-card__scope"><?php echo esc_html( (string) $item['scope'] ); ?></p>
									<p class="snfcc-club-card__lede"><?php echo esc_html( (string) $item['lede'] ); ?></p>
								</div>
							</a>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<section id="snfcc-hold-form" class="snfcc-section snfcc-inquiry__cta">
		<div class="snfcc-frame">
			<div class="snfcc-section__head">
				<p class="snfcc-section__eyebrow"><?php esc_html_e( 'Membership hold', 'snf-club-circuit' ); ?></p>
				<h2 class="snfcc-section__title snfcc-display"><?php esc_html_e( 'Place your hold', 'snf-club-circuit' ); ?></h2>
				<p class="snfcc-section__lede">
					<?php esc_html_e( 'Three steps: identity, interests, billing. Card on file for review — charge only if approved.', 'snf-club-circuit' ); ?>
				</p>
			</div>
			<p>
				<a class="snfcc-btn snfcc-btn--solid" href="<?php echo esc_url( $checkout_url ); ?>">
					<?php
					printf(
						/* translators: %s: club name */
						esc_html__( 'Hold for %s', 'snf-club-circuit' ),
						esc_html( $club_title )
					);
					?>
				</a>
			</p>
		</div>
	</section>
</main>
