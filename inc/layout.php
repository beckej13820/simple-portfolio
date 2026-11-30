<?php
/**
 * Block layout settings for the Red Dragon Portfolio patterns.
 *
 * The patterns were built for a block theme whose theme.json defines a
 * content width, a wide width, root padding and a block gap. Go is a classic
 * theme and defines none of these, so "constrained" groups did not constrain
 * anything, full-width sections had no side padding, and blockGap settings in
 * the patterns were ignored.
 *
 * Instead of a theme.json file (which replaced Go's font sizes; see README),
 * this merges only the layout keys into the theme's settings. Widths and
 * padding point at Go's own CSS variables, so they follow each design style.
 *
 * @package Simple_Portfolio
 */

namespace Simple_Portfolio\Layout;

defined( 'ABSPATH' ) || exit;

/**
 * Add layout settings to the theme's theme.json data.
 *
 * @param \WP_Theme_JSON_Data $theme_json Theme data.
 * @return \WP_Theme_JSON_Data
 */
function add_layout_settings( $theme_json ) {
	return $theme_json->update_with(
		array(
			'version'  => 3,
			'settings' => array(
				'layout'                        => array(
					'contentSize' => 'var(--go--max-width)',
					'wideSize'    => 'var(--go--max-width--alignwide)',
				),
				'useRootPaddingAwareAlignments' => true,
				'spacing'                       => array(
					'blockGap' => true,
				),
			),
			'styles'   => array(
				'spacing' => array(
					'blockGap' => '1.2rem',
					'padding'  => array(
						'left'  => 'var(--go-block--padding--x)',
						'right' => 'var(--go-block--padding--x)',
					),
				),
			),
		)
	);
}
add_filter( 'wp_theme_json_data_theme', __NAMESPACE__ . '\\add_layout_settings' );

/**
 * Width and spacing rules for block layouts.
 *
 * On the front end this must load after Go's stylesheet so equal-specificity
 * rules win over Go's, while WordPress's per-block layout rules (printed
 * later) still win over these. enqueue_block_assets also fires on the front
 * end, before Go registers its styles, so it is only used for the editor.
 */
function enqueue_styles() {
	wp_enqueue_style(
		'simple-portfolio-layout',
		get_theme_file_uri( 'assets/css/layout.css' ),
		wp_style_is( 'go-style', 'registered' ) ? array( 'go-style' ) : array(),
		SIMPLE_PORTFOLIO_VERSION
	);
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\\enqueue_styles', 20 );
add_action(
	'enqueue_block_assets',
	static function () {
		if ( is_admin() ) {
			enqueue_styles();
		}
	}
);

/**
 * Editor block gap, added after Go's editor styles (Go adds its own on
 * admin_init at the default priority). See assets/css/editor-gap.css.
 */
add_action(
	'admin_init',
	static function () {
		add_editor_style( 'assets/css/editor-gap.css' );
	},
	20
);
