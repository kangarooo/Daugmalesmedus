<?php
/**
 * Theme header: the original honey layout with the rebuilt banner.
 *
 * @package Daugmales_Medus
 */

$dm_images = DAUGMALES_URI . '/images';
$dm_title  = daugmales_header_title();
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="icon" href="<?php echo esc_url( DAUGMALES_URI . '/favicon.ico' ); ?>">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="screen-reader-text" href="#content"><?php esc_html_e( 'Pāriet uz saturu', 'daugmalesmedus' ); ?></a>

<div class="dm-shell">

	<header class="dm-head">
		<div class="dm-head-banner">
			<?php daugmales_banner(); ?>
		</div>

		<div class="dm-head-tiles">
			<div class="dm-tile-row">
				<img class="dm-r1-a" src="<?php echo esc_url( $dm_images . '/top1_1.jpg' ); ?>" alt="" width="252" height="35">
				<span class="dm-r1-b"><?php daugmales_flag_link( 'lv', 'top1_2_lv', 52, 35, 'Latviešu' ); ?></span>
				<img class="dm-r1-c" src="<?php echo esc_url( $dm_images . '/top1_3.jpg' ); ?>" alt="" width="127" height="35">
			</div>

			<div class="dm-tile-row">
				<img class="dm-r2-a" src="<?php echo esc_url( $dm_images . '/top2_1.jpg' ); ?>" alt="" width="252" height="38">
				<img class="dm-r2-b" src="<?php echo esc_url( $dm_images . '/top2_2.jpg' ); ?>" alt="" width="52" height="38">
				<span class="dm-r2-c"><?php daugmales_flag_link( 'ru', 'top2_3_ru', 53, 38, 'Русский' ); ?></span>
				<img class="dm-r2-d" src="<?php echo esc_url( $dm_images . '/top2_4.jpg' ); ?>" alt="" width="74" height="38">
			</div>

			<div class="dm-tile-row">
				<img class="dm-r3-a" src="<?php echo esc_url( $dm_images . '/top3_1.jpg' ); ?>" alt="" width="357" height="39">
				<span class="dm-r3-b"><?php daugmales_flag_link( 'en', 'top3_2_en', 50, 39, 'English' ); ?></span>
				<img class="dm-r3-c" src="<?php echo esc_url( $dm_images . '/top3_3.jpg' ); ?>" alt="" width="24" height="39">
			</div>

			<div class="dm-tile-row">
				<div class="dm-tile-heading"><span><?php echo esc_html( $dm_title ); ?></span></div>
				<img class="dm-r4-b" src="<?php echo esc_url( $dm_images . '/top4_1.jpg' ); ?>" alt="" width="127" height="43">
			</div>
		</div>

		<div class="dm-mobile-head">
			<div class="dm-mobile-flags">
				<?php
				daugmales_flag_link( 'lv', 'top1_2_lv', 52, 35, 'Latviešu' );
				daugmales_flag_link( 'ru', 'top2_3_ru', 53, 38, 'Русский' );
				daugmales_flag_link( 'en', 'top3_2_en', 50, 39, 'English' );
				?>
			</div>
			<div class="dm-mobile-title"><?php echo esc_html( $dm_title ); ?></div>
		</div>
	</header>

	<div class="dm-substrip" aria-hidden="true"></div>

	<div class="dm-main">
		<aside class="dm-side" aria-label="<?php esc_attr_e( 'Izvēlne', 'daugmalesmedus' ); ?>">
			<img class="dm-side-left" src="<?php echo esc_url( $dm_images . '/m_left.jpg' ); ?>" alt="" width="73" height="471">

			<div class="dm-side-mid">
				<img src="<?php echo esc_url( $dm_images . '/m1.jpg' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="194" height="214">

				<?php foreach ( daugmales_side_items() as $dm_item ) : ?>
					<?php daugmales_side_link( $dm_item ); ?>
				<?php endforeach; ?>

				<img src="<?php echo esc_url( $dm_images . '/m6.jpg' ); ?>" alt="" width="194" height="85">
			</div>

			<img class="dm-side-right" src="<?php echo esc_url( $dm_images . '/m_right.jpg' ); ?>" alt="" width="23" height="471">
		</aside>

		<main id="content" class="dm-content">
