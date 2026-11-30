# Simple Portfolio

A child theme of [Go](https://wordpress.org/themes/go/) for SUNY Oneonta student portfolios.

It brings the patterns from **Red Dragon Portfolio** (our earlier Full Site Editing theme) to Go's simpler Customizer, adds SUNY Oneonta color schemes, and every built-in color scheme meets WCAG AA contrast.

## How colors work

Students pick colors in one place: **Appearance → Customize → Site Design** (Go's Customizer). Everything else follows from that choice.

```
Customizer (design style + color scheme or custom colors)
        │
        ▼
inc/sections.php  ──  computes text/link/button colors for every background
        │              using the WCAG contrast formula (inc/contrast.php)
        ▼
assets/css/colors.css  ──  re-points Go's own CSS variables
                           (page, header, footer, and inside each section)
```

### Section styles

Select any **Group, Columns, Column or Cover** block → **Styles** to choose a section:

| Style | Background | Class |
|---|---|---|
| Style 1 | Tertiary color | `is-style-section-1` |
| Style 2 | 10% secondary on the page background | `is-style-section-2` |
| Style 3 | 6% black on the page background (a neutral gray) | `is-style-section-3` |
| Style 4 | Primary color | `is-style-section-4` |
| Style 5 | Secondary color | `is-style-section-5` |

The names match Twenty Twenty-Five's section styles, which use the same classes.

Text, headings, links and buttons inside a section get colors computed for *that* background. Patterns contain no color values; they only use these section classes and Go palette names (`primary`, `secondary`, `tertiary`).

### What is checked, and what isn't

**Built-in schemes are checked.** Every Oneonta scheme and every one of Go's schemes passes WCAG AA as Go renders it: body text, headings, links, button text, text on the tertiary color and header text (`bin/contrast-audit.php`).

**Section colors are chosen for each background.** Go's palette roles differ by design style (in Playful, "secondary" is a light yellow; Welcoming uses the primary color for body text), so the theme never assumes a section color is light or dark. For each section it keeps the intended text color when it reaches 4.5:1 and otherwise picks the closest readable alternative. The same goes for section buttons, their hover state and social icons (3:1 for the icon circle).

**Colors a student picks are shown as picked.** Page, header and footer colors set in the Customizer are never changed, so the Customizer and its preview do exactly what they say. A student who picks their own colors is responsible for their contrast. (An earlier version silently replaced failing picks with readable colors, which made the Customizer feel broken.)

**Photos:** text on image covers uses a black scrim of at least 60%, which keeps white text above 5.7:1 even on a pure-white photo.

### Oneonta color schemes

Each Go design style gets one or two Oneonta schemes, listed first. Each one copies how a specific Go scheme for that style uses color, with SUNY Oneonta colors swapped in. Choosing a design style selects its first Oneonta scheme (Go would otherwise jump to its own first scheme). Base colors come from the [University Style Guide](https://suny.oneonta.edu/about/university-offices/marketing-and-communications/university-style-guide). Red and Pivot Yellow are the basis; the palette's accent colors (green) appear only where Go's original uses a contrasting accent.

| Design style | Scheme | Modeled on | Primary | Secondary | Tertiary | Background | Header / footer |
|---|---|---|---|---|---|---|---|
| Traditional | Oneonta Brick | Brick | Secondary Red `#A6192E` | Warm black `#231F20` | Blue tint `#EAF2F6` | White | — |
| Traditional | Oneonta Gold | Bronze | Deep gold `#866300` | Deep red `#5C0F1B` | Gold tint `#FFF7E0` | White | — |
| Modern | Oneonta Red | Blush | Secondary Red `#A6192E` | Official Red `#CC0025` | Light Gray `#CBCBC9` | White | — |
| Trendy | Oneonta Red | Champagne | Black | Secondary Red `#A6192E` | Blue tint `#EAF2F6` | White | Black footer |
| Welcoming | Oneonta Red | Forest | Secondary Red `#A6192E` | Darker red `#6B0F1C` | Light gray `#D6D6D4` | `#EEEEEE` | White header |
| Playful | Oneonta Red & Gold | Frolic | Official Red `#CC0025` | Pivot Yellow `#FFC72C` | Blue tint `#EAF2F6` | White | Official Red |
| Playful | Oneonta Red & Green | Coral | Official Red `#CC0025` | Tertiary Green `#7A9A01` | Green tint `#F8FBEF` | White | Official Red |

Light surfaces avoid red tints, which read as pink and showed up in nearly every scheme: the red schemes use a light Oneonta Blue tint (`#EAF2F6`, 10% Oneonta Blue) or Oneonta Light Gray (Modern) as tertiary, and Section 3 is a neutral gray.

Every Oneonta scheme passes WCAG AA in all of Go's own color roles. Two values are adjusted from the official palette for that reason: gold is deepened to `#866300` when it is used as link text, and Light Gray is lightened to `#D6D6D4` where Welcoming puts red body text on it.

### Go's own schemes

Four of Go's built-in schemes fail AA in plain Go: their main color is too light for links on white and for white button text. The theme replaces that color with a deeper version of the same hue (`adjusted_go_colors()` in `inc/color-schemes.php`), so every scheme a student can pick passes. Sites that had saved one of the original colors in the Customizer get the adjusted one too.

| Design style | Scheme | Original | Adjusted | Also used for |
|---|---|---|---|---|
| Traditional | Apricot | `#C76919` (3.84:1) | `#B35E16` (4.64:1) | — |
| Traditional | Bronze | `#A88548` (3.43:1) | `#8C6F3C` (4.71:1) | — |
| Playful | Coral | `#E06B6D` (3.23:1) | `#C24749` (4.89:1) | Header and footer (was `#EB616A`) |
| Playful | Organic | `#3C896D` (4.21:1) | `#367C63` (4.98:1) | Header and footer |

Coral is also slightly desaturated so it stays coral instead of turning bright red.

Block color pickers are limited to the palette (`disable-custom-colors`) so students can't apply unchecked colors to individual blocks.

## Why there is no theme.json

We tested adding one (see the [Learn WordPress lesson](https://learn.wordpress.org/lesson/theme-json-in-classic-themes/)). In a Go child theme it replaced Go's font sizes with core's (Large: 24px → 36px), added layout rules, and its section styles lost a specificity contest with Go's button CSS, which left button text invisible. Section styles, palette and presets all work without it, so we keep Go in charge of typography.

The patterns do need the layout settings a block theme provides (content width, wide width, side padding, block gap). `inc/layout.php` adds only those keys through the `wp_theme_json_data_theme` filter, pointing at Go's own width and padding variables so they follow each design style, and `assets/css/layout.css` supplies the width rules WordPress doesn't print for classic themes and settles conflicts with Go's spacing (front end and editor).

## Switching themes later

Saved content contains only palette names and `is-style-section-N` classes, the same names Twenty Twenty-Five and Red Dragon Portfolio use. After a switch, sections keep a styled look in those themes. Two caveats are tracked in [ROADMAP.md](ROADMAP.md): pattern images are served from this theme's folder, and the black photo scrim is a fixed color.

## Development

This site runs in [WordPress Studio](https://wordpress.studio/). `WP_DEVELOPMENT_MODE` is set to `theme` in `wp-config.php` so pattern changes show up without clearing caches.

```bash
# Contrast audit: every design style × scheme, exits with an error on any failure
studio wp eval-file wp-content/themes/simple-portfolio/bin/contrast-audit.php
studio wp eval-file wp-content/themes/simple-portfolio/bin/contrast-audit.php verbose
```

```bash
# Inspection pages: one "Inspect: …" page per pattern category, every pattern inserted
studio wp eval-file wp-content/themes/simple-portfolio/bin/inspection-pages.php
```

### Releasing

```bash
# Build the installable zip from the last commit (dev files are left out; see .gitattributes)
sh wp-content/themes/simple-portfolio/bin/build-zip.sh
```

To publish a release on GitHub, bump `Version` in `style.css` and `Stable tag` in `readme.txt`, commit, then push a tag such as `v0.3.0`; the Release workflow attaches the zip. Students install Go first, then upload the zip under **Appearance → Themes → Add New → Upload Theme**.

`bin/contrast-check.js` checks a *rendered* page: paste it into the browser console (front end or editor) to list any text below AA on its real background.

### Layout

```
functions.php          loads inc/*
inc/contrast.php       WCAG luminance, ratio, readable_text(), mix()
inc/color-schemes.php  Oneonta schemes, palette lock, active color resolution
inc/sections.php       section styles and their computed colors
inc/block-styles.php   Display, Subtitle, Annotation, Checkmark list, Pill terms
inc/patterns.php       pattern categories; hides core patterns
inc/layout.php         block layout settings; Go's Customizer CSS in the editor
assets/css/colors.css  maps computed colors onto Go's CSS variables
assets/css/layout.css  constrained layout, section stacking, editor parity
assets/css/editor.css  editor block gap, background and links (loads after Go's editor styles)
patterns/              35 patterns ported from Red Dragon Portfolio
bin/                   contrast audit, inspection pages, zip build
```

## Credits

Ed Beck, Jessie Reed, & Ava Lebid. Based on Red Dragon Portfolio, which was based on Twenty Twenty-Five. Parent theme: Go by GoDaddy. GPLv2 or later.
