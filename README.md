# Simple Portfolio

A child theme of [Go](https://wordpress.org/themes/go/) for SUNY Oneonta student portfolios.

It brings the patterns from **Red Dragon Portfolio** (our earlier Full Site Editing theme) to Go's simpler Customizer, adds SUNY Oneonta color schemes, and keeps every color combination at WCAG AA contrast.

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
| Section: Tertiary | Tertiary color | `is-style-section-1` |
| Section: Secondary Tint | 10% secondary on the page background | `is-style-section-2` |
| Section: Primary Tint | 12% primary on the page background | `is-style-section-3` |
| Section: Primary | Primary color | `is-style-section-4` |
| Section: Secondary | Secondary color | `is-style-section-5` |

Text, headings, links and buttons inside a section get colors computed for *that* background. Patterns contain no color values; they only use these section classes and Go palette names (`primary`, `secondary`, `tertiary`).

### Contrast guard

Go's palette roles differ by design style (in Playful, "secondary" is a light yellow; Welcoming uses the primary color for body text), and students can choose any custom color. So the theme never assumes a color is light or dark. For each background it keeps the intended color when it reaches 4.5:1, and otherwise picks the closest readable alternative. This also fixes several of Go's own built-in schemes that fail AA (Apricot, Bronze, Coral, Organic).

The guard covers body text, headings, links, buttons (and their hover state), the header, the footer, social icons, and all five sections.

**Photos:** text on image covers uses a black scrim of at least 60%, which keeps white text above 5.7:1 even on a pure-white photo.

### Oneonta color schemes

Added to every Go design style, listed first. The default is Oneonta Red. Hex values are the digital colors from the [University Style Guide](https://suny.oneonta.edu/about/university-offices/marketing-and-communications/university-style-guide).

| Scheme | Primary | Secondary | Tertiary | Background |
|---|---|---|---|---|
| Oneonta Red | Official Red `#CC0025` | Black | `#F1F1F0` | White |
| Oneonta Red & Gold | Secondary Red `#A6192E` | Black | Pivot Yellow `#FFC72C` | White |
| Oneonta Blue & Gold | Tertiary Blue `#287DA1` | Black | Yellow tint `#FFF4D5` | White |
| Oneonta Charcoal | Dark Gray `#515151` | Black | Light Gray `#CBCBC9` | White |

Block color pickers are limited to the palette (`disable-custom-colors`) so students can't apply unchecked colors to individual blocks.

## Why there is no theme.json

We tested adding one (see the [Learn WordPress lesson](https://learn.wordpress.org/lesson/theme-json-in-classic-themes/)). In a Go child theme it replaced Go's font sizes with core's (Large: 24px → 36px), added layout rules, and its section styles lost a specificity contest with Go's button CSS, which left button text invisible. Section styles, palette and presets all work without it, so we keep Go in charge of layout and typography.

## Switching themes later

Saved content contains only palette names and `is-style-section-N` classes, the same names Twenty Twenty-Five and Red Dragon Portfolio use. After a switch, sections keep a styled look in those themes. Two caveats are tracked in [ROADMAP.md](ROADMAP.md): pattern images are served from this theme's folder, and the black photo scrim is a fixed color.

## Development

This site runs in [WordPress Studio](https://wordpress.studio/). `WP_DEVELOPMENT_MODE` is set to `theme` in `wp-config.php` so pattern changes show up without clearing caches.

```bash
# Contrast audit: every design style × scheme, exits with an error on any failure
studio wp eval-file wp-content/themes/simple-portfolio/bin/contrast-audit.php
studio wp eval-file wp-content/themes/simple-portfolio/bin/contrast-audit.php -- --verbose
```

`bin/contrast-check.js` checks a *rendered* page: paste it into the browser console (front end or editor) to list any text below AA on its real background.

### Layout

```
functions.php          loads inc/*
inc/contrast.php       WCAG luminance, ratio, readable_text(), mix()
inc/color-schemes.php  Oneonta schemes, palette lock, active color resolution
inc/sections.php       section styles, contrast guard, CSS variable output
inc/block-styles.php   Display, Subtitle, Annotation, Checkmark list, Pill terms
inc/patterns.php       pattern categories; hides core patterns
assets/css/colors.css  maps computed colors onto Go's CSS variables
patterns/              35 patterns ported from Red Dragon Portfolio
bin/                   contrast audit tools
```

## Credits

Ed Beck, Jessie Reed, & Ava Lebid. Based on Red Dragon Portfolio, which was based on Twenty Twenty-Five. Parent theme: Go by GoDaddy. GPLv2 or later.
