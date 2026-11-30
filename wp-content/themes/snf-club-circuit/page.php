<?php
/**
 * Default page template.
 *
 * @package SNF_Club_Circuit
 */

get_header();

$is_account = function_exists( 'is_account_page' ) && is_account_page();
$frame_class = 'snfcc-frame';
if ( $is_account && is_user_logged_in() ) {
	$frame_class .= ' snfcc-frame--portal';
}
$content_class = 'snfcc-content';
if ( $is_account ) {
	$content_class .= ' snfcc-woocommerce';
}
?>
<main id="main" class="<?php echo esc_attr( $content_class ); ?>">
	<div class="<?php echo esc_attr( $frame_class ); ?>">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class(); ?>>
				<?php if ( ! $is_account ) : ?>
					<h1 class="entry-title snfcc-display"><?php the_title(); ?></h1>
				<?php endif; ?>
				<div class="entry-content">
					<?php the_content(); ?>
				</div>
			</article>
			<?php
		endwhile;
		?>
	</div>
</main>
<?php
get_footer();
