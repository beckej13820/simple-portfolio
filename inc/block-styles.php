<?php
/**
 * Block styles carried over from Red Dragon Portfolio.
 *
 * Slugs match Red Dragon Portfolio / Twenty Twenty-Five so content keeps
 * working after a theme switch.
 *
 * @package Simple_Portfolio
 */

namespace Simple_Portfolio\Block_Styles;

defined( 'ABSPATH' ) || exit;

/**
 * Register block styles.
 */
function register() {
	$text_blocks = array( 'core/heading', 'core/paragraph' );

	register_block_style(
		$text_blocks,
		array(
			'name'         => 'text-display',
			'label'        => __( 'Display', 'simple-portfolio' ),
			'inline_style' => '.is-style-text-display{font-size:clamp(2.2rem, 2.2rem + ((1vw - 0.2rem) * 1.333), 3.5rem);line-height:1.2;}',
		)
	);

	register_block_style(
		$text_blocks,
		array(
			'name'         => 'text-subtitle',
			'label'        => __( 'Subtitle', 'simple-portfolio' ),
			'inline_style' => '.is-style-text-subtitle{font-size:clamp(1.5rem, 1.5rem + ((1vw - 0.2rem) * 0.392), 1.75rem);line-height:1.2;}',
		)
	);

	register_block_style(
		$text_blocks,
		array(
			'name'         => 'text-annotation',
			'label'        => __( 'Annotation', 'simple-portfolio' ),
			'inline_style' => '.is-style-text-annotation{width:fit-content;font-size:var(--wp--preset--font-size--small);line-height:1.5;letter-spacing:normal;border:1px solid currentColor;border-radius:16px;padding:0.2rem 0.6rem 0.25rem;}.is-style-text-annotation a{text-decoration:none;}',
		)
	);

	register_block_style(
		'core/list',
		array(
			'name'         => 'checkmark-list',
			'label'        => __( 'Checkmark', 'simple-portfolio' ),
			'inline_style' => 'ul.is-style-checkmark-list{list-style-type:"\2713";}ul.is-style-checkmark-list li{padding-inline-start:1ch;}',
		)
	);

	register_block_style(
		'core/post-terms',
		array(
			'name'         => 'post-terms-1',
			'label'        => __( 'Pill shaped', 'simple-portfolio' ),
			'inline_style' => '.is-style-post-terms-1 a{display:inline-block;border:1px solid currentColor;border-radius:20px;padding:5px 10px;font-weight:400;line-height:1.6;text-decoration:none;}.is-style-post-terms-1 a:hover,.is-style-post-terms-1 a:focus{text-decoration:underline;}',
		)
	);
}
add_action( 'init', __NAMESPACE__ . '\\register' );
