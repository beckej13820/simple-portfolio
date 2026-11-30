<?php
/**
 * Title: Heading and text in two columns
 * Slug: simple-portfolio/heading-and-text-in-two-columns
 * Categories: simple_portfolio_text
 */
?>
<!-- wp:group {"align":"full","className":"is-style-default","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-default" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide"><!-- wp:heading {"align":"wide","style":{"typography":{"fontSize":"rem"}}} -->
<h2 class="wp-block-heading alignwide" style="font-size:rem"><?php esc_html_e('Heading', 'simple-portfolio');?></h2>
<!-- /wp:heading -->

<!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"50%"} -->
<div class="wp-block-column" style="flex-basis:50%"><!-- wp:paragraph {"className":"is-style-default","style":{"typography":{"fontSize":"1.7rem"}}} -->
<p class="is-style-default" style="font-size:1.7rem"><?php esc_html_e('Lorem ipsum dolor sit consectetur. Phasellus sed purus in justo pellentesque cursus.', 'simple-portfolio');?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"50%"} -->
<div class="wp-block-column" style="flex-basis:50%"><!-- wp:paragraph -->
<p><?php esc_html_e('Interdum et malesuada fames ac ante ipsum primis in faucibus. Curabitur quis sollicitudin risus. Duis non velit in dui dapibus iaculis sit amet ut metus. Mauris bibendum mattis turpis non sollicitudin. Aliquam at ornare felis, et feugiat leo. In quis mauris massa. Aenean in aliquam massa. Duis dictum neque arcu, ut consectetur metus scelerisque aliquet. ', 'simple-portfolio');?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e('Proin imperdiet molestie felis id porta. Quisque in tempus libero. Nunc luctus augue arcu, eu laoreet quam tempor nec.', 'simple-portfolio');?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->