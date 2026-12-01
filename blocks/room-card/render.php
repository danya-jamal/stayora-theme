<?php
defined( 'ABSPATH' ) || exit;

$room_id = absint( $block->context['postId'] ?? 0 );
// Editor preview: the block renderer passes the room as post_id and sets it up as the current post.
if ( ! $room_id && defined( 'REST_REQUEST' ) && REST_REQUEST ) {
	$room_id = absint( get_the_ID() );
}
if ( ! $room_id || 'rooms' !== get_post_type( $room_id ) ) {
	return;
}

$parsed = parse_blocks( stayora_pattern_room_card() );
if ( ! empty( $parsed[0] ) ) {
	$card = new WP_Block( $parsed[0], array( 'postId' => $room_id, 'postType' => 'rooms' ) );
	echo $card->render();
}
