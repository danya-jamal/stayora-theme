<?php
/**
 * Title: Coastal photo gallery
 * Slug: stayora-theme/home-gallery
 * Categories: image
 */
$heading = stayora_pattern_group(
	__( 'Gallery heading', 'stayora-theme' ),
	'stayora-home-section-heading',
	stayora_pattern_paragraph( __( 'Photo Gallery', 'stayora-theme' ), 'stayora-eyebrow' ) .
	stayora_pattern_heading( __( 'Moments Captured at the Water’s Edge', 'stayora-theme' ), 2 )
);
$gallery_id = 'stayora-coastal-gallery';
$gallery_attrs = array(
	'uniqueID'       => $gallery_id,
	'type'           => 'fluidcarousel',
	'carouselAlign'  => true,
	'carouselHeight' => array( 525, 420, 380 ),
	'arrowStyle'     => 'dark',
	'dotStyle'       => 'none',
	'autoPlay'       => false,
	'transSpeed'     => 650,
	'gutter'         => array( 32, 24, 0 ),
	'linkTo'         => 'media',
	'lightbox'       => 'magnific',
	'lightboxCaption'=> false,
);
$gallery = '<!-- wp:kadence/advancedgallery ' . wp_json_encode( $gallery_attrs + array( 'kbVersion' => 2 ) ) . ' /-->';
echo stayora_pattern_group(
	__( 'Photo gallery', 'stayora-theme' ),
	'stayora-home-gallery',
	$heading . $gallery,
	'section'
);
