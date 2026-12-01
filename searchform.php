<?php
/**
 * Search form.
 *
 * @package Daugmales_Medus
 */

$dm_search_id = wp_unique_id( 'search-form-' );
?>
<form role="search" method="get" class="dm-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $dm_search_id ); ?>"><?php esc_html_e( 'Search for:', 'daugmalesmedus' ); ?></label>

	<input
		id="<?php echo esc_attr( $dm_search_id ); ?>"
		type="search"
		class="dm-search-form__field"
		name="s"
		value="<?php echo esc_attr( get_search_query() ); ?>"
		placeholder="<?php esc_attr_e( 'Search…', 'daugmalesmedus' ); ?>"
	>

	<button type="submit" class="dm-btn dm-btn--primary dm-search-form__submit">
		<?php esc_html_e( 'Search', 'daugmalesmedus' ); ?>
	</button>
</form>
