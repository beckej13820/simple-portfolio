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
	'blue_tint'     => '#eaf2f6', // 10% Oneonta Blue on white: light surfaces, instead of red tints.
	'green'         => '#7a9a01',
	'orange'        => '#e37c00',
	'light_gray'    => '#cbcbc9',
	'dark_gray'     => '#515151',
	'black'         => '#000000',
	'white'         => '#ffffff',
);

/**
 * Oneonta color schemes for each Go design style.
 *
 * Each scheme copies how one of Go's own schemes for that style uses color,
 * swapping in SUNY Oneonta colors:
 *
 * - Traditional: deep accent for links/buttons, near-black headings, warm tint.
 *   Brick → Oneonta Brick; Bronze → Oneonta Gold (gold deepened for text).
 * - Modern: two reds and a gray, modeled on Blush (one hue at three
 *   strengths) → Oneonta Red.
 * - Trendy: black primary, one jewel tone, muted tint, black footer
 *   (Champagne) → Oneonta Red.
 * - Welcoming: a dark color for all text, darker hover, gray page, white
 *   header (Forest) → Oneonta Red.
 * - Playful: bright primary header/footer with a contrasting secondary.
 *   Frolic (blue + yellow) → Oneonta Red & Gold; Coral (coral + green) →
 *   Oneonta Red & Green.
 *
 * Light surfaces (tertiary) avoid red tints: with red the main brand color,
 * pale reds read as pink in nearly every scheme. Red schemes use a light
 * Oneonta Blue tint instead; Gold and Red & Green use a tint of their accent.
 *
 * Every scheme passes WCAG AA in all of Go's own color roles (see
 * bin/contrast-audit.php).
 *
 * Keys must not contain hyphens: Go's Customizer splits "style-scheme" on "-".
 * Every style's first scheme is "oneonta_red" so it can be the default.
 *
 * @return array Schemes keyed by design style slug.
 */
function oneonta_schemes() {
	return array(
		'traditional' => array(
			'oneonta_red'  => array(
				'label'      => __( 'Oneonta Brick', 'simple-portfolio' ),
				'primary'    => ONEONTA['secondary_red'],
				'secondary'  => '#231f20', // Warm black.
				'tertiary'   => ONEONTA['blue_tint'],
				'background' => ONEONTA['white'],
			),
			'oneonta_gold' => array(
				'label'      => __( 'Oneonta Gold', 'simple-portfolio' ),
				'primary'    => '#866300', // Pivot Yellow deepened to 5.5:1 for links and buttons.
				'secondary'  => '#5c0f1b', // Secondary Red, deepened for headings.
				'tertiary'   => '#fff7e0', // Pivot Yellow tint.
				'background' => ONEONTA['white'],
			),
		),
		'modern'      => array(
			'oneonta_red' => array(
				'label'      => __( 'Oneonta Red', 'simple-portfolio' ),
				'primary'    => ONEONTA['secondary_red'],
				'secondary'  => ONEONTA['official_red'],
				'tertiary'   => ONEONTA['light_gray'],
				'background' => ONEONTA['white'],
			),
		),
		'trendy'      => array(
			'oneonta_red' => array(
				'label'             => __( 'Oneonta Red', 'simple-portfolio' ),
				'primary'           => ONEONTA['black'],
				'secondary'         => ONEONTA['secondary_red'],
				'tertiary'          => ONEONTA['blue_tint'],
				'background'        => ONEONTA['white'],
				'footer_background' => ONEONTA['black'],
			),
		),
		'welcoming'   => array(
			'oneonta_red' => array(
				'label'             => __( 'Oneonta Red', 'simple-portfolio' ),
				'primary'           => ONEONTA['secondary_red'],
				'secondary'         => '#6b0f1c', // Darker Secondary Red.
				'tertiary'          => '#d6d6d4', // Light Gray, lightened so red text passes on it.
				'background'        => '#eeeeee',
				'header_background' => ONEONTA['white'],
			),
		),
		'playful'     => array(
			'oneonta_red'   => array(
				'label'             => __( 'Oneonta Red & Gold', 'simple-portfolio' ),
				'primary'           => ONEONTA['official_red'],
				'secondary'         => ONEONTA['pivot_yellow'],
				'tertiary'          => ONEONTA['blue_tint'],
				'background'        => ONEONTA['white'],
				'header_background' => ONEONTA['official_red'],
				'header_text'       => '#fafafa',
				'footer_background' => ONEONTA['official_red'],
			),
			'oneonta_green' => array(
				'label'             => __( 'Oneonta Red & Green', 'simple-portfolio' ),
				'primary'           => ONEONTA['official_red'],
				'secondary'         => ONEONTA['green'],
				'tertiary'          => '#f8fbef', // Tertiary Green tint.
				'background'        => ONEONTA['white'],
				'header_background' => ONEONTA['official_red'],
				'header_text'       => '#fafafa',
				'footer_background' => ONEONTA['official_red'],
			),
		),
	);
}

