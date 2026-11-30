<?php
/**
 * Pattern categories.
 *
 * Pattern files in /patterns are registered automatically by WordPress.
 *
 * @package Simple_Portfolio
 */

namespace Simple_Portfolio\Patterns;

defined( 'ABSPATH' ) || exit;

/**
 * Hide WordPress core's own patterns so students only see the portfolio set.
 */
add_action(
	'after_setup_theme',
	static function () {
		remove_theme_support( 'core-block-patterns' );
	},
	20
);

add_filter( 'should_load_remote_block_patterns', '__return_false' );

/**
 * Register pattern categories.
 */
function register_categories() {
	$categories = array(
		'simple_portfolio_page'              => array( __( 'Portfolio: Pages', 'simple-portfolio' ), __( 'Full page layouts to start from.', 'simple-portfolio' ) ),
		'simple_portfolio_banners'           => array( __( 'Portfolio: Banners', 'simple-portfolio' ), __( 'Introductions with your name, photo and links.', 'simple-portfolio' ) ),
		'simple_portfolio_projects'          => array( __( 'Portfolio: Recent Projects', 'simple-portfolio' ), __( 'Showcases of your recent posts and projects.', 'simple-portfolio' ) ),
		'simple_portfolio_galleries'         => array( __( 'Portfolio: Galleries', 'simple-portfolio' ), __( 'Image galleries.', 'simple-portfolio' ) ),
		'simple_portfolio_lists'             => array( __( 'Portfolio: Lists', 'simple-portfolio' ), __( 'Lists of skills, experience and highlights.', 'simple-portfolio' ) ),
		'simple_portfolio_text'              => array( __( 'Portfolio: Text', 'simple-portfolio' ), __( 'Headings and text, with or without images.', 'simple-portfolio' ) ),
		'simple_portfolio_contact'           => array( __( 'Portfolio: Contact', 'simple-portfolio' ), __( 'Ways for visitors to reach you.', 'simple-portfolio' ) ),
	);

	foreach ( $categories as $slug => $info ) {
		register_block_pattern_category(
			$slug,
			array(
				'label'       => $info[0],
				'description' => $info[1],
			)
		);
	}
}
add_action( 'init', __NAMESPACE__ . '\\register_categories' );
