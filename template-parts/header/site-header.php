<?php
/**
 * Site header markup.
 *
 * @package Daugmales_Medus
 */

$dm_sticky   = daugmales_option( 'sticky_header' );
$dm_topbar   = daugmales_option( 'topbar_enable' );
$dm_phone    = daugmales_option( 'phone' );
$dm_email    = daugmales_option( 'email' );
$dm_top_text = daugmales_option( 'topbar_text' );
?>
<header id="masthead" class="dm-header<?php echo $dm_sticky ? ' dm-header--sticky' : ''; ?>">

	<?php if ( $dm_topbar && ( $dm_top_text || $dm_phone || $dm_email || has_nav_menu( 'top' ) ) ) : ?>
		<div class="dm-topbar">
			<div class="dm-container dm-topbar__inner">

				<div class="dm-topbar__left">
					<?php if ( $dm_top_text ) : ?>
						<span class="dm-topbar__text"><?php echo esc_html( $dm_top_text ); ?></span>
					<?php endif; ?>

					<?php if ( has_nav_menu( 'top' ) ) : ?>
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'top',
								'container'      => false,
								'menu_class'     => 'dm-top-menu',
								'depth'          => 1,
								'fallback_cb'    => false,
							)
						);
						?>
					<?php endif; ?>
				</div>

				<div class="dm-topbar__right">
					<?php daugmales_language_switcher(); ?>

					<?php if ( $dm_phone ) : ?>
						<a class="dm-topbar__contact" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $dm_phone ) ); ?>">
							<?php echo daugmales_get_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span><?php echo esc_html( $dm_phone ); ?></span>
						</a>
					<?php endif; ?>

					<?php if ( $dm_email ) : ?>
						<a class="dm-topbar__contact dm-topbar__contact--email" href="mailto:<?php echo esc_attr( $dm_email ); ?>">
							<?php echo daugmales_get_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span><?php echo esc_html( $dm_email ); ?></span>
						</a>
					<?php endif; ?>

					<?php daugmales_social_links( 'dm-social dm-social--topbar' ); ?>
				</div>

			</div>
		</div>
	<?php endif; ?>

	<div class="dm-header__main">
		<div class="dm-container dm-header__inner">

			<div class="dm-branding">
				<?php
				if ( ! has_custom_logo() && daugmales_option( 'header_banner' ) ) {
					daugmales_render_banner(
						array(
							'width' => 430,
							'link'  => home_url( '/' ),
						)
					);
				} else {
					daugmales_site_branding();
				}
				?>
			</div>

			<nav id="site-navigation" class="dm-nav" aria-label="<?php esc_attr_e( 'Primary menu', 'daugmalesmedus' ); ?>">
				<button
					class="dm-nav__toggle"
					aria-controls="dm-menu"
					aria-expanded="false"
					aria-label="<?php esc_attr_e( 'Toggle menu', 'daugmalesmedus' ); ?>"
				>
					<span class="dm-nav__bars" aria-hidden="true"><span></span><span></span><span></span></span>
				</button>

				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_id'        => 'dm-menu',
						'menu_class'     => 'dm-menu',
						'fallback_cb'    => 'daugmales_menu_fallback',
						'depth'          => 3,
					)
				);
				?>
			</nav>

			<div class="dm-header__actions">
				<?php daugmales_header_cta(); ?>
			</div>

		</div>
	</div>
</header>
