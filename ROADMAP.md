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

## Go's own schemes

- Apricot, Bronze, Coral and Organic failed AA in plain Go. Their main color (and Coral's and Organic's header and footer) is now a deeper version of the same hue that passes, so the guard no longer turns their links near-black. Saved Customizer colors from the old values are updated too. The contrast audit now also checks Go's own header text.

## Contrast guard removed

- The theme no longer overrides colors a student picks in the Customizer (page text, headings, links, button text, header, footer, social icons). Overriding them made the Customizer feel broken: a student changed a color and nothing happened. Every built-in scheme passes AA on its own, so students who pick a scheme are unaffected. Section colors are still computed, since sections are the theme's own. The contrast audit now checks the built-in schemes as Go renders them, plus the sections.

## Less pink

- Pale red tints read as pink and appeared in nearly every Oneonta scheme. Section 3 ("Primary Tint", renamed "Light Gray") is now a neutral gray in every scheme, built from the page background so it works with any palette. The red schemes (Brick, Modern, Trendy, Playful Red & Gold) use a light Oneonta Blue tint `#EAF2F6` as tertiary. A per-scheme Section 3 color was considered and rejected: students couldn't see or change it in the Customizer, and it wouldn't follow their own colors.
- Still light pink: Section 2 ("Secondary Tint") in schemes whose secondary is a red (Oneonta Gold, Modern, Trendy, Welcoming). Changing it means changing those schemes' secondary color.

## Edge-to-edge photo banners

- Background Image and textbox and Large Banner Image and text: the photo now reaches the page edges, as in Red Dragon. WordPress only prints the rule that pulls a full-width block out of a padded full-width section for block themes; the theme now adds it (front end and editor). Section-colored banners keep their content at the wide width; the LinkedIn clone stays a card.

## Section style names

- Section styles are labeled "Style 1" … "Style 5" in the editor, matching Twenty Twenty-Five (same classes, `is-style-section-1` … `-5`).

## Modern / Oneonta Red colors

- Primary Secondary Red `#A6192E`, secondary Official Red `#CC0025`, tertiary Oneonta Light Gray `#CBCBC9` (was Official Red, a lighter red and the blue tint). Style 2 is still a light pink tint of the secondary red.

## Release packaging (0.3.0)

- `screenshot.png`, a WordPress `readme.txt` with install steps and changelog, and version 0.3.0.
- `sh bin/build-zip.sh` builds `simple-portfolio-<version>.zip` from the last commit with `git archive`; `.gitattributes` leaves out development files (`bin/`, `.github/`, README, ROADMAP, AGENTS, CLAUDE).
- Pushing a version tag (`v0.3.0`) runs `.github/workflows/release.yml`, which attaches the zip to a GitHub release.
- Still to confirm: licensing for the SUNY Oneonta photos and logo in `assets/images/` before sharing the theme.

## Open issues

### 1. Instant Customizer preview for colors
Section colors are computed in PHP, so color changes in the Customizer reload the preview instead of updating live. Port the contrast logic to JS for instant preview.

### 2. Pattern images live in the theme folder
Patterns load images from `simple-portfolio/assets/images/`. If a student switches themes or deletes this one, any image they never replaced breaks. Options: import the images into the Media Library on activation, or use clearly temporary placeholder images.

### 3. Keep text on photos readable after students edit covers
Pattern covers use a 60% black scrim, which guarantees AA for white text. A student can lower the overlay in the editor. Consider enforcing a minimum when a cover contains text, or adding a block notice.

### 4. Go surfaces that use the tertiary color
In some combinations (Playful + Oneonta Red & Gold or Charcoal, Welcoming + Oneonta Blue & Gold), Go's own text on a tertiary background is below 4.5:1. The audit now checks body text on tertiary for every built-in scheme and passes; find where else Go uses tertiary as a background (outside our sections) and add those pairs to the audit.

### 5. Social icon contrast outside sections
Social Icons "logos only" use brand colors outside sections. Check them against 3:1 (non-text contrast) on each background, or default them to the text color.
