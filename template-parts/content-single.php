<?php
/**
 * Single post content.
 *
 * @package Daugmales_Medus
 */

?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'dm-article' ); ?>>

	<header class="dm-article__header">
		<?php
		$dm_categories = get_the_category();
		if ( $dm_categories ) :
			?>
			<a class="dm-article__category" href="<?php echo esc_url( get_category_link( $dm_categories[0] ) ); ?>">
				<?php echo esc_html( $dm_categories[0]->name ); ?>
			</a>
		<?php endif; ?>

		<h1 class="dm-article__title"><?php the_title(); ?></h1>

		<div class="dm-meta dm-meta--single">
			<?php daugmales_posted_on(); ?>
			<span class="dm-meta__sep" aria-hidden="true">·</span>
			<span class="dm-meta__author"><?php the_author(); ?></span>
		</div>
	</header>

	<?php daugmales_single_thumbnail(); ?>

	<div class="dm-entry__content">
		<?php
		the_content(
			sprintf(
				wp_kses_post(
					/* translators: %s: post title. */
					__( 'Continue reading<span class="screen-reader-text"> "%s"</span>', 'daugmalesmedus' )
				),
				get_the_title()
			)
		);

		wp_link_pages(
			array(
				'before' => '<div class="dm-page-links">' . esc_html__( 'Pages:', 'daugmalesmedus' ),
				'after'  => '</div>',
			)
		);
		?>
	</div>

	<footer class="dm-article__footer">
		<?php daugmales_entry_footer(); ?>
	</footer>
</article>
