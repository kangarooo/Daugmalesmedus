<?php
/**
 * Elementor integration: theme locations, widget category and widgets.
 *
 * @package Daugmales_Medus
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register Elementor Pro Theme Builder locations.
 *
 * Allows "Display conditions" for headers, footers, single and archive
 * templates built in Elementor.
 *
 * @param \ElementorPro\Modules\ThemeBuilder\Classes\Locations_Manager $elementor_theme_manager Manager.
 * @return void
 */
function daugmales_register_elementor_locations( $elementor_theme_manager ) {
	$elementor_theme_manager->register_all_core_location();
}
add_action( 'elementor/theme/register_locations', 'daugmales_register_elementor_locations' );

/**
 * Add the theme's Elementor widget category.
 *
 * @param \Elementor\Elements_Manager $elements_manager Elementor elements manager.
 * @return void
 */
function daugmales_elementor_categories( $elements_manager ) {
	$elements_manager->add_category(
		'daugmales',
		array(
			'title' => esc_html__( 'Daugmales Medus', 'daugmalesmedus' ),
			'icon'  => 'fa fa-home',
		)
	);
}
add_action( 'elementor/elements/categories_registered', 'daugmales_elementor_categories' );

/**
 * Register custom Elementor widgets.
 *
 * @param \Elementor\Widgets_Manager $widgets_manager Widgets manager.
 * @return void
 */
function daugmales_register_elementor_widgets( $widgets_manager ) {
	require_once DAUGMALES_DIR . '/inc/elementor/class-daugmales-hero-widget.php';
	require_once DAUGMALES_DIR . '/inc/elementor/class-daugmales-banner-widget.php';

	$widgets_manager->register( new \Daugmales_Elementor_Hero_Widget() );
	$widgets_manager->register( new \Daugmales_Elementor_Banner_Widget() );
}
add_action( 'elementor/widgets/register', 'daugmales_register_elementor_widgets' );

/**
 * Keep the theme styles inside the Elementor editor preview.
 *
 * Elementor already loads the theme stylesheet on the front end; this makes
 * the custom widgets look right while editing.
 *
 * @return void
 */
function daugmales_elementor_editor_styles() {
	wp_enqueue_style(
		'daugmales-theme',
		DAUGMALES_URI . '/assets/css/theme.css',
		array(),
		daugmales_asset_version( 'assets/css/theme.css' )
	);
}
add_action( 'elementor/editor/after_enqueue_styles', 'daugmales_elementor_editor_styles' );
