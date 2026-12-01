<?php
/** Reuse the gallery saved in this post, with its existing slider and lightbox. */
$id = absint( $block->context['postId'] ?? get_the_ID() );
if ( 'post' !== get_post_type( $id ) || ! current_user_can( 'read_post', $id ) && ( 'publish' !== get_post_status( $id ) || post_password_required( $id ) ) ) {
 return;
}
if ( post_password_required( $id ) ) { return; }
$gallery = stayora_post_lead_gallery( $id );
if ( $gallery ) {
 stayora_post_lead_media_rendered( $id, true );
 echo render_block( $gallery );
} elseif ( has_post_thumbnail( $id ) ) {
 echo render_block( array( 'blockName' => 'core/post-featured-image', 'attrs' => array( 'sizeSlug' => 'full' ), 'innerBlocks' => array(), 'innerHTML' => '', 'innerContent' => array() ) );
}
