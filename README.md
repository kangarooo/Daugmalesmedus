# Daugmales Medus – WordPress theme

The original **Daugmales Jāņa Bišu Medus** website rebuilt as a small classic
WordPress theme. The 990 px honey layout, original artwork, image navigation and
footer are kept exactly as they were; the old Flash header is replaced by an
HTML5/CSS animation in the same 559 × 155 slot.

## Requirements

- WordPress 6.0+
- PHP 7.4+
- Optional: [Elementor Pro](https://elementor.com/) – the theme registers the
  Theme Builder locations, but works without Elementor
- Optional: Polylang or WPML – the language flags follow the active language

## Install

1. Copy/upload the `Daugmalesmedustheme` folder to `wp-content/themes/`.
2. Activate **Daugmales Medus** in Appearance → Themes.
3. Create the pages used by the image menu:

   - `par-mums`
   - `produkcija`
   - `veikali`
   - `kontakti`

   The menu links to these slugs and falls back to `/<slug>/` when a page does
   not exist yet.
4. Set the front page under Settings → Reading. A static front page shows
   **LAIPNI LŪDZAM** in the heading strip; the blog index shows **ZIŅAS**.
5. Upload the original logo as the site icon if you want a browser favicon; the
   old `favicon.ico` is included as well.

No page builder, custom fields or theme options are required.

## Layout

The theme is a fixed 990 px centred design, exactly like the original site:

```
banner 559 × 155        honeycomb + flags 431 × 155
submenu strip           990 × 36
sidebar 290             content 664      right edge 36
footer 990 × 167 + 35 + 13 + 20
```

All slices come from the original artwork in `images/`:

- header strips, flags and hover states (`top1_*`, `top2_*`, `top3_*`, `top4_*`)
- honey-jar menu (`m_left`, `m1`–`m6`, `m_right`) with `_lv`, `_ru`, `_en`
  button artwork and `_over` hover states
- footer grass, beehives, hex separators and menu strip (`down1`, `down2`,
  `down3`, `down_m_sp`)

The content panel keeps the original `#FBE0BF` on the `#FCEDCE` page background,
Verdana 11 px text and the `#333` / `#930000` link colours. Below 760 px the
columns stack and the flag strip moves under the banner, but the desktop design
is unchanged.

## Animated header banner (Flash rebuild)

The old `index.swf` / `index.fla` header (559 × 155) is rebuilt with the original
artwork extracted from the FLA:

- honeycomb background – `assets/banner/honeycomb.jpg`
- wooden sign – `assets/banner/sign.png` / `.webp`
- logo – `assets/banner/logo.png` / `.webp`
- bee – `assets/banner/bee.png` / `.webp`

On load the wooden sign drops in, a light shine sweeps across the logo and the
bee flies onto the sign. The animation replays on hover, like the Flash movie
did, and shows the final frame immediately when JavaScript is disabled or
`prefers-reduced-motion` is set. No plugin, video or Flash is required.

## Structure

```
assets/banner/     HTML5 banner artwork
images/            original design slices
comments.php       comment list and form
footer.php         footer, bottom menu and small scripts
functions.php      setup, menus, language helpers, banner, Elementor locations
header.php         banner, flags, heading strip and sidebar
index.php          front page, blog, pages, archives, search and 404
style.css          theme header and the complete original design CSS
```

## Elementor

The theme registers all core Elementor Pro Theme Builder locations (`header`,
`footer`, `single`, `archive`). If no Elementor template matches, the original
theme layout is used. There are no custom widgets or page templates to keep the
theme small.

## Licence

GNU General Public License v2 or later – see
<https://www.gnu.org/licenses/gpl-2.0.html>.
