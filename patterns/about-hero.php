<?php
/**
 * Title: About hero
 * Slug: stayora-theme/about-hero
 * Categories: featured
 */
$gallery = '<!-- wp:kadence/advancedgallery ' . wp_json_encode( array( 'kbVersion' => 2, 'uniqueID' => 'stayora-about-hero', 'type' => 'slider', 'slideType' => 'slide', 'transSpeed' => 500, 'autoPlay' => false, 'arrowStyle' => 'none', 'dotStyle' => 'light', 'linkTo' => 'none', 'metadata' => array( 'name' => 'About hero images' ), 'className' => 'stayora-about-hero-gallery' ) ) . ' /-->';
echo stayora_pattern_group( 'About hero', 'stayora-about-hero', $gallery . stayora_pattern_group( 'Hero copy', 'stayora-about-hero-copy', stayora_pattern_paragraph( 'About Stayora', 'stayora-eyebrow' ) . stayora_pattern_heading( 'A Place Shaped by the Sea', 1 ) ), 'section' );
