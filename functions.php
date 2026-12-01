<?php
/**
 * Daugmales Medus functions and definitions.
 *
 * @package Daugmales_Medus
 */

defined( 'ABSPATH' ) || exit;

define( 'DAUGMALES_VERSION', '4.0.0' );
define( 'DAUGMALES_DIR', get_template_directory() );
define( 'DAUGMALES_URI', get_template_directory_uri() );

require_once DAUGMALES_DIR . '/inc/template-functions.php';
require_once DAUGMALES_DIR . '/inc/template-tags.php';
require_once DAUGMALES_DIR . '/inc/banner.php';
require_once DAUGMALES_DIR . '/inc/customizer.php';
require_once DAUGMALES_DIR . '/inc/elementor.php';

/**
 * Theme setup.
 *
 * @return void
 */
function daugmales_setup() {
	load_theme_textdomain( 'daugmalesmedus', DAUGMALES_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor-style.css' );

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 96,
			'width'       => 320,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		)
	);

	register_nav_menus(
		array(
			'primary' => esc_html__( 'Primary menu', 'daugmalesmedus' ),
			'top'     => esc_html__( 'Top bar menu', 'daugmalesmedus' ),
			'footer'  => esc_html__( 'Footer menu', 'daugmalesmedus' ),
		)
	);

	add_image_size( 'daugmales-card', 800, 560, true );
	add_image_size( 'daugmales-hero', 1920, 1080, true );
}
add_action( 'after_setup_theme', 'daugmales_setup' );

/**
 * Set the content width in pixels.
 *
 * @return void
 */
function daugmales_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'daugmales_content_width', 760 );
}
add_action( 'after_setup_theme', 'daugmales_content_width', 0 );

/**
 * Register widget areas.
 *
 * @return void
 */
function daugmales_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'daugmalesmedus' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Shown next to blog posts and archives.', 'daugmalesmedus' ),
			'before_widget' => '<section id="%1$s" class="dm-widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="dm-widget__title">',
			'after_title'   => '</h2>',
		)
	);

	for ( $i = 1; $i <= 3; $i++ ) {
		register_sidebar(
			array(
				/* translators: %d: footer widget area number. */
				'name'          => sprintf( esc_html__( 'Footer column %d', 'daugmalesmedus' ), $i ),
				'id'            => 'footer-' . $i,
				'description'   => esc_html__( 'Widgets shown in the footer.', 'daugmalesmedus' ),
				'before_widget' => '<section id="%1$s" class="dm-widget dm-footer-widget %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h2 class="dm-widget__title">',
				'after_title'   => '</h2>',
			)
		);
	}
}
add_action( 'widgets_init', 'daugmales_widgets_init' );

/**
 * Build the Google Fonts URL.
 *
 * @return string
 */
function daugmales_fonts_url() {
	if ( ! daugmales_option( 'google_fonts' ) ) {
		return '';
	}

	$families = array(
		'Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700',
		'Inter:wght@400;500;600;700',
	);

	$url = 'https://fonts.googleapis.com/css2?';
	foreach ( $families as $family ) {
		$url .= 'family=' . $family . '&';
	}

	$url .= 'display=swap';

	return apply_filters( 'daugmales_fonts_url', $url );
}

/**
 * Preconnect to the Google Fonts hosts.
 *
 * @param array  $urls          Resource hint URLs.
 * @param string $relation_type Relation type.
 * @return array
 */
function daugmales_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' !== $relation_type || ! daugmales_fonts_url() ) {
		return $urls;
	}

	$urls[] = 'https://fonts.googleapis.com';

	$urls[] = array(
		'href'        => 'https://fonts.gstatic.com',
		'crossorigin' => 'anonymous',
	);

	return $urls;
}
add_filter( 'wp_resource_hints', 'daugmales_resource_hints', 10, 2 );

/**
 * Cache-busted asset version.
 *
 * @param string $relative_path Path relative to the theme root.
 * @return string
 */
function daugmales_asset_version( $relative_path ) {
	$file = DAUGMALES_DIR . '/' . ltrim( $relative_path, '/' );

	if ( file_exists( $file ) ) {
		return (string) filemtime( $file );
	}

	return DAUGMALES_VERSION;
}

/**
 * Enqueue front-end styles and scripts.
 *
 * @return void
 */
function daugmales_scripts() {
	wp_enqueue_style( 'daugmales-style', get_stylesheet_uri(), array(), DAUGMALES_VERSION );
	wp_enqueue_style(
		'daugmales-theme',
		DAUGMALES_URI . '/assets/css/theme.css',
		array( 'daugmales-style' ),
		daugmales_asset_version( 'assets/css/theme.css' )
	);

	$fonts = daugmales_fonts_url();
	if ( $fonts ) {
		wp_enqueue_style( 'daugmales-fonts', $fonts, array(), null );
	}

	wp_enqueue_script(
		'daugmales-theme',
		DAUGMALES_URI . '/assets/js/theme.js',
		array(),
		daugmales_asset_version( 'assets/js/theme.js' ),
		true
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'daugmales_scripts' );

/**
 * Add a pingback header when needed.
 *
 * @return void
 */
function daugmales_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'daugmales_pingback_header' );
