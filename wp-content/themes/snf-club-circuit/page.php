<?php
/**
 * Default page template.
 *
 * @package SNF_Club_Circuit
 */

get_header();
?>
<main id="main" class="snfcc-content">
	<div class="snfcc-frame">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class(); ?>>
				<h1 class="entry-title snfcc-display"><?php the_title(); ?></h1>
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
