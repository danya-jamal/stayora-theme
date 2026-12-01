<?php
/**
 * Title: Rooms and suites preview
 * Slug: stayora-theme/home-rooms
 * Categories: query
 */
$intro = stayora_pattern_group(
	__( 'Rooms introduction', 'stayora-theme' ),
	'stayora-home-section-heading',
	stayora_pattern_paragraph( __( 'Rooms & Suites', 'stayora-theme' ), 'stayora-eyebrow' ) .
	stayora_pattern_heading( __( 'Stay Your Way', 'stayora-theme' ), 2 ) .
	stayora_pattern_paragraph( __( 'From cozy beachfront rooms to oceanfront suites, each space at Stayora is thoughtfully designed for comfort and style.', 'stayora-theme' ) ) .
	stayora_pattern_button( __( 'Explore More', 'stayora-theme' ), wp_make_link_relative( home_url( '/rooms/' ) ), 'stayora-outline' )
);
$rooms = stayora_pattern_rooms_query( 3, 1751, 'stayora-home-room-grid stayora-room-grid' );
echo stayora_pattern_group( __( 'Rooms and suites', 'stayora-theme' ), 'stayora-home-rooms', stayora_pattern_group( __( 'Rooms content', 'stayora-theme' ), 'stayora-section-wrap', $intro . $rooms ), 'section' );
