<?php
/**
 * Post card used in blog and archive grids.
 *
 * @package Daugmales_Medus
 */

?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'dm-card' ); ?>>

	<?php daugmales_card_thumbnail(); ?>

	<div class="dm-card__body">
		<?php
		$dm_categories = get_the_category();
		if ( $dm_categories && ! is_page() ) :
			?>
			<a class="dm-card__category" href="<?php echo esc_url( get_category_link( $dm_categories[0] ) ); ?>">
				<?php echo esc_html( $dm_categories[0]->name ); ?>
			</a>
		<?php endif; ?>

		<h2 class="dm-card__title">
			<a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a>
		</h2>

		<div class="dm-card__excerpt">
			<?php the_excerpt(); ?>
		</div>

		<div class="dm-card__footer">
			<?php daugmales_posted_on(); ?>
			<a class="dm-card__more" href="<?php the_permalink(); ?>">
				<?php esc_html_e( 'Read more', 'daugmalesmedus' ); ?>
				<?php echo daugmales_get_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span class="screen-reader-text"><?php the_title(); ?></span>
			</a>
		</div>
	</div>
</article>
