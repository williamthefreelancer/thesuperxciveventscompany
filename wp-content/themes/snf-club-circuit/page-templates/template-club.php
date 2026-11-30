<?php
/**
 * Template Name: Club Landing
 * Template Post Type: page
 *
 * @package SNF_Club_Circuit
 */

get_header();

$slug = get_post_field( 'post_name', get_queried_object_id() );
$club = snfcc_get_club( $slug );

if ( ! $club ) {
	$club = array(
		'title'       => get_the_title(),
		'lede'        => '',
		'scope'       => '',
		'about_title' => get_the_title(),
		'about_body'  => '',
		'hero_image'  => snfcc_asset_uri( 'assets/images/events/home-hero.webp' ),
		'card_image'  => '',
		'mark_label'  => '',
	);
}
?>
<main id="main">
	<?php
	get_template_part(
		'template-parts/hero',
		null,
		array(
			'eyebrow'   => $club['mark_label'] ?? '',
			'title'     => $club['title'],
			'lede'      => $club['lede'] ?? '',
			'image'     => ! empty( $club['hero_image'] ) ? $club['hero_image'] : ( $club['card_image'] ?? '' ),
			'image_alt' => $club['title'],
			'cta_label' => __( 'Request consideration', 'snf-club-circuit' ),
			'cta_url'   => snfcc_get_page_url( 'inquire' ),
			'compact'   => true,
		)
	);

	get_template_part( 'template-parts/club-detail', null, $club );
	?>
</main>
<?php
get_footer();
