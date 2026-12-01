<?php
/**
 * Theme helpers, defaults and dynamic styles.
 *
 * @package Daugmales_Medus
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default values for every theme option.
 *
 * @return array
 */
function daugmales_get_defaults() {
	return array(
		'accent_color'       => '#e0952b',
		'accent_dark_color'  => '#b9741a',
		'background_color'   => '#fffaf1',
		'text_color'         => '#241507',
		'container_width'    => 1200,
		'radius'             => 18,
		'google_fonts'       => true,
		'sticky_header'      => true,
		'topbar_enable'      => true,
		'header_banner'      => true,
		'topbar_text'        => 'Daugmales Jāņa Bišu medus · Latvija',
		'phone'              => '',
		'email'              => '',
		'header_cta_enable'  => true,
		'header_cta_label'   => 'Veikali',
		'header_cta_url'     => '/veikali/',
		'blog_sidebar'       => false,
		'excerpt_length'     => 24,
		'footer_text'        => '',
		'footer_copyright'   => '© {year} Daugmales Jāņa Bišu Medus',
		'social_facebook'    => '',
		'social_instagram'   => '',
		'social_youtube'     => '',
		'social_x'           => '',
	);
}

/**
 * Read a theme option with its default.
 *
 * @param string $key Option key without the `daugmales_` prefix.
 * @return mixed
 */
function daugmales_option( $key ) {
	$defaults = daugmales_get_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';

	return get_theme_mod( 'daugmales_' . $key, $default );
}

/**
 * Pick a readable text colour for a background colour.
 *
 * @param string $hex Background colour.
 * @return string
 */
function daugmales_contrast_color( $hex ) {
	$hex = sanitize_hex_color( $hex );

	if ( ! $hex ) {
		return '#241507';
	}

	$hex = ltrim( $hex, '#' );

	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}

	$red   = hexdec( substr( $hex, 0, 2 ) );
	$green = hexdec( substr( $hex, 2, 2 ) );
	$blue  = hexdec( substr( $hex, 4, 2 ) );

	$luminance = ( 0.299 * $red + 0.587 * $green + 0.114 * $blue ) / 255;

	return $luminance > 0.62 ? '#241507' : '#fffaf1';
}

/**
 * Output the Customizer choices as CSS custom properties.
 *
 * @return void
 */
function daugmales_customizer_css() {
	$accent      = sanitize_hex_color( daugmales_option( 'accent_color' ) );
	$accent_dark = sanitize_hex_color( daugmales_option( 'accent_dark_color' ) );
	$background  = sanitize_hex_color( daugmales_option( 'background_color' ) );
	$text        = sanitize_hex_color( daugmales_option( 'text_color' ) );
	$width       = absint( daugmales_option( 'container_width' ) );
	$radius      = absint( daugmales_option( 'radius' ) );

	$vars = array();

	if ( $accent ) {
		$vars[] = '--dm-accent:' . $accent;
		$vars[] = '--dm-accent-contrast:' . daugmales_contrast_color( $accent );
	}

	if ( $accent_dark ) {
		$vars[] = '--dm-accent-dark:' . $accent_dark;
	}

	if ( $background ) {
		$vars[] = '--dm-bg:' . $background;
	}

	if ( $text ) {
		$vars[] = '--dm-ink:' . $text;
	}

	if ( $width >= 960 && $width <= 1920 ) {
		$vars[] = '--dm-container:' . $width . 'px';
	}

	if ( $radius >= 0 && $radius <= 40 ) {
		$vars[] = '--dm-radius:' . $radius . 'px';
	}

	if ( ! $vars ) {
		return;
	}

	wp_add_inline_style( 'daugmales-theme', ':root{' . implode( ';', $vars ) . '}' );
}
add_action( 'wp_enqueue_scripts', 'daugmales_customizer_css', 20 );

/**
 * Extra body classes.
 *
 * @param array $classes Existing classes.
 * @return array
 */
function daugmales_body_classes( $classes ) {
	if ( daugmales_option( 'sticky_header' ) ) {
		$classes[] = 'dm-has-sticky-header';
	}

	if ( is_singular() && has_post_thumbnail() ) {
		$classes[] = 'dm-has-post-thumbnail';
	}

	if ( function_exists( 'elementor_theme_do_location' ) ) {
		$classes[] = 'dm-elementor-active';
	}

	return $classes;
}
add_filter( 'body_class', 'daugmales_body_classes' );

/**
 * Blog excerpt length.
 *
 * @param int $length Default length.
 * @return int
 */
function daugmales_excerpt_length( $length ) {
	if ( is_admin() ) {
		return $length;
	}

	$custom = absint( daugmales_option( 'excerpt_length' ) );

	return $custom > 0 ? $custom : $length;
}
add_filter( 'excerpt_length', 'daugmales_excerpt_length' );

/**
 * Blog excerpt "read more" string.
 *
 * @param string $more Default string.
 * @return string
 */
function daugmales_excerpt_more( $more ) {
	if ( is_admin() ) {
		return $more;
	}

	return '&hellip;';
}
add_filter( 'excerpt_more', 'daugmales_excerpt_more' );

/**
 * Whether a post was built with Elementor.
 *
 * @param int $post_id Optional post ID.
 * @return bool
 */
function daugmales_is_elementor_page( $post_id = 0 ) {
	if ( ! did_action( 'elementor/loaded' ) || ! class_exists( '\Elementor\Plugin' ) ) {
		return false;
	}

	$post_id = $post_id ? $post_id : get_the_ID();

	if ( ! $post_id ) {
		return false;
	}

	$document = \Elementor\Plugin::$instance->documents->get( $post_id );

	return $document && $document->is_built_with_elementor();
}

/**
 * Should the blog sidebar be displayed?
 *
 * @return bool
 */
function daugmales_show_sidebar() {
	return (bool) daugmales_option( 'blog_sidebar' ) && is_active_sidebar( 'sidebar-1' );
}
