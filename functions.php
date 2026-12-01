<?php
/**
 * Daugmales Medus theme functions.
 *
 * The theme deliberately stays small: the original 990 px design is rebuilt
 * with the original artwork, and only the pieces WordPress needs are here.
 *
 * @package Daugmales_Medus
 */

defined( 'ABSPATH' ) || exit;

define( 'DAUGMALES_VERSION', '4.1.0' );
define( 'DAUGMALES_DIR', get_template_directory() );
define( 'DAUGMALES_URI', get_template_directory_uri() );

/**
 * Theme setup.
 *
 * @return void
 */
function daugmales_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	$GLOBALS['content_width'] = 664;
}
add_action( 'after_setup_theme', 'daugmales_setup' );

/**
 * Load the stylesheet.
 *
 * @return void
 */
function daugmales_scripts() {
	wp_enqueue_style( 'daugmales', get_stylesheet_uri(), array(), DAUGMALES_VERSION );
}
add_action( 'wp_enqueue_scripts', 'daugmales_scripts' );

/**
 * Current language code (Polylang / WPML), falling back to Latvian.
 *
 * @return string
 */
function daugmales_current_lang() {
	$lang = 'lv';

	if ( function_exists( 'pll_current_language' ) ) {
		$current = pll_current_language();
		if ( $current ) {
			$lang = $current;
		}
	} elseif ( defined( 'ICL_LANGUAGE_CODE' ) ) {
		$lang = ICL_LANGUAGE_CODE;
	}

	$lang = strtolower( substr( (string) $lang, 0, 2 ) );

	return in_array( $lang, array( 'lv', 'ru', 'en' ), true ) ? $lang : 'lv';
}

/**
 * Home URL for a language.
 *
 * @param string $lang Language code.
 * @return string
 */
function daugmales_lang_url( $lang ) {
	if ( function_exists( 'pll_home_url' ) ) {
		return pll_home_url( $lang );
	}

	return home_url( 'lv' === $lang ? '/' : '/' . $lang . '/' );
}

/**
 * URL of a page by slug, with a sensible fallback.
 *
 * @param string $slug Page slug, empty for the front page.
 * @return string
 */
