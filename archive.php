<?php
/**
 * Archive template.
 *
 * @package Daugmales_Medus
 */

get_header();

if ( function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( 'archive' ) ) {
	get_footer();
	return;
}
?>

<div class="dm-container dm-layout<?php echo daugmales_show_sidebar() ? ' dm-layout--sidebar' : ''; ?>">
	<main id="primary" class="site-main">

		<?php if ( have_posts() ) : ?>

			<header class="dm-page-header">
				<?php
				the_archive_title( '<h1 class="dm-page-header__title">', '</h1>' );
				the_archive_description( '<div class="dm-page-header__description">', '</div>' );
				?>
			</header>

			<div class="dm-post-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content', get_post_type() );
				endwhile;
				?>
			</div>

			<?php daugmales_pagination(); ?>

		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>

	</main>

	<?php get_sidebar(); ?>
</div>

<?php
get_footer();
