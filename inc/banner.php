<?php
/**
 * Animated banner (HTML5 rebuild of the old Flash header).
 *
 * @package Daugmales_Medus
 */

defined( 'ABSPATH' ) || exit;

/**
 * Render the animated Daugmales banner.
 *
 * The artwork lives in assets/banner and is animated with CSS. Without
 * JavaScript or with reduced motion the final frame is shown immediately.
 *
 * @param array $args {
 *     Optional. Banner arguments.
 *
 *     @type int    $width Max width in pixels. 0 for full width.
 *     @type string $link  Destination URL.
 *     @type string $class Extra CSS classes.
 * }
 * @return void
 */
function daugmales_render_banner( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'width' => 430,
			'link'  => home_url( '/' ),
			'class' => '',
		)
	);

	$dir   = DAUGMALES_URI . '/assets/banner';
	$width = absint( $args['width'] );
	$style = $width ? ' style="max-width:' . $width . 'px"' : '';
	$class = trim( 'dm-banner ' . $args['class'] );
	?>
	<a class="<?php echo esc_attr( $class ); ?>" href="<?php echo esc_url( $args['link'] ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"<?php echo $style; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<span class="dm-banner__stage">
			<img
				class="dm-banner__bg"
				src="<?php echo esc_url( $dir . '/honeycomb.jpg' ); ?>"
				alt=""
				width="559"
				height="155"
				decoding="async"
				fetchpriority="high"
			>

			<span class="dm-banner__plank">
				<picture>
					<source srcset="<?php echo esc_url( $dir . '/sign.webp' ); ?>" type="image/webp">
					<img src="<?php echo esc_url( $dir . '/sign.png' ); ?>" alt="" width="520" height="165" decoding="async">
				</picture>

				<span class="dm-banner__logo">
					<picture>
						<source srcset="<?php echo esc_url( $dir . '/logo.webp' ); ?>" type="image/webp">
						<img src="<?php echo esc_url( $dir . '/logo.png' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="286" height="99" decoding="async">
					</picture>
				</span>

				<span class="dm-banner__shine" aria-hidden="true"></span>
			</span>

			<span class="dm-banner__bee" aria-hidden="true">
				<picture>
					<source srcset="<?php echo esc_url( $dir . '/bee.webp' ); ?>" type="image/webp">
					<img src="<?php echo esc_url( $dir . '/bee.png' ); ?>" alt="" width="146" height="122" decoding="async">
				</picture>
			</span>
		</span>
	</a>
	<?php
}

/**
 * `[daugmales_banner]` shortcode.
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function daugmales_banner_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'width' => 0,
			'link'  => home_url( '/' ),
		),
		$atts,
		'daugmales_banner'
	);

	ob_start();
	daugmales_render_banner(
		array(
			'width' => absint( $atts['width'] ),
			'link'  => $atts['link'],
		)
	);

	return ob_get_clean();
}
add_shortcode( 'daugmales_banner', 'daugmales_banner_shortcode' );
