# Roadmap

Issues to work through one at a time. Each heading is written to be pasted into a GitHub issue.

## Done in 0.1.0

- Go child theme scaffold, no theme.json (decision and test results in README)
- SUNY Oneonta color schemes in every Go design style; Oneonta Red default
- Five section styles (`is-style-section-1` … `-5`) driven by Customizer colors
- Contrast guard for page text, headings, links, buttons, header, footer, social icons and sections
- 35 patterns ported from Red Dragon Portfolio with no hardcoded colors; all validate in the editor
- Block styles: Display, Subtitle, Annotation, Checkmark list, Pill-shaped terms
- Contrast tools: `bin/contrast-audit.php` (all schemes) and `bin/contrast-check.js` (rendered page)

## Done in 0.2.0

- Replaced the four generic Oneonta schemes with one or two per design style, each modeled on how a Go scheme in that style uses color (Brick, Bronze, Blush, Champagne, Forest, Frolic, Coral)
- Dropped Oneonta Blue and Charcoal schemes: those colors are accents in the brand, not a basis
- Choosing a design style now selects its Oneonta scheme instead of Go's first scheme
- All Oneonta schemes pass AA natively; the contrast guard does not need to adjust them

## Pattern fixes (after 0.2.0)

- Pattern layout: groups now constrain their content like a block theme (content and wide widths follow Go's design style), full-width sections get side padding matching Go's header, stacked sections touch, and wide blocks inside a section use the 1.2rem block gap instead of Go's page-level margin. The editor matches the front end.
- LinkedIn clone: profile card now joins the banner (inner blocks no longer need wide/full alignment)
- Bio, Small portrait, Contact: removed hard-coded side padding so they use the shared padding
- Post grids (Recent Projects) no longer indented by Go's list margin

- Large Banner Image and text: white text on the photo again (the pattern was marked as a light cover). Covers with a black scrim of 60% or more now keep white text even if the editor guesses "light" after a photo swap.

- LinkedIn clone: the round portrait rises halfway into the banner (Red Dragon's rule set `top` without a position, so it never moved), and the card's content fills the card. Groups with the default (flow) layout now let content fill the group instead of Go's centered text column.

- Editor spacing: blocks inside groups and columns are spaced by the 1.2rem block gap in the editor, as on the front end (Go's editor styles had removed it, so paragraphs touched). Portrait with intro paragraph keeps Red Dragon's design: the intro text is bottom-aligned with the name under the portrait.

- Social icons in sections: circled icons no longer use brand colors (Instagram pink on Oneonta red). Each section gets icon colors from the guard: the button color when it stands out from the section at 3:1 (WCAG non-text contrast), otherwise the section's text color, with a glyph at 4.5:1 against the circle. Colors a student picks for the block are kept. The contrast audit now checks both pairs.

- Editor colors: Go adds its Customizer CSS (colors, fonts, spacing) to the outer admin page with JavaScript, so it never reached the editor canvas, which is an iframe. The theme now prints it inside the canvas, and the editor gets the page background and link colors, so post titles and other links match the front end instead of the admin's blue.

- Alt text: 22 pattern images had empty alt text. Each now describes its sample photo (translatable), so it stays accurate if a student keeps the photo. Placeholders like "Describe your photo" were rejected: they would be read aloud if left in, and WordPress replaces the alt text anyway when a student swaps the photo. Cover background photos stay decorative (`alt=""`).

All pattern fixes from the inspection are done. Still noticed: Go's heading sizes grow with the viewport, so headings look smaller in the narrower editor canvas than on the front end.

## Open issues

### 1. Confirm Oneonta color values with Marketing & Communications
The style guide's RGB values don't match its hex values for most colors. Tertiary Dark Gray is the biggest gap: hex `#515151` vs RGB 128, 130, 133 (≈ `#808285`). We use the hex values. Also confirm the two accessibility adjustments: gold deepened to `#866300` for link text (Traditional / Oneonta Gold) and Light Gray lightened to `#D6D6D4` (Welcoming).

### 2. Remind students to write alt text
Pattern images now describe their sample photos (see "Alt text" above). When a student replaces a photo, WordPress takes the alt text from that image's Media Library entry, which is empty unless they wrote one, and it never warns about missing alt text. Consider an editor notice, or a pre-publish check, that lists images without alt text.

### 3. Decide what to do with Go's schemes that fail on their own
Apricot, Bronze, Coral and Organic fail AA for links and button text in plain Go. The guard fixes them now, so links become darker than the swatch suggests. Options: keep as-is, hide those schemes, or replace them with adjusted versions.

### 4. Tell students when the guard overrides their color
If a student picks a header text color, footer color or custom primary that fails contrast, the guard quietly uses a readable color instead. Consider a Customizer notice explaining what changed.

### 5. Instant Customizer preview for colors
Section colors are computed in PHP, so color changes in the Customizer reload the preview instead of updating live. Port the contrast logic to JS for instant preview.

### 6. Pattern images live in the theme folder
Patterns load images from `simple-portfolio/assets/images/`. If a student switches themes or deletes this one, any image they never replaced breaks. Options: import the images into the Media Library on activation, or use clearly temporary placeholder images.

### 7. Keep text on photos readable after students edit covers
Pattern covers use a 60% black scrim, which guarantees AA for white text. A student can lower the overlay in the editor. Consider enforcing a minimum when a cover contains text, or adding a block notice.

### 8. Go surfaces that use the tertiary color
In some combinations (Playful + Oneonta Red & Gold or Charcoal, Welcoming + Oneonta Blue & Gold), Go's own text on a tertiary background is below 4.5:1. Find where Go uses tertiary as a background (outside our sections) and add it to the guard.

### 9. Social icon contrast outside sections
Social Icons "logos only" use brand colors outside sections. Check them against 3:1 (non-text contrast) on each background, or default them to the text color.

### 10. Red Dragon pieces not ported
- Header and footer patterns (19): Go handles these with Customizer header/footer variations.
- Template patterns (archive/home/single/search): Full Site Editing only.
- Post-format block binding, "Cursive" text style and bundled fonts: Go has its own font controls.

Review whether any of these are still needed.

### 11. Dark color scheme
Add an Oneonta dark scheme (black background). The guard already handles text, but test Go's header, menus, forms and comments on a dark background.

### 12. Release packaging
Add `screenshot.png`, a `readme.txt`, and a zip/release process (a GitHub Action or `git archive`) for installing on student sites. Students also need Go installed.
