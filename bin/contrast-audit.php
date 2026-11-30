<?php
/**
 * Contrast audit for every Go design style × built-in color scheme.
 *
 * Usage (from the site root):
 *   studio wp eval-file wp-content/themes/simple-portfolio/bin/contrast-audit.php
 *   studio wp eval-file wp-content/themes/simple-portfolio/bin/contrast-audit.php verbose
 *
 * For each scheme it checks:
 *   - The colors Go renders from the scheme (body text, headings, links,
 *     button text, text on tertiary, header text). The theme does not change
 *     these, so the scheme's own colors have to pass.
 *   - The section colors this theme computes, including social icons.
 *
 * Colors a student picks themselves in the Customizer are not checked: they
 * are shown exactly as picked. Header and footer text that Go's design-style
 * CSS supplies (when a scheme sets no text color) is not in the scheme data;
 * check those rendered with bin/contrast-check.js.
 *
 * Text needs 4.5:1; pairs labeled "(3:1)" are graphics (WCAG 1.4.11).
 * Exits with an error if any pair fails.
 *
 * @package Simple_Portfolio
 */

use function Simple_Portfolio\Contrast\ratio;
use function Simple_Portfolio\Sections\palette;
use const Simple_Portfolio\Contrast\AA_TEXT;

if ( ! function_exists( 'Simple_Portfolio\\Sections\\palette' ) ) {
	WP_CLI::error( 'Activate the Simple Portfolio theme first.' );
}

$verbose = in_array( 'verbose', $args ?? array(), true );
$styles  = \Go\Core\get_available_design_styles();
$fails   = 0;
$checked = 0;

foreach ( $styles as $style_slug => $style ) {
	foreach ( $style['color_schemes'] as $scheme ) {
		$p = palette(
			array(
				'design_style'      => $style_slug,
				'primary'           => $scheme['primary'],
				'secondary'         => $scheme['secondary'],
				'tertiary'          => $scheme['tertiary'],
				'background'        => $scheme['background'],
				// Go's Customizer copies these from the scheme when one is chosen.
				'header_background' => $scheme['header_background'] ?? '',
				'footer_background' => $scheme['footer_background'] ?? '',
				'header_text'       => $scheme['header_text'] ?? '',
			)
		);
		$c  = $p['colors'];
		$id = "{$style['label']} / {$scheme['label']}";

		// What Go renders from the scheme.
		$pairs = array(
			'body text'        => array( $c['text'], $c['background'] ),
			'headings'         => array( $c['heading'], $c['background'] ),
			'links'            => array( $c['primary'], $c['background'] ),
			'button text'      => array( '#ffffff', $c['primary'] ),
			'text on tertiary' => array( $c['text'], $c['tertiary'] ),
		);
		if ( ! empty( $scheme['header_background'] ) && ! empty( $scheme['header_text'] ) ) {
			$pairs['header text'] = array( $scheme['header_text'], $scheme['header_background'] );
		}

		// What this theme computes for its section styles.
		foreach ( $p['sections'] as $n => $s ) {
			$pairs[ "section-$n text" ]              = array( $s['fg'], $s['bg'] );
			$pairs[ "section-$n button" ]            = array( $s['button-text'], $s['button-bg'] );
			$pairs[ "section-$n button hover" ]      = array( $s['button-text'], $s['button-hover'] );
			$pairs[ "section-$n icon circle (3:1)" ] = array( $s['icon-bg'], $s['bg'] );
			$pairs[ "section-$n icon glyph" ]        = array( $s['icon-fg'], $s['icon-bg'] );
		}

		foreach ( $pairs as $label => $pair ) {
			++$checked;
			$r   = ratio( $pair[0], $pair[1] );
			$min = str_ends_with( $label, '(3:1)' ) ? 3.0 : AA_TEXT;
			$msg = sprintf( '%s — %s: %s on %s = %.2f', $id, $label, $pair[0], $pair[1], $r );
			if ( $r < $min ) {
				++$fails;
				WP_CLI::warning( $msg );
			} elseif ( $verbose ) {
				WP_CLI::log( "  ok  $msg" );
			}
		}
	}
}

if ( $fails ) {
	WP_CLI::error( "$fails of $checked color pairs fail WCAG AA." );
}
WP_CLI::success( "All $checked color pairs pass WCAG AA in every design style and built-in scheme." );
