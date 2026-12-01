<?php
/**
 * Search result card.
 *
 * @package Daugmales_Medus
 */

?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'dm-card' ); ?>>

	<?php daugmales_card_thumbnail(); ?>

	<div class="dm-card__body">
		<span class="dm-card__category"><?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ); ?></span>

		<h2 class="dm-card__title">
			<a href="<?php the_permalink(); ?>" rel="bookmark"><?php the_title(); ?></a>
		</h2>

		<div class="dm-card__excerpt"><?php the_excerpt(); ?></div>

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
