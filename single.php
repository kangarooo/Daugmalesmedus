<?php
/**
 * Single post template.
 *
 * @package Daugmales_Medus
 */

get_header();

if ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'single' ) ) {
	get_footer();
	return;
}
?>

<?php
while ( have_posts() ) :
	the_post();

	if ( daugmales_is_elementor_page() ) {
		the_content();
	} else {
		?>
		<div class="dm-container dm-layout<?php echo daugmales_show_sidebar() ? ' dm-layout--sidebar' : ''; ?>">
			<main id="primary" class="site-main">
				<?php
				get_template_part( 'template-parts/content', 'single' );

				the_post_navigation(
					array(
						'prev_text' => '<span class="dm-nav-label">' . esc_html__( 'Previous post', 'daugmalesmedus' ) . '</span><span class="dm-nav-title">%title</span>',
						'next_text' => '<span class="dm-nav-label">' . esc_html__( 'Next post', 'daugmalesmedus' ) . '</span><span class="dm-nav-title">%title</span>',
						'class'     => 'dm-post-navigation',
					)
				);

				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
				?>
			</main>

			<?php get_sidebar(); ?>
		</div>
		<?php
	}
endwhile;

get_footer();
