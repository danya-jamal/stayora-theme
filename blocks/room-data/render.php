<?php
defined( 'ABSPATH' ) || exit;
$room_id = stayora_room_context_id( $block );
if ( ! $room_id || ! function_exists( 'get_field' ) ) { return; }
if ( 'hero-gallery' === ( $attributes['view'] ?? '' ) ) {
	$images = stayora_room_hero_images( $room_id );
	if ( 3 !== count( $images ) || ! WP_Block_Type_Registry::get_instance()->is_registered( 'kadence/advancedgallery' ) ) { return; }
	echo render_block( array(
		'blockName' => 'kadence/advancedgallery',
		'attrs' => array(
			'kbVersion' => 2, 'uniqueID' => 'stayora-room-hero-carousel',
			'type' => 'carousel', 'columns' => array( 3, 3, 3, 1, 1, 1 ),
			'gutter' => array( 0, 0, 0 ), 'imageRatio' => 'port34',
			'slidesScroll' => '1', 'autoPlay' => true, 'autoSpeed' => 5000, 'transSpeed' => 700,
			'arrowStyle' => 'none', 'dotStyle' => 'light', 'showPauseButton' => false,
			'linkTo' => 'none', 'imagesDynamic' => $images, 'className' => 'stayora-room-hero-carousel',
		),
		'innerBlocks' => array(), 'innerHTML' => '', 'innerContent' => array(),
	) );
	return;
}
if ( 'hero-excerpt' === ( $attributes['view'] ?? '' ) ) {
	$excerpt = trim( wp_strip_all_tags( get_the_excerpt( $room_id ) ) );
	if ( '' === $excerpt ) { return; }
	echo '<p ' . get_block_wrapper_attributes( array( 'class' => 'stayora-rooms-hero-description' ) ) . '>' . esc_html( wp_trim_words( $excerpt, 20, '…' ) ) . '</p>';
	return;
}
if ( 'location' === ( $attributes['view'] ?? '' ) ) {
 $name = get_bloginfo( 'name' );
 $lat = get_post_meta( $room_id, 'room_latitude', true );
 $lng = get_post_meta( $room_id, 'room_longitude', true );
 if ( '' === $name || ! is_numeric( $lat ) || ! is_numeric( $lng ) || abs( (float) $lat ) > 90 || abs( (float) $lng ) > 180 ) { return; }
 wp_enqueue_style( 'stayora-leaflet' ); wp_enqueue_script( 'stayora-contact-map' );
 $url = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $lat . ',' . $lng );
 echo '<div ' . get_block_wrapper_attributes( array( 'class' => 'stayora-room-location-map' ) ) . '><div class="stayora-leaflet-map" style="height:441px" data-latitude="' . esc_attr( $lat ) . '" data-longitude="' . esc_attr( $lng ) . '" data-location-name="' . esc_attr( $name ) . '" data-button-text="' . esc_attr__( 'Open in Google Maps', 'stayora-theme' ) . '" role="region" aria-label="' . esc_attr( $name ) . '"></div><a class="stayora-map-fallback" href="' . esc_url( $url ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( $name ) . ' — ' . esc_html__( 'Open in Google Maps', 'stayora-theme' ) . '</a></div>';
 return;
}
if ( 'faqs' === ( $attributes['view'] ?? '' ) ) {
 $rows = get_field( 'room_faqs', $room_id );
 $items = '';
 foreach ( is_array( $rows ) ? $rows : array() as $row ) {
  $question = trim( (string) ( $row['question'] ?? '' ) );
  $answer = trim( (string) ( $row['answer'] ?? '' ) );
  if ( '' === $question || '' === $answer ) { continue; }
  $items .= '<!-- wp:accordion-item --><div class="wp-block-accordion-item">' .
   '<!-- wp:accordion-heading {"level":3} --><h3 class="wp-block-accordion-heading has-icon has-icon-right"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title">' . esc_html( $question ) . '</span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3><!-- /wp:accordion-heading -->' .
   '<!-- wp:accordion-panel --><div class="wp-block-accordion-panel"><!-- wp:paragraph --><p>' . nl2br( esc_html( $answer ) ) . '</p><!-- /wp:paragraph --></div><!-- /wp:accordion-panel --></div><!-- /wp:accordion-item -->';
 }
 if ( '' === $items ) { return; }
 echo '<section ' . get_block_wrapper_attributes( array( 'class' => 'stayora-room-faqs' ) ) . '>';
 if ( $attributes['showHeading'] ?? true ) { echo '<h2>' . esc_html( get_the_title( $room_id ) ) . ' — ' . esc_html__( 'FAQs', 'stayora-theme' ) . '</h2>'; }
 echo do_blocks( '<!-- wp:accordion {"autoclose":true} --><div class="wp-block-accordion">' . $items . '</div><!-- /wp:accordion -->' );
 echo '</section>';
 return;
}
if ( 'amenities' === ( $attributes['view'] ?? 'gallery' ) ) {
	$rows = get_field( 'room_amenities', $room_id );
	if ( ! is_array( $rows ) || ! $rows ) { return; }
	echo '<ul ' . get_block_wrapper_attributes( array( 'class' => 'stayora-room-amenities' ) ) . '>';
	foreach ( $rows as $row ) {
		if ( empty( $row['room_amenity_label'] ) ) { continue; }
		echo '<li>';
		if ( ! empty( $row['room_amenity_icon'] ) ) { echo wp_get_attachment_image( absint( $row['room_amenity_icon'] ), 'thumbnail', false, array( 'alt' => '', 'width' => 26, 'height' => 26 ) ); }
		echo '<span>' . esc_html( $row['room_amenity_label'] ) . '</span></li>';
	}
	echo '</ul>';
	return;
}
// Compatibility for saved room-data gallery blocks: Kadence owns rendering and controls.
$images = stayora_room_gallery_images( $room_id );
if ( ! $images || ! WP_Block_Type_Registry::get_instance()->is_registered( 'kadence/advancedgallery' ) ) { return; }
echo render_block( array(
 'blockName' => 'kadence/advancedgallery',
 'attrs' => array(
  'kbVersion' => 2, 'uniqueID' => wp_unique_id( 'stayora-room-kadence-' ),
  'type' => 'carousel', 'columns' => array( 4, 3, 3, 2, 1, 1 ),
  'gutter' => array( 32, 32, 32 ), 'imageRatio' => 'port34',
  'slidesScroll' => '1', 'autoPlay' => false, 'arrowStyle' => 'none', 'dotStyle' => 'dark',
  'linkTo' => 'none', 'imagesDynamic' => $images, 'className' => 'stayora-room-kadence-gallery',
 ),
 'innerBlocks' => array(), 'innerHTML' => '', 'innerContent' => array(),
) );
