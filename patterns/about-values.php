<?php
/**
 * Title: What guides us
 * Slug: stayora-theme/about-values
 * Categories: text, image
 */
$intro = stayora_pattern_group(
	__( 'Values introduction', 'stayora-theme' ),
	'stayora-section-heading',
	stayora_pattern_paragraph( __( 'Our Story', 'stayora-theme' ), 'stayora-eyebrow' ) .
	stayora_pattern_heading( __( 'What Guides Us', 'stayora-theme' ), 2 ) .
	stayora_pattern_paragraph( __( 'Built upon principles that honor our guests and our planet.', 'stayora-theme' ) )
);
$items = array(
	array( __( 'Unobtrusive Luxury', 'stayora-theme' ), __( 'We believe in subtle details—soft linen, natural light, and quiet moments that allow you to truly exhale.', 'stayora-theme' ), 'about-value-luxury.png', __( 'Sunlit guest room with warm natural finishes', 'stayora-theme' ) ),
	array( __( 'Conscious Harmony', 'stayora-theme' ), __( 'Architecture that bends around the landscape, minimizing environmental impact while maximizing natural sea views.', 'stayora-theme' ), 'about-value-harmony.png', __( 'Modern architecture beside the coastline', 'stayora-theme' ) ),
	array( __( 'Heartfelt Connections', 'stayora-theme' ), __( 'Every touchpoint is tailored with care, creating an atmosphere where you feel cared for, free, and completely at ease.', 'stayora-theme' ), 'about-value-connections.png', __( 'Thoughtful hospitality and breakfast by the sea', 'stayora-theme' ) ),
);
$rows = '';
foreach ( $items as $item ) {
	$copy = stayora_pattern_group(
		__( 'Value text', 'stayora-theme' ),
		'stayora-value-copy',
		stayora_pattern_heading( $item[0], 3 ) . stayora_pattern_paragraph( $item[1] )
	);
	$rows .= stayora_pattern_about_grid(
		$item[0],
		'stayora-about-value-' . sanitize_title( $item[0] ),
		array( $copy, stayora_pattern_image( 'assets/images/figma/' . $item[2], $item[3] ) ),
		'stayora-about-value-row'
	);
}
echo stayora_pattern_group( __( 'What guides us', 'stayora-theme' ), 'stayora-about-values', $intro . stayora_pattern_group( __( 'Values', 'stayora-theme' ), 'stayora-values-list stayora-section-wrap', $rows ), 'section' );
