<?php
/**
 * Main template. Used for the front page, blog, pages, archives and 404.
 *
 * @package Daugmales_Medus
 */

if ( have_posts() ) :

	while ( have_posts() ) :
		the_post();

		if ( ! is_page() ) :
			?>
			<div class="dm-post-head">
				<?php if ( is_singular() ) : ?>
					<strong><?php the_title(); ?></strong>
				<?php else : ?>
					<a href="<?php the_permalink(); ?>"><strong><?php the_title(); ?></strong></a>
					<span class="dm-date"><?php echo esc_html( get_the_date() ); ?></span>
				<?php endif; ?>
			</div>
			<?php
		endif;
		?>

		<div class="dm-entry">
			<?php
			the_content();

			wp_link_pages(
				array(
					'before' => '<p class="dm-pages">',
					'after'  => '</p>',
				)
			);
			?>
		</div>

		<?php
		if ( is_singular() && ! is_page() && ( comments_open() || get_comments_number() ) ) {
			comments_template();
		}
	endwhile;

	if ( ! is_singular() ) :
		?>
		<div class="dm-pagination">
			<div><?php next_posts_link( '&laquo; Vecāki ieraksti' ); ?></div>
			<div><?php previous_posts_link( 'Jaunāki ieraksti &raquo;' ); ?></div>
		</div>
		<?php
	endif;

else :
	?>
	<p><strong><?php esc_html_e( 'Lapa nav atrasta.', 'daugmalesmedus' ); ?></strong></p>
	<p><?php esc_html_e( 'Meklējamā lapa ir pārvietota vai vairs neeksistē. Pamēģiniet meklēt:', 'daugmalesmedus' ); ?></p>
	<?php get_search_form(); ?>
	<?php
endif;
