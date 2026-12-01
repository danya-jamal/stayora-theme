<?php
/**
 * Title: Stayora services
 * Slug: stayora-theme/services-list
 * Categories: query
 * Description: Native Services Query Loop. Titles, content and featured images come from each Service; the icon Image uses the ACF Service Icon block binding.
 */
?>
<!-- wp:group {"tagName":"section","metadata":{"name":"Published services"},"className":"stayora-services-programme","layout":{"type":"default"}} -->
<section class="wp-block-group stayora-services-programme">
<!-- wp:query {"queryId":82,"query":{"perPage":100,"pages":0,"offset":0,"postType":"stayora_service","order":"asc","orderBy":"menu_order","author":"","search":"","exclude":[],"sticky":"","inherit":false},"metadata":{"name":"Services Query Loop"},"className":"stayora-services-query"} -->
<div class="wp-block-query stayora-services-query">
<!-- wp:post-template {"className":"stayora-services-loop"} -->
<!-- wp:group {"metadata":{"name":"Service row"},"className":"stayora-service-row","layout":{"type":"grid","columnCount":2}} -->
<div class="wp-block-group stayora-service-row">
<!-- wp:post-featured-image {"sizeSlug":"full","className":"stayora-service-photo"} /-->
<!-- wp:group {"metadata":{"name":"Service text and icon"},"className":"stayora-service-copy","layout":{"type":"default"}} -->
<div class="wp-block-group stayora-service-copy">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none","metadata":{"name":"ACF Service Icon","bindings":{"url":{"source":"stayora/service-icon","args":{"key":"service_icon"}}}},"className":"stayora-service-icon"} -->
<figure class="wp-block-image size-full stayora-service-icon"><img alt=""/></figure>
<!-- /wp:image -->
<!-- wp:group {"metadata":{"name":"Service heading and description"},"className":"stayora-service-headings","layout":{"type":"default"}} -->
<div class="wp-block-group stayora-service-headings">
<!-- wp:post-title {"level":2,"isLink":false} /-->
<!-- wp:post-content {"className":"stayora-service-body","layout":{"type":"default"}} /-->
</div><!-- /wp:group -->
</div><!-- /wp:group -->
</div><!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-no-results -->
<!-- wp:paragraph --><p>New services are on the horizon. Check back soon.</p><!-- /wp:paragraph -->
<!-- /wp:query-no-results -->
</div><!-- /wp:query -->
</section><!-- /wp:group -->
