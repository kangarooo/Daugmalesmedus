<?php
/**
 * Elementor animated banner widget.
 *
 * @package Daugmales_Medus
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

/**
 * The HTML5 rebuild of the old Flash banner, usable anywhere in Elementor.
 */
class Daugmales_Elementor_Banner_Widget extends Widget_Base {

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'daugmales-banner';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'Daugmales Banner', 'daugmalesmedus' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-image';
	}

	/**
	 * Widget category.
	 *
	 * @return array
	 */
	public function get_categories() {
		return array( 'daugmales' );
	}

	/**
	 * Search keywords.
	 *
	 * @return array
	 */
	public function get_keywords() {
		return array( 'banner', 'logo', 'animation', 'honey', 'daugmales' );
	}

	/**
	 * Styles the widget depends on.
	 *
	 * @return array
	 */
	public function get_style_depends() {
		return array( 'daugmales-theme' );
	}

	/**
	 * Register widget controls.
	 *
	 * @return void
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'banner_section',
			array(
				'label' => esc_html__( 'Banner', 'daugmalesmedus' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'banner_width',
			array(
				'label'       => esc_html__( 'Width (px)', 'daugmalesmedus' ),
				'description' => esc_html__( 'Leave 0 to fill the column.', 'daugmalesmedus' ),
				'type'        => Controls_Manager::NUMBER,
				'min'         => 0,
				'max'         => 900,
				'step'        => 10,
				'default'     => 0,
			)
		);

		$this->add_control(
			'banner_link',
			array(
				'label'         => esc_html__( 'Link', 'daugmalesmedus' ),
				'type'          => Controls_Manager::URL,
				'options'       => array( 'url', 'is_external', 'nofollow' ),
				'default'       => array( 'url' => home_url( '/' ) ),
				'label_block'   => true,
				'show_external' => true,
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Render the widget.
	 *
	 * @return void
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$width    = isset( $settings['banner_width'] ) ? absint( $settings['banner_width'] ) : 0;
		$link     = home_url( '/' );

		if ( ! empty( $settings['banner_link']['url'] ) ) {
			$link = $settings['banner_link']['url'];
		}

		echo '<div class="dm-banner-widget">';
		daugmales_render_banner(
			array(
				'width' => $width,
				'link'  => $link,
			)
		);
		echo '</div>';
	}
}
