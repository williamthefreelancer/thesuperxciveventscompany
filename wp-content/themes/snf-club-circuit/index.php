<?php
/**
 * Main fallback template.
 *
 * @package SNF_Club_Circuit
 */

get_header();
?>
<main id="main" class="snfcc-content">
	<div class="snfcc-frame">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : ?>
				<?php the_post(); ?>
				<article <?php post_class(); ?> style="margin-bottom:2rem;">
					<h2 class="entry-title snfcc-display">
						<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
					</h2>
					<div class="entry-content">
						<?php the_excerpt(); ?>
					</div>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<h1 class="entry-title snfcc-display"><?php esc_html_e( 'Nothing found', 'snf-club-circuit' ); ?></h1>
			<p class="entry-content"><?php esc_html_e( 'No posts match this request.', 'snf-club-circuit' ); ?></p>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