function daugmales_page_url( $slug ) {
	if ( ! $slug ) {
		return home_url( '/' );
	}

	$page = get_page_by_path( $slug );

	return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

/**
 * Main menu items (also used by the image menu on the left).
 *
 * @return array
 */
function daugmales_menu_items() {
	return apply_filters(
		'daugmales_menu_items',
		array(
			array( 'label' => 'Sākumlapa', 'slug' => '' ),
			array( 'label' => 'Par mums', 'slug' => 'par-mums' ),
			array( 'label' => 'Produkcija', 'slug' => 'produkcija' ),
			array( 'label' => 'Veikali', 'slug' => 'veikali' ),
			array( 'label' => 'Kontakti', 'slug' => 'kontakti' ),
		)
	);
}

/**
 * Image-menu items for the honey jar sidebar.
 *
 * @return array
 */
function daugmales_side_items() {
	return apply_filters(
		'daugmales_side_items',
		array(
			array( 'label' => 'Par mums', 'slug' => 'par-mums', 'image' => 'm2_par_mums' ),
			array( 'label' => 'Produkcija', 'slug' => 'produkcija', 'image' => 'm3_produkcija' ),
			array( 'label' => 'Veikali', 'slug' => 'veikali', 'image' => 'm4_veikali' ),
			array( 'label' => 'Kontakti', 'slug' => 'kontakti', 'image' => 'm5_kontakti' ),
		)
	);
}

/**
 * Heading shown in the honey strip.
 *
 * Matches the old header.php: blog = "ZIŅAS", pages and posts = page title.
 *
 * @return string
 */
function daugmales_header_title() {
	if ( is_home() ) {
		return 'ZIŅAS';
	}

	if ( is_front_page() ) {
		return 'LAIPNI LŪDZAM';
	}

	if ( is_singular() ) {
		$post = get_post();

		if ( $post && $post->post_parent ) {
			return get_the_title( $post->post_parent );
		}

		return get_the_title();
	}

	if ( is_search() ) {
		return 'MEKLĒŠANA';
	}

	if ( is_404() ) {
		return 'LAPA NAV ATRASTA';
	}

	if ( is_archive() ) {
		return wp_strip_all_tags( get_the_archive_title() );
	}

	return get_bloginfo( 'name' );
}

/**
 * Print a language flag link with its hover image.
 *
 * @param string $lang  Language code.
 * @param string $image Image base name, without extension.
 * @param int    $width Image width.
 * @param int    $height Image height.
 * @param string $alt   Alternative text.
 * @return void
 */
function daugmales_flag_link( $lang, $image, $width, $height, $alt ) {
	$base = DAUGMALES_URI . '/images/';

	printf(
		'<a class="dm-flag" href="%1$s" hreflang="%2$s" data-over="%3$s"><img src="%4$s" alt="%5$s" width="%6$d" height="%7$d"></a>',
		esc_url( daugmales_lang_url( $lang ) ),
		esc_attr( $lang ),
		esc_url( $base . $image . '_over.jpg' ),
		esc_url( $base . $image . '.jpg' ),
		esc_attr( $alt ),
		absint( $width ),
		absint( $height )
	);
}

/**
 * Print one image-menu button.
 *
 * @param array $item Item from daugmales_side_items().
 * @return void
 */
function daugmales_side_link( $item ) {
	$lang  = daugmales_current_lang();
	$file  = $item['image'] . '_' . $lang . '.jpg';
	$image = DAUGMALES_DIR . '/images/' . $file;

	if ( ! file_exists( $image ) ) {
		$file = $item['image'] . '_lv.jpg';
	}

	$base = DAUGMALES_URI . '/images/';
	$over = str_replace( '.jpg', '_over.jpg', $file );

	printf(
		'<a class="dm-side-link" href="%1$s" data-over="%2$s"><img src="%3$s" alt="%4$s" width="194" height="43"></a>',
		esc_url( daugmales_page_url( $item['slug'] ) ),
		esc_url( $base . $over ),
		esc_url( $base . $file ),
		esc_attr( $item['label'] )
	);
}

/**
 * Animated banner (HTML5 rebuild of the old Flash header).
 *
 * @return void
 */
function daugmales_banner() {
	$dir  = DAUGMALES_URI . '/assets/banner';
	$name = get_bloginfo( 'name' );
	?>
	<a class="dm-banner" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( $name ); ?>">
		<span class="dm-banner__stage">
			<img class="dm-banner__bg" src="<?php echo esc_url( $dir . '/honeycomb.jpg' ); ?>" alt="" width="559" height="155" fetchpriority="high">

			<span class="dm-banner__plank">
				<picture>
					<source srcset="<?php echo esc_url( $dir . '/sign.webp' ); ?>" type="image/webp">
					<img src="<?php echo esc_url( $dir . '/sign.png' ); ?>" alt="" width="520" height="165">
				</picture>

				<span class="dm-banner__logo">
					<picture>
						<source srcset="<?php echo esc_url( $dir . '/logo.webp' ); ?>" type="image/webp">
						<img src="<?php echo esc_url( $dir . '/logo.png' ); ?>" alt="<?php echo esc_attr( $name ); ?>" width="286" height="99">
					</picture>
				</span>

				<span class="dm-banner__shine" aria-hidden="true"></span>
			</span>

			<span class="dm-banner__bee" aria-hidden="true">
				<picture>
					<source srcset="<?php echo esc_url( $dir . '/bee.webp' ); ?>" type="image/webp">
					<img src="<?php echo esc_url( $dir . '/bee.png' ); ?>" alt="" width="146" height="122">
				</picture>
			</span>
		</span>
	</a>
	<?php
}

/**
 * Register Elementor Pro Theme Builder locations.
 *
 * Elementor templates are optional; without them the theme header, footer,
 * single and archive layouts above are used.
 *
 * @param object $manager Locations manager.
 * @return void
 */
function daugmales_elementor_locations( $manager ) {
	$manager->register_all_core_location();
}
add_action( 'elementor/theme/register_locations', 'daugmales_elementor_locations' );
