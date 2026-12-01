<?php
/**
 * Title: Latest coastal stories
 * Slug: stayora-theme/home-stories
 * Categories: posts
 */
$intro = stayora_pattern_group(
	__( 'Stories introduction', 'stayora-theme' ),
	'stayora-home-section-heading',
	stayora_pattern_paragraph( __( 'Blog / News', 'stayora-theme' ), 'stayora-eyebrow' ) .
	stayora_pattern_heading( __( 'Insights, Travel Notes & Coastal Lore', 'stayora-theme' ), 2 ) .
	stayora_pattern_paragraph( __( 'Curated reads on mindful travel, local culture, secret coves, and the art of seaside relaxation.', 'stayora-theme' ) ) .
	stayora_pattern_button( __( 'Explore More', 'stayora-theme' ), wp_make_link_relative( home_url( '/blog/' ) ), 'stayora-outline' )
);
echo '<!-- wp:group {"tagName":"section","metadata":{"name":"Coastal stories"},"className":"stayora-home-stories stayora-section-wrap","layout":{"type":"default"}} --><section class="wp-block-group stayora-home-stories stayora-section-wrap">' . $intro;
?>
<!-- wp:query {"queryId":31,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"stayora-home-story-query"} -->
<div class="wp-block-query stayora-home-story-query">
<!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:group {"metadata":{"name":"Story card"},"className":"stayora-home-story-card","layout":{"type":"default"}} --><div class="wp-block-group stayora-home-story-card">
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"379/245"} /-->
<!-- wp:post-terms {"term":"category"} /-->
<!-- wp:post-date /-->
<!-- wp:post-title {"isLink":true,"level":3} /-->
<!-- wp:post-excerpt {"moreText":"Learn More","showMoreOnNewLine":true} /-->
</div><!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-no-results --><!-- wp:paragraph --><p><?php esc_html_e( 'Stories are coming soon.', 'stayora-theme' ); ?></p><!-- /wp:paragraph --><!-- /wp:query-no-results -->
</div><!-- /wp:query -->
</section><!-- /wp:group -->
