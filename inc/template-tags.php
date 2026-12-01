<?php
/**
 * Template tags used across the theme.
 *
 * @package Daugmales_Medus
 */

defined( 'ABSPATH' ) || exit;

/**
 * Site logo, or the site title and tagline.
 *
 * @return void
 */
function daugmales_site_branding() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	?>
	<div class="dm-branding__text">
		<?php if ( is_front_page() && is_home() ) : ?>
			<h1 class="dm-branding__title">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
			</h1>
		<?php else : ?>
			<p class="dm-branding__title">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
			</p>
		<?php endif; ?>

		<?php
		$description = get_bloginfo( 'description', 'display' );
		if ( $description || is_customize_preview() ) :
			?>
			<p class="dm-branding__tagline"><?php echo esc_html( $description ); ?></p>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Fallback menu when no primary menu is assigned.
 *
 * @return void
 */
function daugmales_menu_fallback() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<ul class="dm-menu">
		<li><a href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>"><?php esc_html_e( 'Assign a primary menu', 'daugmalesmedus' ); ?></a></li>
	</ul>
	<?php
}

/**
 * Inline SVG icon.
 *
 * @param string $name Icon name.
 * @return string
 */
function daugmales_get_icon( $name ) {
	$icons = array(
		'phone'     => '<path d="M6.6 10.8a15.5 15.5 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.24 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.6a1 1 0 0 1-.25 1z"/>',
		'mail'      => '<path d="M4 5h16a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1zm8 8.1L5.5 7h13z"/>',
		'pin'       => '<path d="M12 2a7 7 0 0 0-7 7c0 5 7 13 7 13s7-8 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"/>',
		'arrow'     => '<path d="M5 12h13m-5-5 5 5-5 5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>',
		'facebook'  => '<path d="M13.5 22v-8h2.7l.4-3.1h-3.1V8.9c0-.9.25-1.5 1.55-1.5h1.65V4.6A22 22 0 0 0 14.3 4.5c-2.4 0-4 1.45-4 4.1v2.3H7.6V14h2.7v8z"/>',
		'instagram' => '<path d="M12 2.2c3.2 0 3.6 0 4.9.07 1.17.05 1.8.25 2.23.42.56.22.96.48 1.38.9.42.42.68.82.9 1.38.16.42.36 1.06.41 2.23.07 1.27.08 1.65.08 4.85s-.01 3.58-.08 4.85c-.05 1.17-.25 1.8-.42 2.23a3.7 3.7 0 0 1-.9 1.38 3.7 3.7 0 0 1-1.37.9c-.43.16-1.06.36-2.23.41-1.28.07-1.66.08-4.86.08s-3.58-.01-4.85-.08c-1.17-.05-1.8-.25-2.23-.42a3.7 3.7 0 0 1-1.38-.9 3.7 3.7 0 0 1-.9-1.37c-.16-.43-.36-1.06-.41-2.23C2.2 15.6 2.2 15.2 2.2 12s.01-3.58.08-4.85c.05-1.17.25-1.8.42-2.23.22-.56.48-.96.9-1.38a3.7 3.7 0 0 1 1.37-.9c.43-.16 1.06-.36 2.23-.41C8.42 2.2 8.8 2.2 12 2.2m0 1.8c-3.15 0-3.52.01-4.76.07-1.15.05-1.77.24-2.19.4-.55.22-.94.47-1.35.88-.41.41-.66.8-.88 1.35-.16.42-.35 1.04-.4 2.19-.06 1.24-.07 1.61-.07 4.76s.01 3.52.07 4.76c.05 1.15.24 1.77.4 2.19.22.55.47.94.88 1.35.41.41.8.66 1.35.88.42.16 1.04.35 2.19.4 1.24.06 1.61.07 4.76.07s3.52-.01 4.76-.07c1.15-.05 1.77-.24 2.19-.4.55-.22.94-.47 1.35-.88.41-.41.66-.8.88-1.35.16-.42.35-1.04.4-2.19.06-1.24.07-1.61.07-4.76s-.01-3.52-.07-4.76c-.05-1.15-.24-1.77-.4-2.19a3.6 3.6 0 0 0-.88-1.35 3.6 3.6 0 0 0-1.35-.88c-.42-.16-1.04-.35-2.19-.4-1.24-.06-1.61-.07-4.76-.07m0 3.06a4.94 4.94 0 1 1 0 9.88 4.94 4.94 0 0 1 0-9.88m0 1.8a3.14 3.14 0 1 0 0 6.28 3.14 3.14 0 0 0 0-6.28m6.3-2.2a1.15 1.15 0 1 1 0 2.3 1.15 1.15 0 0 1 0-2.3"/>',
		'youtube'   => '<path d="M21.6 7.2a2.5 2.5 0 0 0-1.75-1.77C18.25 5 12 5 12 5s-6.25 0-7.85.43A2.5 2.5 0 0 0 2.4 7.2 26 26 0 0 0 2 12a26 26 0 0 0 .4 4.8 2.5 2.5 0 0 0 1.75 1.77C5.75 19 12 19 12 19s6.25 0 7.85-.43a2.5 2.5 0 0 0 1.75-1.77A26 26 0 0 0 22 12a26 26 0 0 0-.4-4.8zM10 15V9l5.2 3z"/>',
		'x'         => '<path d="M17.5 3h3.1l-6.8 7.8L21.8 21h-6.2l-4.9-6.4L5.1 21H2l7.3-8.3L2.2 3h6.4l4.4 5.8zm-1.1 16.1h1.7L6.9 4.8H5.1z"/>',
		'globe'     => '<path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm6.9 6h-2.6a15.6 15.6 0 0 0-1.2-3.5A8 8 0 0 1 18.9 8zM12 4.2c.7 1 1.3 2.3 1.7 3.8h-3.4c.4-1.5 1-2.8 1.7-3.8zM4.3 14a7.9 7.9 0 0 1 0-4h3a19 19 0 0 0 0 4zm.8 2h2.6c.3 1.3.7 2.5 1.2 3.5A8 8 0 0 1 5.1 16zm2.6-8H5.1a8 8 0 0 1 3.8-3.5A15.6 15.6 0 0 0 7.7 8zM12 19.8c-.7-1-1.3-2.3-1.7-3.8h3.4c-.4 1.5-1 2.8-1.7 3.8zM14.2 14H9.8a17 17 0 0 1 0-4h4.4a17 17 0 0 1 0 4zm.9 5.5c.5-1 .9-2.2 1.2-3.5h2.6a8 8 0 0 1-3.8 3.5zm1.7-5.5a19 19 0 0 0 0-4h3a7.9 7.9 0 0 1 0 4z"/>',
	);

	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}

	$svg = '<svg class="dm-icon dm-icon--' . esc_attr( $name ) . '" width="20" height="20" viewBox="0 0 24 24" aria-hidden="true" focusable="false" fill="currentColor">' . $icons[ $name ] . '</svg>';

	return $svg;
}

