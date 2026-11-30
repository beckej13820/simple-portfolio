<?php
/**
 * Simple Portfolio — a Go child theme for SUNY Oneonta student portfolios.
 *
 * @package Simple_Portfolio
 */

defined( 'ABSPATH' ) || exit;

define( 'SIMPLE_PORTFOLIO_VERSION', wp_get_theme( 'simple-portfolio' )->get( 'Version' ) );

require_once __DIR__ . '/inc/contrast.php';
require_once __DIR__ . '/inc/color-schemes.php';
require_once __DIR__ . '/inc/sections.php';
require_once __DIR__ . '/inc/block-styles.php';
require_once __DIR__ . '/inc/patterns.php';
require_once __DIR__ . '/inc/layout.php';
