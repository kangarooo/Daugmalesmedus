<?php
/**
 * Page template.
 *
 * @package Daugmales_Medus
 */

get_header();

if ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'single' ) ) {
	get_footer();
	return;
}

while ( have_posts() ) :
	the_post();

	if ( daugmales_is_elementor_page() ) {
		the_content();
	} else {
		?>
		<div class="dm-container dm-layout<?php echo daugmales_show_sidebar() ? ' dm-layout--sidebar' : ''; ?>">
			<main id="primary" class="site-main">
				<?php get_template_part( 'template-parts/content', 'page' ); ?>
			</main>

			<?php get_sidebar(); ?>
		</div>
		<?php
	}
endwhile;

get_footer();
