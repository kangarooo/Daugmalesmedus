/**
 * Daugmales Medus – front-end behaviour.
 *
 * Progressive enhancement only: every page is usable without JavaScript.
 */
(function () {
	'use strict';

	var body = document.body;
	var navToggle = document.querySelector('.dm-nav__toggle');
	var menu = document.getElementById('dm-menu');
	var header = document.querySelector('.dm-header');

	/* ---------------------------------------------------------------------
	 * Mobile navigation
	 * ------------------------------------------------------------------ */
	function closeMenu() {
		if (!navToggle) {
			return;
		}

		navToggle.setAttribute('aria-expanded', 'false');
		body.classList.remove('dm-menu-open');

		if (menu) {
			menu.querySelectorAll('.dm-submenu-open').forEach(function (item) {
				item.classList.remove('dm-submenu-open');
				var button = item.querySelector('.dm-submenu-toggle');
				if (button) {
					button.setAttribute('aria-expanded', 'false');
				}
			});
		}
	}

	if (navToggle && menu) {
		navToggle.addEventListener('click', function () {
			var isOpen = navToggle.getAttribute('aria-expanded') === 'true';

			navToggle.setAttribute('aria-expanded', String(!isOpen));
			body.classList.toggle('dm-menu-open', !isOpen);
		});

		/* Sub-menu toggles for touch devices. */
		menu.querySelectorAll('.menu-item-has-children > a').forEach(function (link) {
			var item = link.parentElement;
			var button = document.createElement('button');

			button.type = 'button';
			button.className = 'dm-submenu-toggle';
			button.setAttribute('aria-expanded', 'false');
			button.setAttribute('aria-label', (link.textContent || '').trim() + ' – ' + 'submenu');

			link.insertAdjacentElement('afterend', button);

			button.addEventListener('click', function () {
				var isOpen = item.classList.toggle('dm-submenu-open');
				button.setAttribute('aria-expanded', String(isOpen));
			});
		});

		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape') {
				closeMenu();
			}
		});

		document.addEventListener('click', function (event) {
			if (!body.classList.contains('dm-menu-open')) {
				return;
			}

			if (!event.target.closest('.dm-header')) {
				closeMenu();
			}
		});

		window.addEventListener('resize', function () {
			if (window.innerWidth > 1080) {
				closeMenu();
			}
		});
	}

	/* ---------------------------------------------------------------------
	 * Sticky header shadow
	 * ------------------------------------------------------------------ */
	if (header && header.classList.contains('dm-header--sticky')) {
		var ticking = false;

		var updateShadow = function () {
			header.classList.toggle('dm-header--scrolled', window.scrollY > 8);
			ticking = false;
		};

		window.addEventListener(
			'scroll',
			function () {
				if (!ticking) {
					window.requestAnimationFrame(updateShadow);
					ticking = true;
				}
			},
			{ passive: true }
		);

		updateShadow();
	}

	/* ---------------------------------------------------------------------
	 * Animated banner: play once, replay on hover (like the old Flash did)
	 * ------------------------------------------------------------------ */
	var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var banners = document.querySelectorAll('.dm-banner');

	if (banners.length && !reduceMotion) {
		var playBanner = function (banner) {
			banner.classList.remove('is-playing');

			/* Force a reflow so the animation can restart. */
			void banner.offsetWidth;
			banner.classList.add('is-playing');
		};

		window.requestAnimationFrame(function () {
			banners.forEach(playBanner);
		});

		banners.forEach(function (banner) {
			var replaying = false;

			banner.addEventListener('mouseenter', function () {
				if (replaying) {
					return;
				}

				replaying = true;
				playBanner(banner);
			});

			banner.addEventListener('mouseleave', function () {
				replaying = false;
			});
		});
	}
})();
