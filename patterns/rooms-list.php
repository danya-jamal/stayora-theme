<?php
/**
 * Title: Rooms Query Loop
 * Slug: stayora-theme/rooms-list
 * Categories: query
 */
$intro = stayora_pattern_group(
	__( 'Rooms introduction', 'stayora-theme' ),
	'stayora-rooms-intro',
	stayora_pattern_paragraph( __( 'Rooms & Suites', 'stayora-theme' ), 'stayora-eyebrow' ) .
	stayora_pattern_heading( __( 'Stay your Way', 'stayora-theme' ), 2 ) .
	stayora_pattern_paragraph( __( 'From cozy beachfront rooms to luxurious oceanfront suites, each space at Stayora is thoughtfully designed for comfort and style.', 'stayora-theme' ) )
);
$results = stayora_pattern_group( __( 'Room results', 'stayora-theme' ), 'stayora-room-results', stayora_pattern_rooms_query( 6, 1564, 'stayora-room-grid', true ) );
echo stayora_pattern_group( __( 'Rooms and suites listing', 'stayora-theme' ), 'stayora-rooms-list', $intro . $results, 'section' );
