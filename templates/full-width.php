<?php
/**
 * Template Name: Full Width
 * Template Post Type: page, post
 *
 * @package Daugmales_Medus
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<main id="primary" class="site-main dm-full-width">
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'dm-page dm-page--full' ); ?>>
			<div class="dm-entry__content">
				<?php
				the_content();

				wp_link_pages(
					array(
						'before' => '<div class="dm-page-links">' . esc_html__( 'Pages:', 'daugmalesmedus' ),
						'after'  => '</div>',
					)
				);
				?>
			</div>
		</article>
	</main>
	<?php
endwhile;

get_footer();
