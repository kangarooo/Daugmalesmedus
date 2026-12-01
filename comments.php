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
		<h2 class="dm-comments-title">
			<?php
			printf(
				/* translators: %s: comment count. */
				esc_html( _n( '%s komentārs', '%s komentāri', get_comments_number(), 'daugmalesmedus' ) ),
				esc_html( number_format_i18n( get_comments_number() ) )
			);
			?>
		</h2>

		<ol class="dm-comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 40,
				)
			);
			?>
		</ol>

		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php comment_form(); ?>
</div>
