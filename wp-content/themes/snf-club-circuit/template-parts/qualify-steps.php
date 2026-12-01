<?php
/**
 * Qualification funnel steps.
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$steps = function_exists( 'snfcc_qualification_steps' ) ? snfcc_qualification_steps() : array();
if ( empty( $steps ) ) {
	return;
}
?>
<ol class="snfcc-qualify-steps">
	<?php foreach ( $steps as $index => $step ) : ?>
		<li class="snfcc-qualify-steps__item">
			<span class="snfcc-qualify-steps__index" aria-hidden="true"><?php echo esc_html( (string) ( $index + 1 ) ); ?></span>
			<div class="snfcc-qualify-steps__copy">
				<h3 class="snfcc-qualify-steps__title snfcc-display"><?php echo esc_html( (string) ( $step['title'] ?? '' ) ); ?></h3>
				<p class="snfcc-qualify-steps__body"><?php echo esc_html( (string) ( $step['body'] ?? '' ) ); ?></p>
				<?php if ( ! empty( $step['cta_url'] ) && ! empty( $step['cta_label'] ) ) : ?>
					<p class="snfcc-qualify-steps__actions">
						<a class="snfcc-btn snfcc-btn--solid" href="<?php echo esc_url( (string) $step['cta_url'] ); ?>" target="_blank" rel="noopener noreferrer">
							<?php echo esc_html( (string) $step['cta_label'] ); ?>
						</a>
					</p>
				<?php endif; ?>
			</div>
		</li>
	<?php endforeach; ?>
</ol>
