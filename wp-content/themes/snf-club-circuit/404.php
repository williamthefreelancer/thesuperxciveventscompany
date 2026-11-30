<?php
/**
 * 404 template.
 *
 * @package SNF_Club_Circuit
 */

get_header();
?>
<main id="main" class="snfcc-content">
	<div class="snfcc-frame">
		<h1 class="entry-title snfcc-display"><?php esc_html_e( 'Page not found', 'snf-club-circuit' ); ?></h1>
		<p class="entry-content">
			<?php esc_html_e( 'That room is closed. Return to the club circuit.', 'snf-club-circuit' ); ?>
		</p>
		<p>
			<a class="snfcc-btn snfcc-btn--solid" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php esc_html_e( 'Back home', 'snf-club-circuit' ); ?>
			</a>
		</p>
	</div>
</main>
<?php
get_footer();
