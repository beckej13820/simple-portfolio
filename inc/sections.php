<?php
/**
 * Section styles.
 *
 * Section styles are block styles ("is-style-section-1" … "-5") for Group,
 * Columns, Column and Cover blocks. The class names match Twenty Twenty-Five
 * and Red Dragon Portfolio, so content keeps its section styling after a
 * switch to those themes.
 *
 * Every background is derived from Go's Customizer colors, and the text,
 * link, heading, button and icon colors on it are chosen here so they meet
 * WCAG AA on that background, whatever colors a student picks. This is the
 * only place the theme computes colors: page, header and footer colors are
 * left exactly as the student sets them in the Customizer.
 *
 * @package Simple_Portfolio
 */

namespace Simple_Portfolio\Sections;

use function Simple_Portfolio\Colors\active_colors;
use function Simple_Portfolio\Contrast\mix;
use function Simple_Portfolio\Contrast\ratio;
use function Simple_Portfolio\Contrast\readable_text;
use const Simple_Portfolio\Contrast\AA_TEXT;

defined( 'ABSPATH' ) || exit;

/**
 * Section definitions: label and how to derive the background.
 *
 * @return array
 */
function definitions() {
	// Labels match Twenty Twenty-Five's section styles ("Style 1" … "Style 5"),
	// which use the same class names.
	return array(
		1 => array(
			'label' => __( 'Style 1', 'simple-portfolio' ),
			'bg'    => static function ( $c ) {
				return $c['tertiary'];
			},
		),
		2 => array(
			'label' => __( 'Style 2', 'simple-portfolio' ),
			'bg'    => static function ( $c ) {
				return mix( $c['secondary'], $c['background'], 0.1 );
			},
		),
		3 => array(
			// A neutral gray, not a primary tint: with a red primary, a tint was
			// pink, and pink ended up in nearly every Oneonta scheme. Derived from
			// the page background so it works with any palette a student picks.
			'label' => __( 'Style 3', 'simple-portfolio' ),
			'bg'    => static function ( $c ) {
				return mix( '#000000', $c['background'], 0.06 );
			},
		),
		4 => array(
			'label' => __( 'Style 4', 'simple-portfolio' ),
			'bg'    => static function ( $c ) {
				return $c['primary'];
			},
		),
		5 => array(
			'label' => __( 'Style 5', 'simple-portfolio' ),
			'bg'    => static function ( $c ) {
				return $c['secondary'];
			},
		),
	);
}

/**
 * Pick a hover background that keeps the button text readable.
 *
 * @param string   $text       Button text color.
 * @param string   $current_bg Button background.
 * @param string[] $candidates Preferred hover backgrounds.
 * @return string
 */
function hover_background( $text, $current_bg, array $candidates ) {
	$candidates[] = mix( $current_bg, '#000000', 0.8 );
	$candidates[] = mix( $current_bg, '#ffffff', 0.8 );
	foreach ( $candidates as $candidate ) {
		if ( strtolower( $candidate ) !== strtolower( $current_bg ) && ratio( $text, $candidate ) >= AA_TEXT ) {
			return $candidate;
		}
	}
	return $current_bg;
}

/**
 * Compute the section colors.
 *
 * Page, header and footer colors are left to Go: students get exactly the
 * colors they pick. Section styles are this theme's own, so their text,
 * button and icon colors are chosen here to be readable on each section
 * background, whatever the palette.
 *
 * @param array|null $override Explicit colors (see active_colors()).
 * @return array{colors: array, sections: array} The active colors and each section's colors.
 */
function palette( $override = null ) {
	$c = active_colors( $override );

	$sections = array();
	foreach ( definitions() as $n => $def ) {
		$bg = call_user_func( $def['bg'], $c );
		// Tints keep the page's text color; solid sections prefer white, as Go does.
		$prefer = in_array( $n, array( 4, 5 ), true )
			? array( '#ffffff', $c['background'], $c['text'], $c['heading'] )
			: array( $c['text'], $c['heading'], $c['background'], $c['secondary'] );
		$fg     = readable_text( $bg, $prefer );

		// Buttons: the brand's primary button, unless the section *is* primary.
		$button_bg   = ( strtolower( $bg ) === strtolower( $c['primary'] ) ) ? $fg : $c['primary'];
		$button_text = readable_text( $button_bg, array( '#ffffff', $c['background'], $bg ) );

		// Social icon circles: the button color if it stands out from the section
		// (3:1, WCAG non-text contrast), otherwise the section's text color with the
		// section color as the glyph (already 4.5:1 apart).
		$icon_bg = ratio( $button_bg, $bg ) >= 3 ? $button_bg : $fg;
		$icon_fg = $icon_bg === $button_bg ? $button_text : readable_text( $fg, array( $bg, '#ffffff', '#111111' ) );

		$sections[ $n ] = array(
			'bg'           => $bg,
			'fg'           => $fg,
			'button-bg'    => $button_bg,
			'button-text'  => $button_text,
			'button-hover' => hover_background( $button_text, $button_bg, array( $fg ) ),
			'icon-bg'      => $icon_bg,
			'icon-fg'      => $icon_fg,
		);
	}

	return array(
		'colors'   => $c,
		'sections' => $sections,
	);
}

/**
 * Build the custom-property CSS for the current colors.
 *
 * @return string
 */
function variables_css() {
	$p   = palette();
	$css = ':root,.editor-styles-wrapper{';
	foreach ( $p['sections'] as $n => $s ) {
		foreach ( $s as $key => $value ) {
			$css .= "--sp--section-{$n}--{$key}:{$value};";
		}
	}
	$css .= '}';

	return $css;
}

/**
 * Register the section styles.
 */
function register_section_styles() {
	foreach ( definitions() as $n => $def ) {
		register_block_style(
			array( 'core/group', 'core/columns', 'core/column', 'core/cover' ),
			array(
				'name'  => 'section-' . $n,
				'label' => $def['label'],
			)
		);
	}
}
add_action( 'init', __NAMESPACE__ . '\\register_section_styles' );

/**
 * Load the section stylesheet (front end and editor canvas).
 */
function enqueue_styles() {
	$deps = wp_style_is( 'go-style', 'registered' ) ? array( 'go-style' ) : array();

	wp_enqueue_style(
		'simple-portfolio-colors',
		get_theme_file_uri( 'assets/css/colors.css' ),
		$deps,
		SIMPLE_PORTFOLIO_VERSION
	);
	wp_add_inline_style( 'simple-portfolio-colors', variables_css() );
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\\enqueue_styles', 20 );
add_action( 'enqueue_block_assets', __NAMESPACE__ . '\\enqueue_styles' );

/**
 * Section colors are computed in PHP, so Customizer color changes need a
 * preview refresh to update them.
 *
 * @param \WP_Customize_Manager $wp_customize Customizer.
 */
function refresh_color_previews( $wp_customize ) {
	foreach ( array( 'color_scheme', 'primary_color', 'secondary_color', 'tertiary_color', 'background_color', 'design_style' ) as $id ) {
		$setting = $wp_customize->get_setting( $id );
		if ( $setting ) {
			$setting->transport = 'refresh';
		}
	}
}
add_action( 'customize_register', __NAMESPACE__ . '\\refresh_color_previews', 20 );
