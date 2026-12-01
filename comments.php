<?php
/**
 * Comments template.
 *
 * @package Daugmales_Medus
 */

if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="dm-comments">

	<?php if ( have_comments() ) : ?>
		<h2 class="dm-comments__title">
			<?php
			$dm_count = get_comments_number();
			printf(
				/* translators: %s: comment count. */
				esc_html( _n( '%s comment', '%s comments', $dm_count, 'daugmalesmedus' ) ),
				esc_html( number_format_i18n( $dm_count ) )
			);
			?>
		</h2>

		<ol class="dm-comments__list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 52,
				)
			);
			?>
		</ol>

		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
		<p class="dm-comments__closed"><?php esc_html_e( 'Comments are closed.', 'daugmalesmedus' ); ?></p>
	<?php endif; ?>

	<?php comment_form(); ?>

</div>
