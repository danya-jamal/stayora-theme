<?php
defined( 'ABSPATH' ) || exit;

$room_id = absint( $block->context['postId'] ?? 0 );
if ( ! $room_id || 'rooms' !== get_post_type( $room_id ) ) {
	return;
}

$parsed = parse_blocks( stayora_pattern_room_card() );
if ( ! empty( $parsed[0] ) ) {
	$card = new WP_Block( $parsed[0], array( 'postId' => $room_id, 'postType' => 'rooms' ) );
	echo $card->render();
}
