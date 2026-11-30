<?php
/**
 * SUNY Oneonta color schemes for Go's Customizer, plus resolution of the
 * active colors so other parts of the theme can check contrast.
 *
 * Colors come from the SUNY Oneonta University Style Guide (digital hex values):
 * https://suny.oneonta.edu/about/university-offices/marketing-and-communications/university-style-guide
 *
 * @package Simple_Portfolio
 */

namespace Simple_Portfolio\Colors;

defined( 'ABSPATH' ) || exit;

/** Official SUNY Oneonta digital colors. */
const ONEONTA = array(
	'official_red'  => '#cc0025',
	'secondary_red' => '#a6192e',
	'pivot_yellow'  => '#ffc72c',
	'blue'          => '#287da1',
	'green'         => '#7a9a01',
	'orange'        => '#e37c00',
	'light_gray'    => '#cbcbc9',
	'dark_gray'     => '#515151',
	'black'         => '#000000',
	'white'         => '#ffffff',
);

/**
 * The Oneonta color schemes added to every Go design style.
 *
 * Keys must not contain hyphens: Go's Customizer splits "style-scheme" on "-".
 *
 * Roles follow Go: primary = links and buttons, secondary = headings (in most
 * design styles), tertiary = light accent surfaces, background = page.
 *
 * @return array
 */
function oneonta_schemes() {
	return array(
		'oneonta_red'      => array(
			'label'      => __( 'Oneonta Red', 'simple-portfolio' ),
			'primary'    => ONEONTA['official_red'],
			'secondary'  => ONEONTA['black'],
			'tertiary'   => '#f1f1f0',
			'background' => ONEONTA['white'],
		),
		'oneonta_heritage' => array(
			'label'      => __( 'Oneonta Red & Gold', 'simple-portfolio' ),
			'primary'    => ONEONTA['secondary_red'],
			'secondary'  => ONEONTA['black'],
			'tertiary'   => ONEONTA['pivot_yellow'],
			'background' => ONEONTA['white'],
		),
		'oneonta_blue'     => array(
			'label'      => __( 'Oneonta Blue & Gold', 'simple-portfolio' ),
			'primary'    => ONEONTA['blue'],
			'secondary'  => ONEONTA['black'],
			'tertiary'   => '#fff4d5', // Pivot Yellow tint.
			'background' => ONEONTA['white'],
		),
		'oneonta_gray'     => array(
			'label'      => __( 'Oneonta Charcoal', 'simple-portfolio' ),
			'primary'    => ONEONTA['dark_gray'],
			'secondary'  => ONEONTA['black'],
			'tertiary'   => ONEONTA['light_gray'],
			'background' => ONEONTA['white'],
		),
	);
}

/**
 * Put the Oneonta schemes first in every Go design style.
 *
 * Both the Customizer and Go's front end read schemes from go_design_styles.
 *
 * @param array $styles Design styles.
 * @return array
 */
function add_oneonta_schemes_to_design_styles( $styles ) {
	foreach ( $styles as $slug => $style ) {
		$styles[ $slug ]['color_schemes'] = array_merge( oneonta_schemes(), (array) ( $style['color_schemes'] ?? array() ) );
	}
	return $styles;
}
add_filter( 'go_design_styles', __NAMESPACE__ . '\\add_oneonta_schemes_to_design_styles' );

add_filter(
	'go_default_color_scheme',
	static function () {
		return 'oneonta_red';
	}
);

/**
 * Keep block color pickers to the palette so students can't pick colors
 * that haven't been contrast-checked.
 */
add_action(
	'after_setup_theme',
	static function () {
		add_theme_support( 'disable-custom-colors' );
		add_theme_support( 'disable-custom-gradients' );
	},
	20
);

/**
 * Body text and heading colors that each Go design style hardcodes in its CSS.
 * 'primary' / 'secondary' mean the style uses that palette color.
 *
 * @return array
 */
function design_style_text_colors() {
	return array(
		'traditional' => array( 'text' => '#434a56', 'heading' => 'secondary' ), // hsl(218,12%,30%).
		'modern'      => array( 'text' => '#000000', 'heading' => '#000000' ),
		'trendy'      => array( 'text' => '#000000', 'heading' => '#000000' ),
		'welcoming'   => array( 'text' => 'primary', 'heading' => 'primary' ),
		'playful'     => array( 'text' => '#5a5d6c', 'heading' => '#323648' ), // hsl(230,9%,39%), hsl(229,18%,24%).
	);
}

/**
 * Resolve the colors currently in effect, the same way Go does.
 *
 * @param array|null $override Optional explicit colors (used by the audit script):
 *                             primary, secondary, tertiary, background, design_style.
 * @return array Hex colors keyed by role, plus 'text', 'heading' and 'design_style'.
 */
function active_colors( $override = null ) {
	if ( null === $override ) {
		$design = function_exists( '\\Go\\Core\\get_design_style' ) ? \Go\Core\get_design_style() : array();
		$colors = array( 'design_style' => $design['slug'] ?? 'traditional' );
		foreach ( array( 'primary', 'secondary', 'tertiary', 'background' ) as $role ) {
			$colors[ $role ] = function_exists( '\\Go\\get_palette_color' ) ? \Go\get_palette_color( $role, 'HEX' ) : '';
		}
		foreach ( array( 'header_background', 'footer_background' ) as $role ) {
			$colors[ $role ] = function_exists( '\\Go\\get_palette_color' ) ? \Go\get_palette_color( $role, 'HEX' ) : '';
		}
		$colors['header_text']    = get_theme_mod( 'header_text_color', '' );
		$colors['footer_text']    = get_theme_mod( 'footer_text_color', '' );
		$colors['footer_heading'] = get_theme_mod( 'footer_heading_color', '' );
		$colors['social_icon']    = get_theme_mod( 'social_icon_color', '' );
	} else {
		$colors = $override;
	}

	foreach ( array( 'header_background', 'footer_background', 'header_text', 'footer_text', 'footer_heading', 'social_icon' ) as $role ) {
		$colors[ $role ] = \Simple_Portfolio\Contrast\normalize( $colors[ $role ] ?? '' ) ?? '';
	}

	$fallback = oneonta_schemes()['oneonta_red'];
	foreach ( array( 'primary', 'secondary', 'tertiary', 'background' ) as $role ) {
		$colors[ $role ] = \Simple_Portfolio\Contrast\normalize( $colors[ $role ] ?? '' ) ?? $fallback[ $role ];
	}

	$map   = design_style_text_colors()[ $colors['design_style'] ] ?? design_style_text_colors()['traditional'];
	$named = static function ( $value ) use ( $colors ) {
		return isset( $colors[ $value ] ) ? $colors[ $value ] : $value;
	};

	$colors['text']    = $named( $map['text'] );
	$colors['heading'] = $named( $map['heading'] );

	return $colors;
}
