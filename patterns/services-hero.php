<?php
/**
 * Title: Services hero
 * Slug: stayora-theme/services-hero
 * Categories: featured
 */
$gallery = '<!-- wp:kadence/advancedgallery ' . wp_json_encode( array(
 'kbVersion' => 2, 'uniqueID' => 'stayora-services-hero', 'type' => 'slider', 'slideType' => 'slide', 'transSpeed' => 500,
 'autoPlay' => false, 'arrowStyle' => 'none', 'dotStyle' => 'light', 'linkTo' => 'none', 'imagesDynamic' => stayora_pattern_kadence_images( array( array( 'assets/images/figma/services-dining.png', 'Coastal dining at Stayora' ), array( 'assets/images/figma/services-yachting.png', 'Yachting beside the coast' ) ) ), 'metadata' => array( 'name' => 'Services hero slideshow' ), 'className' => 'stayora-services-hero-gallery',
) ) . ' /-->';
$copy = stayora_pattern_group( 'Services hero copy', 'stayora-services-hero-copy',
 stayora_pattern_paragraph( 'Our Services', 'stayora-eyebrow' ) .
 stayora_pattern_heading( 'Everything You Need to Stay Well', 1 ) .
 stayora_pattern_paragraph( 'From restorative spa rituals and fresh coastal dining to private beach access and wellness experiences, Stayora brings together thoughtful services designed to make every part of your stay feel effortless.', 'stayora-services-hero-description' )
);
echo stayora_pattern_group( 'Services hero', 'stayora-services-hero', $gallery . $copy, 'section' );
