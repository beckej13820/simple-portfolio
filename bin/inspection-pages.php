<?php
/**
 * Build one "Inspect: <category>" page per Simple Portfolio pattern category,
 * with every pattern in that category inserted and labeled. Re-run after any
 * pattern edit; existing inspection pages are updated in place.
 *
 * studio wp eval-file wp-content/themes/simple-portfolio/bin/inspection-pages.php
 *
 * @package Simple_Portfolio
 */

$categories = array();
foreach ( WP_Block_Pattern_Categories_Registry::get_instance()->get_all_registered() as $category ) {
	if ( 0 === strpos( $category['name'], 'simple_portfolio_' ) ) {
		$categories[ $category['name'] ] = $category['label'];
	}
}

$patterns = WP_Block_Patterns_Registry::get_instance()->get_all_registered();

foreach ( $categories as $slug => $label ) {
	$content = '';
	foreach ( $patterns as $pattern ) {
		if ( 0 !== strpos( $pattern['name'], 'simple-portfolio/' ) || ! in_array( $slug, $pattern['categories'] ?? array(), true ) ) {
			continue;
		}
		$name     = esc_html( $pattern['title'] );
		$content .= "<!-- wp:paragraph {\"className\":\"sp-inspect-label\"} -->\n<p class=\"sp-inspect-label\"><code>PATTERN: {$name}</code></p>\n<!-- /wp:paragraph -->\n\n" . $pattern['content'] . "\n\n";
	}

	$title    = 'Inspect: ' . $label;
	$existing = get_posts(
		array(
			'post_type'   => 'page',
			'post_status' => 'any',
			'title'       => $title,
			'numberposts' => 1,
			'fields'      => 'ids',
		)
	);
	$id       = wp_insert_post(
		array(
			'ID'           => $existing ? $existing[0] : 0,
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_content' => $content,
		)
	);
	echo $id . "\t" . $title . "\t" . get_permalink( $id ) . "\n";
}
