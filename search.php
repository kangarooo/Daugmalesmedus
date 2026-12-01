<?php
/**
 * Search results.
 *
 * @package Daugmales_Medus
 */

get_header();
?>

<div class="dm-container dm-layout">
	<main id="primary" class="site-main">

		<header class="dm-page-header">
			<h1 class="dm-page-header__title">
				<?php
				printf(
					/* translators: %s: search query. */
					esc_html__( 'Search results for “%s”', 'daugmalesmedus' ),
					'<span>' . get_search_query() . '</span>'
				);
				?>
			</h1>
			<div class="dm-page-header__description"><?php get_search_form(); ?></div>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="dm-post-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content', 'search' );
				endwhile;
				?>
			</div>

			<?php daugmales_pagination(); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>

	</main>
</div>

<?php
get_footer();
