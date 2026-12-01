<?php
/**
 * Sidebar.
 *
 * @package Daugmales_Medus
 */

if ( ! daugmales_show_sidebar() ) {
	return;
}
?>

<aside id="secondary" class="dm-sidebar">
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside>