/**
 * Go's own schemes whose main color fails WCAG AA, deepened until it passes.
 *
 * In plain Go these fail for links on white and for white button text (and,
 * in Coral and Organic, the near-white header text). Each color keeps its hue
 * and is darkened just enough to reach 4.5:1 against white, with a small
 * margin because Go renders colors as whole-number HSL values. Coral is also
 * slightly desaturated so it stays coral instead of turning bright red.
 *
 * Keyed by design style, then Go's scheme key. Values are the original hex
 * (so saved Customizer colors can be updated too) and the new one.
 *
 * @return array
 */
function adjusted_go_colors() {
	return array(
		'traditional' => array(
			'one'  => array( // Apricot.
				'primary' => array( '#c76919', '#b35e16' ), // 3.84 → 4.64.
			),
			'four' => array( // Bronze.
				'primary' => array( '#a88548', '#8c6f3c' ), // 3.43 → 4.71.
			),
		),
		'playful'     => array(
			'two'   => array( // Coral.
				'primary'           => array( '#e06b6d', '#c24749' ), // 3.23 → 4.89; Go's #fafafa header text 4.69.
				'header_background' => array( '#eb616a', '#c24749' ),
				'footer_background' => array( '#eb616a', '#c24749' ),
			),
			'three' => array( // Organic.
				'primary'           => array( '#3c896d', '#367c63' ), // 4.21 → 4.98; Go's #fafafa header text 4.77.
				'header_background' => array( '#3c896d', '#367c63' ),
				'footer_background' => array( '#3c896d', '#367c63' ),
			),
		),
	);
}

/**
 * Replace the failing colors in Go's schemes with the adjusted ones.
 *
 * @param array $styles Design styles.
 * @return array
 */
function adjust_go_schemes( $styles ) {
	foreach ( adjusted_go_colors() as $style => $schemes ) {
		foreach ( $schemes as $key => $roles ) {
			if ( ! isset( $styles[ $style ]['color_schemes'][ $key ] ) ) {
				continue;
			}
			foreach ( $roles as $role => $pair ) {
				$styles[ $style ]['color_schemes'][ $key ][ $role ] = $pair[1];
			}
		}
	}
	return $styles;
}
add_filter( 'go_design_styles', __NAMESPACE__ . '\\adjust_go_schemes' );

/**
 * Sites that saved one of these schemes in the Customizer may have stored
 * the original color as their own; use the adjusted color instead.
 */
foreach ( array( 'primary_color', 'header_background_color', 'footer_background_color' ) as $mod ) {
	add_filter(
		"theme_mod_{$mod}",
		static function ( $value ) {
			if ( ! is_string( $value ) || '' === $value ) {
				return $value;
			}
			$hex = '#' . strtolower( ltrim( $value, '#' ) );
			foreach ( adjusted_go_colors() as $schemes ) {
				foreach ( $schemes as $roles ) {
					foreach ( $roles as $pair ) {
						if ( $pair[0] === $hex ) {
							return $pair[1];
						}
					}
				}
			}
			return $value;
		}
	);
}

/**
 * Put each design style's Oneonta schemes first.
 *
 * Both the Customizer and Go's front end read schemes from go_design_styles.
 *
 * @param array $styles Design styles.
 * @return array
 */
function add_oneonta_schemes_to_design_styles( $styles ) {
	$oneonta = oneonta_schemes();
	foreach ( $styles as $slug => $style ) {
		$styles[ $slug ]['color_schemes'] = array_merge( $oneonta[ $slug ] ?? array(), (array) ( $style['color_schemes'] ?? array() ) );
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
 * Make the Oneonta scheme the default when a student changes design style
 * (Go otherwise jumps to its own first scheme).
 */
add_action(
	'customize_controls_enqueue_scripts',
	static function () {
		wp_enqueue_script(
			'simple-portfolio-customize-controls',
			get_theme_file_uri( 'assets/js/customize-controls.js' ),
			// Go loads its design-style handler in the controls pane as "go-customize-preview".
			array( 'customize-controls', 'jquery', 'go-customize-preview' ),
			SIMPLE_PORTFOLIO_VERSION,
			true
		);
	},
	20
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

	$fallback = oneonta_schemes()['traditional']['oneonta_red'];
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
