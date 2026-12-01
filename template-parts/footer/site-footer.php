<?php
/**
 * Site footer markup.
 *
 * @package Daugmales_Medus
 */

$dm_has_widgets = is_active_sidebar( 'footer-1' ) || is_active_sidebar( 'footer-2' ) || is_active_sidebar( 'footer-3' );
$dm_copyright   = str_replace( '{year}', date_i18n( 'Y' ), daugmales_option( 'footer_copyright' ) );
$dm_footer_text = daugmales_option( 'footer_text' );
?>
<footer id="colophon" class="dm-footer">
	<div class="dm-container">

		<?php if ( $dm_has_widgets ) : ?>
			<div class="dm-footer__widgets">
				<?php for ( $dm_i = 1; $dm_i <= 3; $dm_i++ ) : ?>
					<?php if ( is_active_sidebar( 'footer-' . $dm_i ) ) : ?>
						<div class="dm-footer__col">
							<?php dynamic_sidebar( 'footer-' . $dm_i ); ?>
						</div>
					<?php endif; ?>
				<?php endfor; ?>
			</div>
		<?php endif; ?>

		<?php if ( $dm_footer_text ) : ?>
			<div class="dm-footer__intro"><?php echo wp_kses_post( wpautop( $dm_footer_text ) ); ?></div>
		<?php endif; ?>

		<div class="dm-footer__bottom">
			<p class="dm-footer__copy"><?php echo wp_kses_post( $dm_copyright ); ?></p>

			<?php if ( has_nav_menu( 'footer' ) ) : ?>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'dm-footer-menu',
						'depth'          => 1,
						'fallback_cb'    => false,
					)
				);
				?>
			<?php endif; ?>

			<?php daugmales_social_links( 'dm-social dm-social--footer' ); ?>
		</div>

	</div>
</footer>
