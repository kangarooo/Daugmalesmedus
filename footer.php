<?php
/**
 * Theme footer: the original grass, bottom menu and copyright.
 *
 * @package Daugmales_Medus
 */

$dm_images = DAUGMALES_URI . '/images';
$dm_items  = daugmales_menu_items();
?>
		</main>

		<div class="dm-right" aria-hidden="true"></div>
	</div><!-- .dm-main -->

	<footer class="dm-footer">
		<div class="dm-down1">
			<img src="<?php echo esc_url( $dm_images . '/down1.jpg' ); ?>" alt="" width="990" height="167">
		</div>

		<nav class="dm-bottom" aria-label="<?php esc_attr_e( 'Apakšējā izvēlne', 'daugmalesmedus' ); ?>">
			<?php foreach ( $dm_items as $dm_index => $dm_item ) : ?>
				<?php if ( $dm_index > 0 ) : ?>
					<img src="<?php echo esc_url( $dm_images . '/down_m_sp.jpg' ); ?>" alt="" width="42" height="35" aria-hidden="true">
				<?php endif; ?>
				<a href="<?php echo esc_url( daugmales_page_url( $dm_item['slug'] ) ); ?>"><?php echo esc_html( $dm_item['label'] ); ?></a>
			<?php endforeach; ?>
		</nav>

		<div class="dm-down3">
			<img src="<?php echo esc_url( $dm_images . '/down3.gif' ); ?>" alt="" width="990" height="13">
		</div>

		<div class="dm-copy">
			<span>Copyright &copy; <?php echo esc_html( get_bloginfo( 'name' ) ); ?> <?php echo esc_html( date_i18n( 'Y' ) ); ?></span>
			<span><a href="https://www.garmtech.lv/" target="_blank" rel="noopener noreferrer">Hosting by GARMTECH</a></span>
		</div>
	</footer>

</div><!-- .dm-shell -->

<script>
(function () {
	var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	/* Hover images for the language flags and jar menu. */
	document.querySelectorAll('a[data-over]').forEach(function (link) {
		var image = link.querySelector('img');
		if (!image) {
			return;
		}

		var normal = image.getAttribute('src');
		link.addEventListener('mouseenter', function () {
			image.setAttribute('src', link.getAttribute('data-over'));
		});
		link.addEventListener('mouseleave', function () {
			image.setAttribute('src', normal);
		});
	});

	/* Play the banner once; replay when the pointer enters, like the Flash did. */
	var banners = document.querySelectorAll('.dm-banner');

	if (!banners.length || reduce) {
		return;
	}

	function play(banner) {
		banner.classList.remove('is-playing');
		void banner.offsetWidth;
		banner.classList.add('is-playing');
	}

	window.requestAnimationFrame(function () {
		banners.forEach(play);
	});

	banners.forEach(function (banner) {
		banner.addEventListener('mouseenter', function () {
			play(banner);
		});
	});
})();
</script>

<?php wp_footer(); ?>
</body>
</html>
