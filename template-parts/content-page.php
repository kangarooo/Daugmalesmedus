<?php
/**
 * Page content.
 *
 * @package Daugmales_Medus
 */

?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'dm-page' ); ?>>

	<?php if ( ! daugmales_is_elementor_page() ) : ?>
		<header class="dm-article__header">
			<h1 class="dm-article__title"><?php the_title(); ?></h1>
		</header>
	<?php endif; ?>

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

	<?php if ( get_edit_post_link() ) : ?>
		<footer class="dm-article__footer">
			<?php daugmales_entry_footer(); ?>
		</footer>
	<?php endif; ?>
</article>
