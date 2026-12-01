# Daugmales Medus – WordPress theme

A modern, responsive WordPress theme for **Daugmales Jāņa Bišu Medus**, built around the
Elementor page builder. Version 4.0 rebuilds the old Flash-era theme into clean HTML5,
keeps the honey branding and adds a full set of theme options.

## Requirements

- WordPress 6.0+
- PHP 7.4+
- [Elementor](https://wordpress.org/plugins/elementor/) (free) for the custom widgets
- [Elementor Pro](https://elementor.com/) for the Theme Builder header/footer/single/archive templates
- Optional: Polylang or WPML – the theme shows a language switcher automatically

## Install

1. Copy/upload the `Daugmalesmedustheme` folder to `wp-content/themes/`.
2. Activate **Daugmales Medus** in Appearance → Themes.
3. Assign menus under Appearance → Menus:
   - **Primary menu** – main navigation
   - **Top bar menu** – small links in the dark top bar
   - **Footer menu** – links next to the copyright
4. Set the logo (or keep the animated banner) in Appearance → Customize → Site Identity.
5. Add widgets to the **Sidebar** and the three **Footer** areas if needed.

## Theme options

Appearance → Customize → **Daugmales Theme Options**:

- **Colours** – accent, accent hover, page background, text colour
- **Header** – animated banner on/off, sticky header, top bar, phone, e-mail,
  header button label/URL
- **Footer & social** – footer text, copyright line (`{year}` is replaced),
  Facebook / Instagram / YouTube / X links
- **Blog** – sidebar on/off, excerpt length
- **Layout & typography** – content width, corner radius, Google Fonts on/off

All colours are exposed as CSS custom properties (`--dm-accent`, `--dm-bg`, …), so
Elementor global colours can reuse the same hex values.

## Elementor integration

### Theme Builder locations

The theme registers all core Elementor Pro locations:

- `header`
- `footer`
- `single`
- `archive`

Build a template in **Templates → Theme Builder**, set its display conditions and the
theme will use it instead of its own header, footer, post or archive layout. If no
Elementor template matches, the theme's native markup is used.

### Custom widgets

A new **Daugmales Medus** widget category contains:

- **Daugmales Hero** – eyebrow, title, text, background image, overlay opacity, height,
  two buttons
- **Daugmales Banner** – the animated honey banner, usable anywhere with an optional width
  and link

### Template

- **Full Width** page template (`templates/full-width.php`) for edge-to-edge layouts.
- Elementor's own **Elementor Canvas** and **Elementor Full Width** templates work as usual.

### Shortcode

```
[daugmales_banner width="430" link="/veikali/"]
```

## Animated header banner (Flash rebuild)

The old `index.swf` / `index.fla` header (559 × 155, 25 fps) has been rebuilt in HTML5
using the original artwork extracted from the FLA:

- honeycomb background – `assets/banner/honeycomb.jpg`
- wooden sign – `assets/banner/sign.png` / `.webp`
- logo – `assets/banner/logo.png` / `.webp`
- bee – `assets/banner/bee.png` / `.webp`

The banner drops the wooden sign in, sweeps a light shine across the logo and flies the
bee onto the sign. It plays on load, replays on hover (like the original Flash) and
immediately shows the final frame when JavaScript is disabled or
`prefers-reduced-motion` is set. No plugin, video or Flash is required.

## Removed legacy files

The Flash source and the old table/HTML variants (`index.fla`, `index.swf`,
`index*.html`, `Scripts/`, `images/`, `navigation-1.php`, `navigation-2.php`,
`editor-style*.css`, `stylenextgen2.0.33.css`) were removed in this rebuild.
They remain available in the git history (initial commit `daf778d`).

## Structure

```
assets/
  banner/            original Flash artwork (PNG + WebP) and honeycomb background
  css/theme.css      all front-end styles
  css/editor-style.css
  js/theme.js        navigation, sticky header, banner replay
inc/
  banner.php         animated banner renderer + shortcode
  customizer.php     theme options
  elementor.php      Elementor locations, widget category, widgets
  elementor/         Daugmales Hero / Banner widgets
  template-functions.php
  template-tags.php
template-parts/
  header/ footer/ content*.php
templates/
  full-width.php
style.css            theme header
theme.json           editor palette, fonts and layout
```

## Licence

GNU General Public License v2 or later – see <https://www.gnu.org/licenses/gpl-2.0.html>.
