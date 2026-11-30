<?php
/**
 * Title: Gallery with 3 tall images
 * Slug: simple-portfolio/gallery-with-3-tall-images
 * Categories: simple_portfolio_galleries
 */
?>
<!-- wp:group {"metadata":{"name":"Gallery with 3 tall images"},"align":"full","className":"is-style-section-1","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull is-style-section-1" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"grid","minimumColumnWidth":"16rem"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"layout":{"type":"flex","orientation":"vertical","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e('Describe and caption each image in your gallery.', 'simple-portfolio');?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"medium"} -->
<p class="has-medium-font-size"><?php esc_html_e('You may want to consider including the date, dimensions, medium and title of each piece if applicable.', 'simple-portfolio');?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:image {"aspectRatio":"9/16","scale":"cover"} -->
<figure class="wp-block-image"><img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/oneontaimg-1024x683.jpg" alt="<?php esc_attr_e( 'Campus buildings and a walkway on a grassy hillside', 'simple-portfolio' ); ?>" class="" style="aspect-ratio:9/16;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:image {"aspectRatio":"9/16","scale":"cover"} -->
<figure class="wp-block-image"><img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/SUNY_Oneonta_Hunt_Union-56a187403df78cf7726bc2ce-1.jpg" alt="<?php esc_attr_e( 'Hunt Union reflected in a pond, with autumn trees', 'simple-portfolio' ); ?>" class="" style="aspect-ratio:9/16;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group"><!-- wp:image {"aspectRatio":"9/16","scale":"cover"} -->
<figure class="wp-block-image"><img src="<?php echo esc_url( get_stylesheet_directory_uri() ); ?>/assets/images/09334-092910-Milne-Plaza-4.webp" alt="<?php esc_attr_e( 'Milne Plaza with its lawn, paths and lampposts', 'simple-portfolio' ); ?>" class="" style="aspect-ratio:9/16;object-fit:cover"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->