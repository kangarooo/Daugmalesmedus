<?php
/**
 * Elementor hero widget.
 *
 * @package Daugmales_Medus
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Widget_Base;

/**
 * Honey-themed hero section.
 */
class Daugmales_Elementor_Hero_Widget extends Widget_Base {

	/**
	 * Widget slug.
	 *
	 * @return string
	 */
	public function get_name() {
		return 'daugmales-hero';
	}

	/**
	 * Widget title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'Daugmales Hero', 'daugmalesmedus' );
	}

	/**
	 * Widget icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-banner';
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
		return array( 'hero', 'banner', 'honey', 'medus', 'daugmales' );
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
			'content_section',
			array(
				'label' => esc_html__( 'Content', 'daugmalesmedus' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'eyebrow',
			array(
				'label'       => esc_html__( 'Eyebrow', 'daugmalesmedus' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Daugmales Jāņa Bišu medus', 'daugmalesmedus' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'title',
			array(
				'label'       => esc_html__( 'Title', 'daugmalesmedus' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Medus, kas nāk tieši no dravas', 'daugmalesmedus' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'text',
			array(
				'label'       => esc_html__( 'Text', 'daugmalesmedus' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => esc_html__( 'Dabisks ziedu, meža un liesmu medus no mūsu pašu bišu saimēm Daugmalē. Bez piedevām, bez karsēšanas — tāds, kādu to rada bites.', 'daugmalesmedus' ),
				'rows'        => 4,
				'label_block' => true,
			)
		);

		$this->add_control(
			'background_image',
			array(
				'label'   => esc_html__( 'Background image', 'daugmalesmedus' ),
				'type'    => Controls_Manager::MEDIA,
				'dynamic' => array( 'active' => true ),
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'buttons_section',
			array(
				'label' => esc_html__( 'Buttons', 'daugmalesmedus' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'primary_text',
			array(
				'label'       => esc_html__( 'Primary button', 'daugmalesmedus' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Mūsu medus', 'daugmalesmedus' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'primary_link',
			array(
				'label'         => esc_html__( 'Primary link', 'daugmalesmedus' ),
				'type'          => Controls_Manager::URL,
				'options'       => array( 'url', 'is_external', 'nofollow' ),
				'default'       => array( 'url' => '/produkcija/' ),
				'label_block'   => true,
				'show_external' => true,
			)
		);

		$this->add_control(
			'secondary_text',
			array(
				'label'       => esc_html__( 'Secondary button', 'daugmalesmedus' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Kontakti', 'daugmalesmedus' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'secondary_link',
			array(
				'label'         => esc_html__( 'Secondary link', 'daugmalesmedus' ),
				'type'          => Controls_Manager::URL,
				'options'       => array( 'url', 'is_external', 'nofollow' ),
				'default'       => array( 'url' => '/kontakti/' ),
				'label_block'   => true,
				'show_external' => true,
			)
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'style_section',
			array(
				'label' => esc_html__( 'Appearance', 'daugmalesmedus' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'overlay_opacity',
			array(
				'label'      => esc_html__( 'Image overlay', 'daugmalesmedus' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( '%' ),
				'range'      => array(
					'%' => array(
						'min'  => 0,
						'max'  => 95,
						'step' => 5,
					),
				),
				'default'    => array(
					'unit' => '%',
					'size' => 55,
				),
			)
		);

		$this->add_responsive_control(
			'min_height',
			array(
				'label'      => esc_html__( 'Minimum height', 'daugmalesmedus' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vh' ),
				'range'      => array(
					'px' => array(
						'min' => 240,
						'max' => 900,
					),
					'vh' => array(
						'min' => 30,
						'max' => 100,
					),
				),
				'default'    => array(
					'unit' => 'px',
					'size' => 520,
				),
				'selectors'  => array(
					'{{WRAPPER}} .dm-hero' => 'min-height: {{SIZE}}{{UNIT}};',
				),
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

		$image = '';
		if ( ! empty( $settings['background_image']['url'] ) ) {
			$image = $settings['background_image']['url'];
		}

		$opacity = 55;
		if ( isset( $settings['overlay_opacity']['size'] ) ) {
			$opacity = (float) $settings['overlay_opacity']['size'] / 100;
		}

		$style = '--dm-hero-overlay:' . $opacity . ';';
		if ( $image ) {
			$style .= 'background-image:url(' . esc_url( $image ) . ');';
		}
		?>
		<section class="dm-hero<?php echo $image ? ' dm-hero--image' : ''; ?>" style="<?php echo esc_attr( $style ); ?>">
			<span class="dm-hero__overlay" aria-hidden="true"></span>
			<div class="dm-container dm-hero__inner">
				<?php if ( ! empty( $settings['eyebrow'] ) ) : ?>
					<p class="dm-hero__eyebrow"><?php echo esc_html( $settings['eyebrow'] ); ?></p>
				<?php endif; ?>

				<?php if ( ! empty( $settings['title'] ) ) : ?>
					<h2 class="dm-hero__title"><?php echo esc_html( $settings['title'] ); ?></h2>
				<?php endif; ?>

				<?php if ( ! empty( $settings['text'] ) ) : ?>
					<p class="dm-hero__text"><?php echo esc_html( $settings['text'] ); ?></p>
				<?php endif; ?>

				<?php if ( ! empty( $settings['primary_text'] ) || ! empty( $settings['secondary_text'] ) ) : ?>
					<div class="dm-hero__actions">
						<?php if ( ! empty( $settings['primary_text'] ) ) : ?>
							<?php
							$this->add_link_attributes( 'primary_button', $settings['primary_link'] );
							$this->add_render_attribute( 'primary_button', 'class', 'dm-btn dm-btn--primary' );
							?>
							<a <?php echo $this->get_render_attribute_string( 'primary_button' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
								<?php echo esc_html( $settings['primary_text'] ); ?>
							</a>
						<?php endif; ?>

						<?php if ( ! empty( $settings['secondary_text'] ) ) : ?>
							<?php
							$this->add_link_attributes( 'secondary_button', $settings['secondary_link'] );
							$this->add_render_attribute( 'secondary_button', 'class', 'dm-btn dm-btn--ghost' );
							?>
							<a <?php echo $this->get_render_attribute_string( 'secondary_button' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
								<?php echo esc_html( $settings['secondary_text'] ); ?>
							</a>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
