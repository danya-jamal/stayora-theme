<?php
/**
 * Title: Services and amenities preview
 * Slug: stayora-theme/home-services
 * Categories: image, text
 */
$intro = stayora_pattern_group(
	__( 'Services introduction', 'stayora-theme' ),
	'stayora-home-section-heading',
	stayora_pattern_paragraph( __( 'Services & Amenities', 'stayora-theme' ), 'stayora-eyebrow' ) .
	stayora_pattern_heading( __( 'Awaken Your Senses to Nature', 'stayora-theme' ), 2 ) .
	stayora_pattern_paragraph( __( 'Immerse yourself in experiences that rejuvenate your mind, invigorate your body, and feed your spirit.', 'stayora-theme' ) ) .
	stayora_pattern_button( __( 'Explore More', 'stayora-theme' ), wp_make_link_relative( home_url( '/services/' ) ), 'stayora-outline' )
);
$feature = '<!-- wp:shortcode -->[stayora_services limit="1" home="1"]<!-- /wp:shortcode -->';
echo stayora_pattern_group( __( 'Services and amenities', 'stayora-theme' ), 'stayora-home-services stayora-section-wrap', $intro . $feature, 'section' );
