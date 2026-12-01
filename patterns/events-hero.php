<?php
/**
 * Title: Events hero
 * Slug: stayora-theme/events-hero
 * Categories: featured
 */
$gallery = '<!-- wp:kadence/advancedgallery ' . wp_json_encode( array(
	'kbVersion' => 2,
	'uniqueID' => 'stayora-events-hero',
	'type' => 'slider',
	'slideType' => 'slide',
	'transSpeed' => 500,
	'autoPlay' => false,
	'arrowStyle' => 'none',
	'dotStyle' => 'light',
	'linkTo' => 'none',
	'imagesDynamic' => stayora_pattern_kadence_images( array( array( 'assets/images/figma/events-wedding-wide.png', 'Seaside wedding celebration' ), array( 'assets/images/figma/events-sunset-wide.png', 'Friends gathering on the beach at sunset' ) ) ),
	'metadata' => array( 'name' => 'Events hero slideshow' ),
	'className' => 'stayora-events-hero-gallery',
) ) . ' /-->';
$copy = stayora_pattern_group(
	__( 'Events hero copy', 'stayora-theme' ),
	'stayora-events-hero-copy',
	stayora_pattern_paragraph( __( 'Our Events', 'stayora-theme' ), 'stayora-eyebrow' ) .
	stayora_pattern_paragraph( __( 'From intimate celebrations to slow mornings by the sea, Stayora creates experiences designed to bring people together.', 'stayora-theme' ), 'stayora-events-hero-description' ) .
	stayora_pattern_heading( __( 'Moments Worth Gathering For', 'stayora-theme' ), 1 )
);
echo stayora_pattern_group( __( 'Events hero', 'stayora-theme' ), 'stayora-events-hero', $gallery . $copy, 'section' );
