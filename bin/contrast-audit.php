<?php
/**
 * Contrast audit for every Go design style × color scheme.
 *
 * Usage (from the site root):
 *   studio wp eval-file wp-content/themes/simple-portfolio/bin/contrast-audit.php
 *   studio wp eval-file wp-content/themes/simple-portfolio/bin/contrast-audit.php verbose
 *
 * For each combination it reports:
 *   - "Go alone": pairs that fail WCAG AA in plain Go (no guard).
 *   - "Theme":    every pair Simple Portfolio outputs. These must all pass;
 *                 the script exits with an error if any do not.
 *
 * @package Simple_Portfolio
 */

use function Simple_Portfolio\Contrast\ratio;
use function Simple_Portfolio\Sections\palette;
use const Simple_Portfolio\Contrast\AA_TEXT;

if ( ! function_exists( 'Simple_Portfolio\\Sections\\palette' ) ) {
	WP_CLI::error( 'Activate the Simple Portfolio theme first.' );
}

$verbose      = in_array( 'verbose', $args ?? array(), true );
$styles       = \Go\Core\get_available_design_styles();
$theme_fails  = 0;
$go_fail_rows = array();

$fmt = static function ( $a, $b ) {
	return sprintf( '%.2f', ratio( $a, $b ) );
};

foreach ( $styles as $style_slug => $style ) {
	foreach ( $style['color_schemes'] as $scheme_slug => $scheme ) {
		$override = array(
			'design_style' => $style_slug,
			'primary'      => $scheme['primary'],
			'secondary'    => $scheme['secondary'],
			'tertiary'     => $scheme['tertiary'],
			'background'   => $scheme['background'],
			// Go's Customizer copies these from the scheme when one is chosen.
			'header_background' => $scheme['header_background'] ?? '',
			'footer_background' => $scheme['footer_background'] ?? '',
			'header_text'       => $scheme['header_text'] ?? '',
		);
		$p   = palette( $override );
		$g   = $p['global'];
		$raw = $g['raw'];
		$id  = "{$style['label']} / {$scheme['label']}";

		// What plain Go would render.
		$go_pairs = array(
			'body text'        => array( $raw['text'], $raw['background'] ),
			'headings'         => array( $raw['heading'], $raw['background'] ),
			'links (primary)'  => array( $raw['primary'], $raw['background'] ),
			'button text'      => array( '#ffffff', $raw['primary'] ),
			'text on tertiary' => array( $raw['text'], $raw['tertiary'] ),
		);
		if ( ! empty( $scheme['header_background'] ) && ! empty( $scheme['header_text'] ) ) {
			$go_pairs['header text'] = array( $scheme['header_text'], $scheme['header_background'] );
		}
		foreach ( $go_pairs as $label => $pair ) {
			if ( ratio( $pair[0], $pair[1] ) < AA_TEXT ) {
				$go_fail_rows[] = array( $id, $label, $pair[0] . ' on ' . $pair[1], $fmt( $pair[0], $pair[1] ) );
			}
		}

		// What this theme renders.
		$theme_pairs = array(
			'body text'         => array( $g['text'], $raw['background'] ),
			'headings'          => array( $g['heading'], $raw['background'] ),
			'links'             => array( $g['link'], $raw['background'] ),
			'button'            => array( $g['button-text'], $g['button-bg'] ),
			'button hover'      => array( $g['button-text'], $g['button-hover'] ),
			'header'            => array( $g['header-text'], $g['header-bg'] ),
			'footer'            => array( $g['footer-text'], $g['footer-bg'] ),
			'footer headings'   => array( $g['footer-heading'], $g['footer-bg'] ),
			'social icons'      => array( $g['social'], $g['footer-bg'] ),
		);
		foreach ( $p['sections'] as $n => $s ) {
			$theme_pairs[ "section-$n text" ]         = array( $s['fg'], $s['bg'] );
			$theme_pairs[ "section-$n button" ]       = array( $s['button-text'], $s['button-bg'] );
			$theme_pairs[ "section-$n button hover" ] = array( $s['button-text'], $s['button-hover'] );
			// Social icons: the circle needs 3:1 against the section (non-text), the glyph 4.5:1 against the circle.
			$theme_pairs[ "section-$n icon circle (3:1)" ] = array( $s['icon-bg'], $s['bg'] );
			$theme_pairs[ "section-$n icon glyph" ]        = array( $s['icon-fg'], $s['icon-bg'] );
		}

		foreach ( $theme_pairs as $label => $pair ) {
			$min = str_ends_with( $label, '(3:1)' ) ? 3.0 : AA_TEXT;
			$ok  = ratio( $pair[0], $pair[1] ) >= $min;
			if ( ! $ok ) {
				++$theme_fails;
				WP_CLI::warning( "$id — $label: {$pair[0]} on {$pair[1]} = " . $fmt( $pair[0], $pair[1] ) );
			} elseif ( $verbose ) {
				WP_CLI::log( "  ok  $id — $label: {$pair[0]} on {$pair[1]} = " . $fmt( $pair[0], $pair[1] ) );
			}
		}

		if ( $verbose ) {
			$changes = array();
			foreach ( array( 'text', 'heading' ) as $k ) {
				if ( $g[ $k ] !== $raw[ $k ] ) {
					$changes[] = "$k {$raw[$k]} → {$g[$k]}";
				}
			}
			if ( $g['link'] !== $raw['primary'] ) {
				$changes[] = "links {$raw['primary']} → {$g['link']}";
			}
			if ( '#ffffff' !== $g['button-text'] ) {
				$changes[] = "button text #ffffff → {$g['button-text']}";
			}
			if ( $changes ) {
				WP_CLI::log( "  guard adjusted $id: " . implode( '; ', $changes ) );
			}
		}
	}
}

WP_CLI::log( '' );
WP_CLI::log( 'Pairs that fail AA in plain Go (fixed by this theme\'s contrast guard):' );
if ( $go_fail_rows ) {
	WP_CLI\Utils\format_items(
		'table',
		array_map(
			static function ( $r ) {
				return array_combine( array( 'scheme', 'pair', 'colors', 'ratio' ), $r );
			},
			$go_fail_rows
		),
		array( 'scheme', 'pair', 'colors', 'ratio' )
	);
} else {
	WP_CLI::log( '  none' );
}

WP_CLI::log( '' );
if ( $theme_fails ) {
	WP_CLI::error( "$theme_fails color pair(s) output by Simple Portfolio fail WCAG AA." );
}
WP_CLI::success( 'Every color pair output by Simple Portfolio meets WCAG AA (4.5:1) in every design style and scheme.' );
