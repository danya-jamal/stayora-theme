<?php
/**
 * Title: Blog hero
 * Slug: stayora-theme/blog-hero
 * Categories: featured
 */
echo stayora_pattern_group(
	__( 'Blog hero', 'stayora-theme' ),
	'stayora-blog-hero',
	stayora_pattern_group(
		__( 'Blog introduction', 'stayora-theme' ),
		'stayora-blog-hero-copy',
		stayora_pattern_paragraph( __( 'Stayora Stories', 'stayora-theme' ), 'stayora-eyebrow' ) .
		stayora_pattern_heading( __( 'Coastal Tales', 'stayora-theme' ), 1 ) .
		stayora_pattern_paragraph( __( 'Travel inspiration, local discoveries, wellness rituals, and experiences worth slowing down for.', 'stayora-theme' ) )
	),
	'section'
);
