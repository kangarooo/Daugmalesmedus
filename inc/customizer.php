<?php
/**
 * Customizer options.
 *
 * @package Daugmales_Medus
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sanitize a checkbox value.
 *
 * @param mixed $checked Raw value.
 * @return bool
 */
function daugmales_sanitize_checkbox( $checked ) {
	return ( isset( $checked ) && true === (bool) $checked );
}

/**
 * Register Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 * @return void
 */
function daugmales_customize_register( $wp_customize ) {
	$defaults = daugmales_get_defaults();

	$wp_customize->add_panel(
		'daugmales_options',
		array(
			'title'       => esc_html__( 'Daugmales Theme Options', 'daugmalesmedus' ),
			'description' => esc_html__( 'Colours, header, footer and blog settings. Elementor templates can override the header and footer from Appearance → Templates.', 'daugmalesmedus' ),
			'priority'    => 130,
		)
	);

	/* ---------------------------------------------------------------------
	 * Colours
	 * ------------------------------------------------------------------ */
	$wp_customize->add_section(
		'daugmales_colors',
		array(
			'title' => esc_html__( 'Colours', 'daugmalesmedus' ),
			'panel' => 'daugmales_options',
		)
	);

	$colors = array(
		'accent_color'      => esc_html__( 'Accent colour', 'daugmalesmedus' ),
		'accent_dark_color' => esc_html__( 'Accent hover colour', 'daugmalesmedus' ),
		'background_color'  => esc_html__( 'Page background', 'daugmalesmedus' ),
		'text_color'        => esc_html__( 'Text colour', 'daugmalesmedus' ),
	);

	foreach ( $colors as $key => $label ) {
		$wp_customize->add_setting(
			'daugmales_' . $key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => 'sanitize_hex_color',
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				'daugmales_' . $key,
				array(
					'label'   => $label,
					'section' => 'daugmales_colors',
				)
			)
		);
	}

	/* ---------------------------------------------------------------------
	 * Header
	 * ------------------------------------------------------------------ */
	$wp_customize->add_section(
		'daugmales_header',
		array(
			'title' => esc_html__( 'Header', 'daugmalesmedus' ),
			'panel' => 'daugmales_options',
		)
	);

	$header_checkboxes = array(
		'header_banner' => esc_html__( 'Show the animated banner instead of a logo', 'daugmalesmedus' ),
		'sticky_header' => esc_html__( 'Sticky header', 'daugmalesmedus' ),
		'topbar_enable' => esc_html__( 'Show the top bar', 'daugmalesmedus' ),
		'header_cta_enable' => esc_html__( 'Show the header button', 'daugmalesmedus' ),
	);

	foreach ( $header_checkboxes as $key => $label ) {
		$wp_customize->add_setting(
			'daugmales_' . $key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => 'daugmales_sanitize_checkbox',
			)
		);

		$wp_customize->add_control(
			'daugmales_' . $key,
			array(
				'label'   => $label,
				'section' => 'daugmales_header',
				'type'    => 'checkbox',
			)
		);
	}

	$header_fields = array(
		'topbar_text'      => array( 'label' => esc_html__( 'Top bar text', 'daugmalesmedus' ), 'sanitize' => 'sanitize_text_field', 'type' => 'text' ),
		'phone'            => array( 'label' => esc_html__( 'Phone number', 'daugmalesmedus' ), 'sanitize' => 'sanitize_text_field', 'type' => 'text' ),
		'email'            => array( 'label' => esc_html__( 'E-mail address', 'daugmalesmedus' ), 'sanitize' => 'sanitize_email', 'type' => 'email' ),
		'header_cta_label' => array( 'label' => esc_html__( 'Header button label', 'daugmalesmedus' ), 'sanitize' => 'sanitize_text_field', 'type' => 'text' ),
		'header_cta_url'   => array( 'label' => esc_html__( 'Header button URL', 'daugmalesmedus' ), 'sanitize' => 'esc_url_raw', 'type' => 'url' ),
	);

	foreach ( $header_fields as $key => $field ) {
		$wp_customize->add_setting(
			'daugmales_' . $key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => $field['sanitize'],
			)
		);

		$wp_customize->add_control(
			'daugmales_' . $key,
			array(
				'label'   => $field['label'],
				'section' => 'daugmales_header',
				'type'    => $field['type'],
			)
		);
	}

	/* ---------------------------------------------------------------------
	 * Footer
	 * ------------------------------------------------------------------ */
	$wp_customize->add_section(
		'daugmales_footer',
		array(
			'title' => esc_html__( 'Footer & social', 'daugmalesmedus' ),
			'panel' => 'daugmales_options',
		)
	);

	$wp_customize->add_setting(
		'daugmales_footer_text',
		array(
			'default'           => $defaults['footer_text'],
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'daugmales_footer_text',
		array(
			'label'   => esc_html__( 'Footer text', 'daugmalesmedus' ),
			'section' => 'daugmales_footer',
			'type'    => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'daugmales_footer_copyright',
		array(
			'default'           => $defaults['footer_copyright'],
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'daugmales_footer_copyright',
		array(
			'label'       => esc_html__( 'Copyright line', 'daugmalesmedus' ),
			'description' => esc_html__( 'Use {year} for the current year.', 'daugmalesmedus' ),
			'section'     => 'daugmales_footer',
			'type'        => 'text',
		)
	);

	$socials = array(
		'social_facebook'  => esc_html__( 'Facebook URL', 'daugmalesmedus' ),
		'social_instagram' => esc_html__( 'Instagram URL', 'daugmalesmedus' ),
		'social_youtube'   => esc_html__( 'YouTube URL', 'daugmalesmedus' ),
		'social_x'         => esc_html__( 'X (Twitter) URL', 'daugmalesmedus' ),
	);

	foreach ( $socials as $key => $label ) {
		$wp_customize->add_setting(
			'daugmales_' . $key,
			array(
				'default'           => $defaults[ $key ],
				'sanitize_callback' => 'esc_url_raw',
			)
		);

		$wp_customize->add_control(
			'daugmales_' . $key,
			array(
				'label'   => $label,
				'section' => 'daugmales_footer',
				'type'    => 'url',
			)
		);
	}

	/* ---------------------------------------------------------------------
	 * Blog
	 * ------------------------------------------------------------------ */
	$wp_customize->add_section(
		'daugmales_blog',
		array(
			'title' => esc_html__( 'Blog', 'daugmalesmedus' ),
			'panel' => 'daugmales_options',
		)
	);

	$wp_customize->add_setting(
		'daugmales_blog_sidebar',
		array(
			'default'           => $defaults['blog_sidebar'],
			'sanitize_callback' => 'daugmales_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'daugmales_blog_sidebar',
		array(
			'label'   => esc_html__( 'Show the sidebar on the blog', 'daugmalesmedus' ),
			'section' => 'daugmales_blog',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'daugmales_excerpt_length',
		array(
			'default'           => $defaults['excerpt_length'],
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		'daugmales_excerpt_length',
		array(
			'label'       => esc_html__( 'Excerpt length (words)', 'daugmalesmedus' ),
			'section'     => 'daugmales_blog',
			'type'        => 'number',
			'input_attrs' => array(
				'min' => 5,
				'max' => 80,
			),
		)
	);

	/* ---------------------------------------------------------------------
	 * Layout & typography
	 * ------------------------------------------------------------------ */
	$wp_customize->add_section(
		'daugmales_layout',
		array(
			'title' => esc_html__( 'Layout & typography', 'daugmalesmedus' ),
			'panel' => 'daugmales_options',
		)
	);

	$wp_customize->add_setting(
		'daugmales_container_width',
		array(
			'default'           => $defaults['container_width'],
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		'daugmales_container_width',
		array(
			'label'       => esc_html__( 'Content width (px)', 'daugmalesmedus' ),
			'section'     => 'daugmales_layout',
			'type'        => 'number',
			'input_attrs' => array(
				'min' => 960,
				'max' => 1920,
				'step' => 20,
			),
		)
	);

	$wp_customize->add_setting(
		'daugmales_radius',
		array(
			'default'           => $defaults['radius'],
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		'daugmales_radius',
		array(
			'label'       => esc_html__( 'Corner radius (px)', 'daugmalesmedus' ),
			'section'     => 'daugmales_layout',
			'type'        => 'number',
			'input_attrs' => array(
				'min' => 0,
				'max' => 40,
			),
		)
	);

	$wp_customize->add_setting(
		'daugmales_google_fonts',
		array(
			'default'           => $defaults['google_fonts'],
			'sanitize_callback' => 'daugmales_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'daugmales_google_fonts',
		array(
			'label'       => esc_html__( 'Load Google Fonts (Fraunces & Inter)', 'daugmalesmedus' ),
			'description' => esc_html__( 'Disable to use the system font stack.', 'daugmalesmedus' ),
			'section'     => 'daugmales_layout',
			'type'        => 'checkbox',
		)
	);
}
add_action( 'customize_register', 'daugmales_customize_register' );
