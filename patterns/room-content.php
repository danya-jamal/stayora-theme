<?php
/**
 * Title: ACF room information
 * Slug: stayora-theme/room-content
 * Categories: text
 */
?>

<!-- wp:group {"metadata":{"name":"Room information"},"className":"stayora-room-information","layout":{"type":"default"}} -->
<div class="wp-block-group stayora-room-information"><!-- wp:group {"metadata":{"name":"About the suite"},"className":"stayora-room-about","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group stayora-room-about"><!-- wp:heading {"level":2,"metadata":[]} -->
<h2 class="wp-block-heading">About The Suite</h2><!-- /wp:heading -->
<!-- wp:post-content {"className":"stayora-room-description","layout":{"type":"default"}} /-->
<!-- wp:group {"metadata":{"name":"Nightly rate and enquiry"},"className":"stayora-room-rate-row","layout":{"type":"default"}} -->
<div class="wp-block-group stayora-room-rate-row"><!-- wp:group {"metadata":{"name":"Starting nightly rate"},"className":"stayora-room-rate","layout":{"type":"default"}} -->
<div class="wp-block-group stayora-room-rate"><!-- wp:paragraph {"className":"stayora-room-rate-label","metadata":[]} -->
<p class="stayora-room-rate-label">Starting at</p><!-- /wp:paragraph -->
<!-- wp:paragraph {"metadata":{"name":"ACF price","bindings":{"content":{"source":"stayora/room","args":{"key":"room_price"}}}},"className":"stayora-room-rate-value"} -->
<p class="stayora-room-rate-value"></p><!-- /wp:paragraph -->
<!-- wp:paragraph {"className":"stayora-room-rate-unit","metadata":[]} -->
<p class="stayora-room-rate-unit">/ night</p><!-- /wp:paragraph -->
</div><!-- /wp:group -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"metadata":[]} -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Learn More</a></div><!-- /wp:button -->
</div><!-- /wp:buttons -->
</div><!-- /wp:group -->
<!-- wp:group {"metadata":{"name":"Room facts"},"className":"stayora-room-facts","layout":{"type":"default"}} -->
<div class="wp-block-group stayora-room-facts"><!-- wp:group {"metadata":{"name":"Room area"},"className":"stayora-room-fact","layout":{"type":"default"}} -->
<div class="wp-block-group stayora-room-fact"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"stayora-room-fact-icon","metadata":{"name":"ACF area icon","bindings":{"url":{"source":"stayora/room","args":{"key":"room_area_icon"}}}}} -->
<figure class="wp-block-image size-full stayora-room-fact-icon"><img alt=""/></figure><!-- /wp:image -->
<!-- wp:paragraph {"metadata":{"name":"ACF area","bindings":{"content":{"source":"stayora/room","args":{"key":"room_area"}}}},"className":"stayora-room-fact-value"} -->
<p class="stayora-room-fact-value"></p><!-- /wp:paragraph -->
</div><!-- /wp:group -->
<!-- wp:group {"metadata":{"name":"Room bed"},"className":"stayora-room-fact","layout":{"type":"default"}} -->
<div class="wp-block-group stayora-room-fact"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"stayora-room-fact-icon","metadata":{"name":"ACF bed icon","bindings":{"url":{"source":"stayora/room","args":{"key":"room_bed_icon"}}}}} -->
<figure class="wp-block-image size-full stayora-room-fact-icon"><img alt=""/></figure><!-- /wp:image -->
<!-- wp:paragraph {"metadata":{"name":"ACF bed","bindings":{"content":{"source":"stayora/room","args":{"key":"room_bed"}}}},"className":"stayora-room-fact-value"} -->
<p class="stayora-room-fact-value"></p><!-- /wp:paragraph -->
</div><!-- /wp:group -->
<!-- wp:group {"metadata":{"name":"Room guests"},"className":"stayora-room-fact","layout":{"type":"default"}} -->
<div class="wp-block-group stayora-room-fact"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"stayora-room-fact-icon","metadata":{"name":"ACF guests icon","bindings":{"url":{"source":"stayora/room","args":{"key":"room_guests_icon"}}}}} -->
<figure class="wp-block-image size-full stayora-room-fact-icon"><img alt=""/></figure><!-- /wp:image -->
<!-- wp:paragraph {"metadata":{"name":"ACF guests","bindings":{"content":{"source":"stayora/room","args":{"key":"room_guests"}}}},"className":"stayora-room-fact-value"} -->
<p class="stayora-room-fact-value"></p><!-- /wp:paragraph -->
</div><!-- /wp:group -->
</div><!-- /wp:group -->
</section><!-- /wp:group -->
<!-- wp:group {"metadata":{"name":"Suite amenities"},"className":"stayora-room-amenities-section","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group stayora-room-amenities-section"><!-- wp:heading {"level":2,"metadata":[]} -->
<h2 class="wp-block-heading">Suite Amenities</h2><!-- /wp:heading -->
<!-- wp:stayora/room-data {"view":"amenities"} /-->
</section><!-- /wp:group -->
<!-- wp:group {"metadata":{"name":"Guest guide and property policies"},"className":"stayora-room-policies","layout":{"type":"default"},"tagName":"section"} -->
<section class="wp-block-group stayora-room-policies stayora-room-policy-list"><!-- wp:heading {"level":2,"metadata":[]} -->
<h2 class="wp-block-heading">Comprehensive Guest Guide: Check-In Details &amp; Property Policies</h2><!-- /wp:heading -->
<!-- wp:accordion {"autoclose":true,"metadata":{"name":"Room policies"},"className":"stayora-room-faqs stayora-room-faq-template"} -->
<div class="wp-block-accordion stayora-room-faqs stayora-room-faq-template" role="group"></div><!-- /wp:accordion -->
</section><!-- /wp:group -->
</div><!-- /wp:group -->


