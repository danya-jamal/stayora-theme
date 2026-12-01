<?php
/**
 * Title: Rooms hero
 * Slug: stayora-theme/rooms-hero
 * Categories: featured
 */
echo stayora_pattern_group(
	__( 'Rooms hero', 'stayora-theme' ),
	'stayora-page-hero',
	stayora_pattern_photo_hero(
		__( 'Our Rooms', 'stayora-theme' ),
		__( 'Spaces Made for Slowing Down', 'stayora-theme' ),
		__( 'Explore Stayora’s collection of coastal rooms and suites, thoughtfully designed with natural textures, quiet comfort, and spaces that let the view take center stage.', 'stayora-theme' )
	),
	'section'
);
