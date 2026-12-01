<?php
/**
 * Title: Published events
 * Slug: stayora-theme/events-list
 * Categories: query
 * Description: Published Event posts in chronological order, using post titles, featured images, content and Event details fields.
 * Inserter: no
 */
?>
<!-- wp:query {"queryId":81,"query":{"perPage":12,"pages":0,"offset":0,"postType":"event","order":"asc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"metadata":{"name":"Published events"},"className":"stayora-events-query"} -->
<div class="wp-block-query stayora-events-query">
<!-- wp:post-template {"className":"stayora-events-programme"} -->
<!-- wp:group {"tagName":"section","metadata":{"name":"Event row"},"className":"stayora-event-programme-row","layout":{"type":"default"}} -->
<section class="wp-block-group stayora-event-programme-row">
<!-- wp:post-featured-image {"className":"stayora-event-programme-photo"} /-->
<!-- wp:group {"metadata":{"name":"Event copy"},"className":"stayora-event-programme-copy","layout":{"type":"default"}} -->
<div class="wp-block-group stayora-event-programme-copy">
<!-- wp:post-title {"level":2,"isLink":false} /-->
<!-- wp:stayora/event-details /-->
</div><!-- /wp:group -->
</section><!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-no-results -->
<!-- wp:paragraph {"align":"center"} --><p class="has-text-align-center">New experiences are on the horizon. Check back soon.</p><!-- /wp:paragraph -->
<!-- /wp:query-no-results -->
<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"center"}} -->
<!-- wp:query-pagination-previous /--><!-- wp:query-pagination-numbers /--><!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->
</div><!-- /wp:query -->