/**
 * Social profile links.
 *
 * @param string $class Wrapper class.
 * @return void
 */
function daugmales_social_links( $class = 'dm-social' ) {
	$networks = array(
		'facebook'  => daugmales_option( 'social_facebook' ),
		'instagram' => daugmales_option( 'social_instagram' ),
		'youtube'   => daugmales_option( 'social_youtube' ),
		'x'         => daugmales_option( 'social_x' ),
	);

	$networks = array_filter( $networks );

	if ( ! $networks ) {
		return;
	}

	echo '<ul class="' . esc_attr( $class ) . '">';

	foreach ( $networks as $network => $url ) {
		printf(
			'<li><a href="%1$s" target="_blank" rel="noopener noreferrer" aria-label="%2$s">%3$s</a></li>',
			esc_url( $url ),
			esc_attr( ucfirst( $network ) ),
			daugmales_get_icon( $network ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		);
	}

	echo '</ul>';
}

/**
 * Language switcher for Polylang / WPML (the site's multilingual plugins).
 *
 * @return void
 */
function daugmales_language_switcher() {
	if ( function_exists( 'pll_the_languages' ) ) {
		echo '<ul class="dm-lang">';
		pll_the_languages(
			array(
				'show_flags' => 0,
				'show_names' => 1,
			)
		);
		echo '</ul>';
		return;
	}

	if ( function_exists( 'icl_get_languages' ) ) {
		$languages = icl_get_languages( 'skip_missing=0' );

		if ( empty( $languages ) ) {
			return;
		}

		echo '<ul class="dm-lang">';
		foreach ( $languages as $language ) {
			printf(
				'<li class="%1$s"><a href="%2$s">%3$s</a></li>',
				esc_attr( ! empty( $language['active'] ) ? 'is-active' : '' ),
				esc_url( $language['url'] ),
				esc_html( strtoupper( $language['language_code'] ) )
			);
		}
		echo '</ul>';
	}
}

/**
 * Header call-to-action button.
 *
 * @return void
 */
function daugmales_header_cta() {
	if ( ! daugmales_option( 'header_cta_enable' ) ) {
		return;
	}

	$label = daugmales_option( 'header_cta_label' );
	$url   = daugmales_option( 'header_cta_url' );

	if ( ! $label || ! $url ) {
		return;
	}
	?>
	<a class="dm-btn dm-btn--primary dm-btn--sm dm-header__cta" href="<?php echo esc_url( $url ); ?>">
		<?php echo esc_html( $label ); ?>
		<?php echo daugmales_get_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</a>
	<?php
}

/**
 * Post date + reading time.
 *
 * @return void
 */
function daugmales_posted_on() {
	printf(
		'<time class="dm-meta__date" datetime="%1$s">%2$s</time>',
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() )
	);
}

