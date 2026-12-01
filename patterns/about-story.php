<?php
/**
 * Title: Our story
 * Slug: stayora-theme/about-story
 * Categories: text, image
 */
$story = stayora_pattern_group(
	__( 'Story text', 'stayora-theme' ),
	'stayora-section-heading',
	stayora_pattern_paragraph( __( 'Our Story', 'stayora-theme' ), 'stayora-eyebrow' ) .
	stayora_pattern_heading( __( 'Roots in the Coastline', 'stayora-theme' ), 2 ) .
	stayora_pattern_paragraph( __( 'Stayora began with a simple dream: to create a destination that feels less like a hotel and more like a cherished seaside home. We sought out a secluded stretch of shore where the air is pure and the views stretch endlessly. Today, Stayora stands as a living testament to quiet luxury, warm hospitality, and sustainable living.', 'stayora-theme' ) )
);
$gallery = stayora_pattern_about_grid(
	__( 'Coastal images', 'stayora-theme' ),
	'stayora-about-gallery',
	array(), 'stayora-about-gallery'
);
echo stayora_pattern_group( __( 'Our story', 'stayora-theme' ), 'stayora-about-story stayora-section-wrap', $story . $gallery, 'section' );
