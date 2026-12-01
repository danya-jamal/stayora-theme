<?php
/**
 * Title: Special events preview
 * Slug: stayora-theme/home-events
 * Categories: image, text
 */
$intro = stayora_pattern_group(
	__( 'Events introduction', 'stayora-theme' ),
	'stayora-home-section-heading',
	stayora_pattern_paragraph( __( 'Special Events', 'stayora-theme' ), 'stayora-eyebrow' ) .
	stayora_pattern_heading( __( 'Host Memories Against the Tide', 'stayora-theme' ), 2 ) .
	stayora_pattern_paragraph( __( 'From barefoot beachfront vows to intimate moonlit banquets, let the sea serve as the backdrop for your life’s greatest milestones.', 'stayora-theme' ) ) .
	stayora_pattern_button( __( 'Explore More', 'stayora-theme' ), wp_make_link_relative( home_url( '/events/' ) ), 'stayora-outline' )
);
$events = '<!-- wp:shortcode -->[stayora_events home="1"]<!-- /wp:shortcode -->';
echo stayora_pattern_group( __( 'Special events', 'stayora-theme' ), 'stayora-home-events', $intro . stayora_pattern_group( __( 'Event previews', 'stayora-theme' ), 'stayora-home-event-list', $events ), 'section' );
