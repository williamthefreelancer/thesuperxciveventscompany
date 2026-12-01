<?php
/**
 * Membership plans panel — what applicants get.
 *
 * @package SNF_Club_Circuit
 *
 * @var array $args {
 *   @type string $selected Selected plan id.
 *   @type string $context  cart|checkout|landing.
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$args = wp_parse_args(
	$args ?? array(),
	array(
		'selected' => '',
		'context'  => 'cart',
	)
);

$selected = sanitize_title( (string) $args['selected'] );
$plans    = snfcc_membership_plans_ordered();
$annual   = snfcc_format_plan_money( SNFCC_PLAN_ANNUAL_PRICE );
$event    = snfcc_format_plan_money( SNFCC_PLAN_EVENT_PRICE );
?>
<section class="snfcc-plans" aria-label="<?php esc_attr_e( 'Membership plans', 'snf-club-circuit' ); ?>">
	<header class="snfcc-plans__head">
		<p class="snfcc-wc-eyebrow"><?php esc_html_e( 'What you get', 'snf-club-circuit' ); ?></p>
		<h2 class="snfcc-display snfcc-plans__title"><?php esc_html_e( 'Reciprocal program plans', 'snf-club-circuit' ); ?></h2>
		<p class="snfcc-plans__lede">
			<?php
			printf(
				/* translators: 1: annual price, 2: event price */
				esc_html__( 'Each plan is one reciprocal desk. Membership is %1$s per year. Events are %2$s per gathering.', 'snf-club-circuit' ),
				esc_html( $annual ),
				esc_html( $event )
			);
			?>
		</p>
	</header>

	<div class="snfcc-plans__grid">
		<?php foreach ( $plans as $plan ) : ?>
			<?php
			$plan_id    = (string) $plan['id'];
			$is_current = $selected && $selected === $plan_id;
			?>
			<article class="snfcc-plans__card<?php echo $is_current ? ' is-selected' : ''; ?>" <?php echo $is_current ? 'aria-current="true"' : ''; ?>>
				<p class="snfcc-plans__mark"><?php echo esc_html( (string) $plan['short'] ); ?></p>
				<h3 class="snfcc-plans__name snfcc-display"><?php echo esc_html( (string) $plan['label'] ); ?></h3>
				<p class="snfcc-plans__scope"><?php echo esc_html( (string) $plan['scope'] ); ?></p>
				<p class="snfcc-plans__blurb"><?php echo esc_html( (string) $plan['blurb'] ); ?></p>
				<ul class="snfcc-plans__gets">
					<?php foreach ( (array) $plan['gets'] as $line ) : ?>
						<li><?php echo esc_html( (string) $line ); ?></li>
					<?php endforeach; ?>
				</ul>
				<p class="snfcc-plans__pricing">
					<strong><?php echo esc_html( snfcc_format_plan_money( $plan['annual'] ) ); ?></strong>
					<span><?php esc_html_e( '/ year', 'snf-club-circuit' ); ?></span>
					<span class="snfcc-plans__dot" aria-hidden="true">·</span>
					<strong><?php echo esc_html( snfcc_format_plan_money( $plan['event'] ) ); ?></strong>
					<span><?php esc_html_e( '/ event', 'snf-club-circuit' ); ?></span>
				</p>
			</article>
		<?php endforeach; ?>
	</div>
</section>
