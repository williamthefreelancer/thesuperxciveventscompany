<?php
/**
 * Footer template.
 *
 * @package SNF_Club_Circuit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<footer class="snfcc-footer">
	<div class="snfcc-frame snfcc-footer__grid">
		<div>
			<p class="snfcc-footer__brand"><?php bloginfo( 'name' ); ?></p>
			<p class="snfcc-footer__lede">
				<?php esc_html_e( 'Official club website for membership reciprocal programs across the SUPER NINETY FOUR circuit.', 'snf-club-circuit' ); ?>
			</p>
			<p class="snfcc-footer__lede" style="margin-top:1rem;">
				<a href="tel:9804619980">980-461-9980</a>
			</p>
		</div>
		<nav aria-label="<?php esc_attr_e( 'Footer', 'snf-club-circuit' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'fallback_cb'    => 'snfcc_fallback_primary_menu_list',
					'depth'          => 1,
				)
			);
			?>
		</nav>
	</div>
	<div class="snfcc-frame snfcc-footer__meta">
		&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
		<?php bloginfo( 'name' ); ?>
		&middot;
		<?php esc_html_e( 'A property of SUPR XCIV PLATFORM HOLDINGS LLC', 'snf-club-circuit' ); ?>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