/**
 * Post meta line (date, categories, comments).
 *
 * @return void
 */
function daugmales_post_meta() {
	echo '<div class="dm-meta">';

	daugmales_posted_on();

	$categories = get_the_category_list( ', ' );
	if ( $categories && ! is_singular() ) {
		echo '<span class="dm-meta__sep" aria-hidden="true">·</span><span class="dm-meta__cats">' . wp_kses_post( $categories ) . '</span>';
	}

	if ( ! is_singular() && ! post_password_required() && ( comments_open() || get_comments_number() ) ) {
		echo '<span class="dm-meta__sep" aria-hidden="true">·</span>';
		comments_popup_link(
			esc_html__( 'No comments', 'daugmalesmedus' ),
			esc_html__( '1 comment', 'daugmalesmedus' ),
			esc_html__( '% comments', 'daugmalesmedus' )
		);
	}

	echo '</div>';
}

/**
 * Card thumbnail with a graceful fallback.
 *
 * @return void
 */
function daugmales_card_thumbnail() {
	if ( post_password_required() || is_attachment() ) {
		return;
	}
	?>
	<a class="dm-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
		<?php
		if ( has_post_thumbnail() ) {
			the_post_thumbnail(
				'daugmales-card',
				array(
					'loading' => 'lazy',
					'alt'     => the_title_attribute( array( 'echo' => false ) ),
				)
			);
		} else {
			echo '<span class="dm-card__placeholder" aria-hidden="true"></span>';
		}
		?>
	</a>
	<?php
}

/**
 * Archive / blog pagination.
 *
 * @return void
 */
function daugmales_pagination() {
	the_posts_pagination(
		array(
			'mid_size'           => 1,
			'prev_text'          => esc_html__( 'Previous', 'daugmalesmedus' ),
			'next_text'          => esc_html__( 'Next', 'daugmalesmedus' ),
			'screen_reader_text' => esc_html__( 'Posts navigation', 'daugmalesmedus' ),
		)
	);
}

/**
 * Post thumbnail on single views.
 *
 * @return void
 */
function daugmales_single_thumbnail() {
	if ( ! has_post_thumbnail() || post_password_required() ) {
		return;
	}
	?>
	<figure class="dm-article__media">
		<?php
		the_post_thumbnail(
			'daugmales-hero',
			array(
				'loading' => 'eager',
				'alt'     => the_title_attribute( array( 'echo' => false ) ),
			)
		);
		?>
	</figure>
	<?php
}

/**
 * Entry footer with tags and edit link.
 *
 * @return void
 */
function daugmales_entry_footer() {
	$tags = get_the_tag_list( '', ', ' );

	if ( $tags ) {
		echo '<div class="dm-tags">' . wp_kses_post( $tags ) . '</div>';
	}

	edit_post_link(
		esc_html__( 'Edit', 'daugmalesmedus' ),
		'<span class="dm-edit-link">',
		'</span>'
	);
}
