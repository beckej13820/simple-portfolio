# Agent instructions: Simple Portfolio

Simple Portfolio is a child theme of **Go** (a classic theme) for SUNY Oneonta
student portfolios. It replaces the full-site-editing theme Red Dragon Portfolio,
which students found too complex. Students set colors in Go's Customizer; the
theme ports Red Dragon's patterns and keeps every color combination accessible.

Read these before starting work:

- `README.md`: how colors, section styles and layout work, and what is contrast-checked.
- `ROADMAP.md`: what is done, open issues, and decisions already made.

The site runs in WordPress Studio. Run every WP-CLI command as `studio wp …`,
never bare `wp` (see `STUDIO.md` at the site root). The theme folder is its own
git repository: https://github.com/beckej13820/simple-portfolio

## Rules that don't change

1. **No theme.json.** A child theme.json replaced Go's font sizes and lost to
   Go's button CSS. Settings the patterns need are merged in PHP through the
   `wp_theme_json_data_theme` filter (`inc/layout.php`), layout keys only.
2. **No hard-coded colors in patterns.** Patterns use only the section styles
   (`is-style-section-1` … `-5`) and Go's palette slugs (primary, secondary,
   tertiary), so they follow the Customizer and survive a switch to another
   theme.
3. **WCAG AA in every design style and built-in color scheme, verified by
   measuring.** Text needs 4.5:1; non-text graphics such as icon circles need
   3:1. Never assume a color works: run the audit (below) and measure rendered
   pages. Colors a student picks in the Customizer are shown exactly as picked;
   never override them (a contrast "guard" that did was removed because it
   made the Customizer feel broken). Only colors the theme itself invents,
   such as section text, are computed for contrast.
4. **Don't change WordPress's default behavior.** No editor notices,
   pre-publish checks or changed core workflows. Styling and patterns only;
   cover gaps with student guidance instead. (An alt text reminder was declined
   for this reason.)
5. **Keep the original designs.** Fix spacing, alignment and contrast, but ask
   before changing how a Red Dragon pattern looks.
6. **Build on Go, don't fight it.** Override Go through its CSS variables and
   hooks in this child theme. Never edit Go, WordPress core, `wp-content/db.php`
   or the SQLite must-use plugin.

## Workflow

- Work on **one ROADMAP issue at a time**, each on its own branch
  (`fix/…` for code, `docs/…` for documentation).
- Commit on the branch, then stop and ask. When the user says "Merge and push":
  `git checkout main && git merge --ff-only <branch> && git push origin main`.
- Never commit to main directly, and never push without being asked.
- Update `ROADMAP.md` in the same branch: move finished work to the done list,
  and record decisions (including things decided *not* to build).
- If a change needs a design decision, ask before building it, with a
  recommendation.
- The `gh` CLI is not installed; the user creates GitHub issues and pull
  requests in the browser.
- Write README and ROADMAP text in plain language; readers include faculty and
  students, not just developers.

## Checking your work

```bash
# Contrast audit: every design style × scheme; must print "Success"
studio wp eval-file wp-content/themes/simple-portfolio/bin/contrast-audit.php
studio wp eval-file wp-content/themes/simple-portfolio/bin/contrast-audit.php verbose

# Rebuild the "Inspect: …" pages (one per pattern category, every pattern inserted)
studio wp eval-file wp-content/themes/simple-portfolio/bin/inspection-pages.php
```

- After any **color** change: run the contrast audit. Add new color pairs to
  the audit when you add new colored elements.
- After any **pattern** change: rebuild the inspection pages, open them in the
  editor, and confirm no block is invalid:
  `wp.data.select('core/block-editor').getBlocks()` → check `isValid`, including
  inner blocks.
- For **layout or rendering** changes: check both the front end and the editor,
  and a phone width (390px) with no horizontal scrolling. Prefer measuring with
  the DOM (`getBoundingClientRect`, `getComputedStyle`) over screenshots;
  front-end screenshots don't always reflect scrolling.
- `bin/contrast-check.js`: paste into the browser console on any rendered page
  to list text below AA on its real background.
- Get the site URL from `studio status`; don't hard-code the port.
- Releases: bump `Version` (style.css) and `Stable tag` (readme.txt) together;
  `sh bin/build-zip.sh` builds the zip. Pushing a `v*` tag publishes a GitHub
  release, so only tag when the user asks.
- If you change a site setting to test something (e.g. a Customizer theme
  mod), put it back afterwards and say so.

## Things that are easy to get wrong

- **The editor canvas is an iframe.** Go adds its Customizer CSS (color, font
  and spacing variables) to the outer admin page with JavaScript, so this theme
  prints it inside the iframe (`inc/layout.php`). Editor-only CSS lives in
  `assets/css/editor.css`, loaded with `add_editor_style` after Go's.
- **Go's CSS is very specific** (e.g. `[class*=__inner-container] > *:not(…)`
  with up to 12 `:not()`s). Layout overrides use `html body …` and, where
  needed, `!important`, with a comment saying which Go rule they beat.
- **Stylesheet order matters.** On the front end, `enqueue_block_assets` fires
  before Go registers `go-style`, so front-end styles enqueue on
  `wp_enqueue_scripts` (priority 20) with `go-style` as a dependency.
- **Classic-theme layout:** WordPress doesn't print constrained-layout width
  rules for classic themes; `assets/css/layout.css` supplies them. In the
  editor, aligned blocks are wrapped in `.wp-block[data-align]`.
- **Section colors are computed in PHP** (`inc/sections.php`, helpers in
  `inc/contrast.php`) and printed as `--sp--section-*` variables;
  `assets/css/colors.css` maps them onto Go's variables inside each section.
  The Customizer preview reloads for palette changes because of this.
- **Pattern image URLs contain PHP** (`<?php echo esc_url( … ); ?>`), so naive
  regexes that stop at `>` cut `<img>` tags short. Alt text in patterns is
  translatable: `alt="<?php esc_attr_e( '…', 'simple-portfolio' ); ?>"`.
  Cover background images stay decorative (`alt=""`).
- `wp_strip_all_tags()` removes `<style>` elements *with their contents*; strip
  only the tags if you need the CSS.
- `WP_DEVELOPMENT_MODE` is `theme` in `wp-config.php`, so pattern edits show up
  without clearing caches.
