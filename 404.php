<?php
/**
 * 404 page.
 *
 * @package Daugmales_Medus
 */

get_header();
?>

<div class="dm-container dm-layout">
	<main id="primary" class="site-main">
		<section class="dm-empty dm-404">
			<p class="dm-404__code" aria-hidden="true">404</p>
			<h1 class="dm-empty__title"><?php esc_html_e( 'Page not found', 'daugmalesmedus' ); ?></h1>
			<p><?php esc_html_e( 'The page you are looking for has moved or no longer exists. Try searching, or go back to the start page.', 'daugmalesmedus' ); ?></p>

			<?php get_search_form(); ?>

			<p>
				<a class="dm-btn dm-btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php esc_html_e( 'Back to the start page', 'daugmalesmedus' ); ?>
				</a>
			</p>
		</section>
	</main>
</div>

<?php
get_footer();
