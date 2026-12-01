<?php
/**
 * Title: Rooms and suites gallery
 * Slug: stayora-theme/rooms-gallery
 * Categories: image
 */
$intro = stayora_pattern_group(
	__( 'Rooms introduction', 'stayora-theme' ),
	'stayora-section-heading',
	stayora_pattern_paragraph( __( 'Rooms & Suites', 'stayora-theme' ), 'stayora-eyebrow' ) .
	stayora_pattern_heading( __( 'Stay Your Way', 'stayora-theme' ), 2 ) .
	stayora_pattern_paragraph( __( 'From cozy beachfront rooms to oceanfront suites, each space is thoughtfully designed for comfort and style.', 'stayora-theme' ) )
);
echo stayora_pattern_group(
	__( 'Rooms and suites', 'stayora-theme' ),
	'stayora-rooms-gallery stayora-section-wrap',
	$intro . stayora_pattern_group( __( 'Room imagery', 'stayora-theme' ), 'stayora-room-image-grid', '' ),
	'section'
);
