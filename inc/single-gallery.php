<?php
/** Add a lightbox using the images saved in each story gallery block. */

defined( 'ABSPATH' ) || exit;

add_filter( 'acf/prepare_field/name=post_gallery', '__return_false' );

function stayora_is_post_gallery_block( $block ) {
	return 'kadence/advancedgallery' === ( $block['blockName'] ?? '' )
		&& 'stayora-post-gallery' === ( $block['attrs']['uniqueID'] ?? '' );
}

/** Retain the requested same-page lightbox while Kadence manages the main slider. */
add_filter( 'render_block_kadence/advancedgallery', function ( $html, $block, $instance ) {
	if ( ! stayora_is_post_gallery_block( $block ) ) {
		return $html;
	}
	$images = $block['attrs']['imagesDynamic'] ?? array();
	if ( ! $images ) {
		return '';
	}
	$post_id = absint( $instance->context['postId'] ?? get_the_ID() );
	$lightbox_image_id = 'story-lightbox-image-' . $post_id;
	$lightbox_images = array_map( function ( $image ) {
		return array( 'url' => $image['fullUrl'] ?? $image['url'], 'alt' => $image['alt'] ?? '' );
	}, $images );
	$output = '<div class="stayora-post-gallery-shell" role="region" aria-label="' . esc_attr__( 'Post image gallery', 'stayora-theme' ) . '" data-post-gallery-images="' . esc_attr( wp_json_encode( $lightbox_images ) ) . '">' . $html;
	$output .= '<a class="stayora-single-expand" href="' . esc_url( $lightbox_images[0]['url'] ) . '" aria-label="' . esc_attr__( 'Open full-size image', 'stayora-theme' ) . '"><img src="' . esc_url( get_theme_file_uri( 'assets/images/figma/single-image-expand.svg' ) ) . '" alt="" width="16" height="16"></a>';
	$output .= '<dialog class="stayora-post-lightbox" aria-label="' . esc_attr__( 'Full-size post image', 'stayora-theme' ) . '"><button type="button" class="stayora-post-lightbox-close" aria-label="' . esc_attr__( 'Close image', 'stayora-theme' ) . '">&times;</button><div class="stayora-post-lightbox-media" id="' . esc_attr( $lightbox_image_id ) . '"><img alt=""></div><div class="stayora-post-dots stayora-lightbox-dots">';
	$count = count( $images );
	foreach ( $images as $index => $image ) {
		$output .= '<button type="button" aria-label="' . esc_attr( sprintf( __( 'Show image %1$d of %2$d', 'stayora-theme' ), $index + 1, $count ) ) . '" aria-controls="' . esc_attr( $lightbox_image_id ) . '" aria-current="' . ( 0 === $index ? 'true' : 'false' ) . '"></button>';
	}
	return $output . '</div></dialog></div>';
}, 10, 3 );

/** Keep gallery content in the post while positioning it through the template. */
function stayora_post_lead_gallery( $post_id ) {
 foreach ( parse_blocks( get_post_field( 'post_content', $post_id ) ) as $item ) {
  if ( stayora_is_post_gallery_block( $item ) ) { return $item; }
 }
 return null;
}

function stayora_post_lead_media_rendered( $post_id, $mark = false ) {
 static $rendered = array();
 if ( $mark ) { $rendered[ $post_id ] = true; }
 return ! empty( $rendered[ $post_id ] );
}

add_action( 'init', function () {
 register_block_type( get_theme_file_path( 'blocks/post-lead-media' ) );
} );

// Omit only the gallery already displayed above the heading, before do_blocks.
add_filter( 'the_content', function ( $content ) {
 if ( ! is_singular( 'post' ) || ! stayora_post_lead_media_rendered( get_the_ID() ) ) { return $content; }
 $blocks = parse_blocks( $content );
 foreach ( $blocks as $index => $item ) {
  if ( stayora_is_post_gallery_block( $item ) ) {
   unset( $blocks[ $index ] );
   return serialize_blocks( $blocks );
  }
 }
 return $content;
}, 8 );
