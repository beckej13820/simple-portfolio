<?php
/**
 * WCAG 2.x contrast helpers.
 *
 * Used to pick readable text colors for any background a student chooses,
 * and by bin/contrast-audit.php to check every color scheme.
 *
 * @package Simple_Portfolio
 */

namespace Simple_Portfolio\Contrast;

defined( 'ABSPATH' ) || exit;

/** WCAG AA minimum for normal-size text. */
const AA_TEXT = 4.5;

/**
 * Normalize a hex string to #rrggbb, or return null if invalid.
 *
 * @param string $hex Hex color (#rgb or #rrggbb, hash optional).
 * @return string|null
 */
function normalize( $hex ) {
	$hex = ltrim( trim( (string) $hex ), '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	return preg_match( '/^[0-9a-f]{6}$/i', $hex ) ? '#' . strtolower( $hex ) : null;
}

/**
 * Hex to [r, g, b] (0–255).
 *
 * @param string $hex Hex color.
 * @return int[]
 */
function to_rgb( $hex ) {
	$hex = ltrim( normalize( $hex ) ?? '#000000', '#' );
	return array_map( 'hexdec', str_split( $hex, 2 ) );
}

/**
 * [r, g, b] to #rrggbb.
 *
 * @param array $rgb RGB channels.
 * @return string
 */
function to_hex( array $rgb ) {
	return '#' . implode(
		'',
		array_map(
			static function ( $c ) {
				return str_pad( dechex( (int) max( 0, min( 255, round( $c ) ) ) ), 2, '0', STR_PAD_LEFT );
			},
			$rgb
		)
	);
}

/**
 * Mix $amount (0–1) of $color into $base, matching CSS color-mix(in srgb, ...).
 *
 * @param string $color  Hex color to mix in.
 * @param string $base   Hex base color.
 * @param float  $amount Share of $color.
 * @return string Hex.
 */
function mix( $color, $base, $amount ) {
	$a = to_rgb( $color );
	$b = to_rgb( $base );
	return to_hex(
		array(
			$a[0] * $amount + $b[0] * ( 1 - $amount ),
			$a[1] * $amount + $b[1] * ( 1 - $amount ),
			$a[2] * $amount + $b[2] * ( 1 - $amount ),
		)
	);
}

/**
 * WCAG relative luminance.
 *
 * @param string $hex Hex color.
 * @return float
 */
function luminance( $hex ) {
	$channels = array_map(
		static function ( $c ) {
			$c /= 255;
			return $c <= 0.04045 ? $c / 12.92 : pow( ( $c + 0.055 ) / 1.055, 2.4 );
		},
		to_rgb( $hex )
	);
	return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
}

/**
 * WCAG contrast ratio between two colors.
 *
 * @param string $a Hex color.
 * @param string $b Hex color.
 * @return float
 */
function ratio( $a, $b ) {
	$la = luminance( $a );
	$lb = luminance( $b );
	return ( max( $la, $lb ) + 0.05 ) / ( min( $la, $lb ) + 0.05 );
}

/**
 * Pick a readable text color for a background.
 *
 * Tries the preferred colors in order and returns the first that meets AA.
 * Falls back to pure black or white, one of which always clears 4.5:1.
 *
 * @param string   $background Hex background.
 * @param string[] $preferred  Candidate text colors, most preferred first.
 * @return string Hex.
 */
function readable_text( $background, array $preferred = array() ) {
	foreach ( $preferred as $candidate ) {
		if ( normalize( $candidate ) && ratio( $candidate, $background ) >= AA_TEXT ) {
			return normalize( $candidate );
		}
	}
	foreach ( array( '#ffffff', '#111111' ) as $candidate ) {
		if ( ratio( $candidate, $background ) >= AA_TEXT ) {
			return $candidate;
		}
	}
	return ratio( '#000000', $background ) >= ratio( '#ffffff', $background ) ? '#000000' : '#ffffff';
}
