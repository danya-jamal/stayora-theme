<?php
/**
 * Title: Coastal stories
 * Slug: stayora-theme/blog-stories
 * Categories: posts
 */
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"Coastal stories"},"className":"stayora-blog-stories stayora-section-wrap","layout":{"type":"default"}} -->
<section class="wp-block-group stayora-blog-stories">
<!-- wp:group {"metadata":{"name":"Story search and categories"},"className":"stayora-blog-sidebar","layout":{"type":"default"}} -->
<div class="wp-block-group stayora-blog-sidebar">
<!-- wp:search {"label":"Search stories","showLabel":true,"placeholder":"Search stories","buttonText":"Search","buttonUseIcon":true,"className":"stayora-blog-search"} /-->
<!-- wp:heading {"level":2} --><h2 class="wp-block-heading"><?php esc_html_e( 'Blog Category', 'stayora-theme' ); ?></h2><!-- /wp:heading -->
<!-- wp:categories {"displayAsDropdown":false,"showPostCounts":false} /-->
</div><!-- /wp:group -->
<!-- wp:query {"queryId":12,"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"stayora-story-query"} -->
<div class="wp-block-query stayora-story-query">
<!-- wp:post-template {"layout":{"type":"grid","columnCount":2}} -->
<!-- wp:group {"metadata":{"name":"Story card"},"className":"stayora-story-card","layout":{"type":"default"}} --><div class="wp-block-group stayora-story-card">
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2"} /-->
<!-- wp:post-date /-->
<!-- wp:post-title {"isLink":true,"level":2} /-->
<!-- wp:post-excerpt {"moreText":"Read story"} /-->
</div><!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous /--><!-- wp:query-pagination-numbers /--><!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->
<!-- wp:query-no-results --><!-- wp:paragraph --><p><?php esc_html_e( 'Stories are coming soon.', 'stayora-theme' ); ?></p><!-- /wp:paragraph --><!-- /wp:query-no-results -->
</div><!-- /wp:query -->
</section><!-- /wp:group -->
