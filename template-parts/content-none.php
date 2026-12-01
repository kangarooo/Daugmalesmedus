<?php
/**
 * "Nothing found" content.
 *
 * @package Daugmales_Medus
 */

?>
<section class="dm-empty">
	<h2 class="dm-empty__title"><?php esc_html_e( 'Nothing found', 'daugmalesmedus' ); ?></h2>

	<?php if ( is_search() ) : ?>
		<p><?php esc_html_e( 'Sorry, nothing matched your search. Try a different keyword.', 'daugmalesmedus' ); ?></p>
		<?php get_search_form(); ?>
	<?php else : ?>
		<p><?php esc_html_e( 'It looks like nothing was found here.', 'daugmalesmedus' ); ?></p>
		<?php get_search_form(); ?>
	<?php endif; ?>
</section>
