<?php
/** Current event data inside the archive's core Query Loop. */
$id = absint( $block->context['postId'] ?? get_the_ID() );
if ( 'event' !== get_post_type( $id ) || ( 'publish' !== get_post_status( $id ) && ! current_user_can( 'edit_post', $id ) ) ) {
	return;
}
$measure = get_post_meta( $id, 'event_text_measure', true );
$measure = in_array( $measure, array( 'compact', 'regular', 'wide' ), true ) ? $measure : 'regular';
$gallery = stayora_get_event_gallery( $id );
$framing = get_post_meta( $id, 'event_detail_framing', true );
$gallery_class = static function ( $image_id ) use ( $framing ) {
	$size = wp_get_attachment_metadata( $image_id );
	$is_portrait = ( $size['height'] ?? 0 ) > ( $size['width'] ?? 0 );
	return 'stayora-event-programme-detail' . ( 'portrait' === $framing && $is_portrait ? ' is-portrait-detail' : '' );
};
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'stayora-event-card-details is-copy-' . $measure ) ); ?>>
	<?php if ( count( $gallery ) > 1 ) : ?>
	<div class="stayora-event-programme-gallery stayora-event-gallery swiper" data-image-label="<?php echo esc_attr( __( 'Show image %d', 'stayora-theme' ) ); ?>" role="region" aria-label="<?php echo esc_attr( sprintf( __( '%s gallery', 'stayora-theme' ), get_the_title( $id ) ) ); ?>">
		<div class="swiper-wrapper">
			<?php foreach ( $gallery as $image_id ) : ?>
			<div class="swiper-slide">
				<figure class="<?php echo esc_attr( $gallery_class( $image_id ) ); ?>">
					<?php echo wp_get_attachment_image( $image_id, 'full', false, array( 'loading' => 'lazy' ) ); ?>
				</figure>
			</div>
			<?php endforeach; ?>
		</div>
		<div class="swiper-pagination"></div>
	</div>
	<?php elseif ( $gallery ) : ?>
	<figure class="<?php echo esc_attr( $gallery_class( $gallery[0] ) ); ?>">
		<?php echo wp_get_attachment_image( $gallery[0], 'full', false, array( 'loading' => 'lazy' ) ); ?>
	</figure>
	<?php endif; ?>
	<div class="stayora-event-programme-description">
		<?php
		$body = serialize_blocks( array_filter( parse_blocks( get_post_field( 'post_content', $id ) ), static function ( $block ) {
			return ! stayora_is_event_gallery( $block );
		} ) );
		echo trim( $body ) ? do_blocks( $body ) : wpautop( esc_html( get_post_field( 'post_excerpt', $id ) ) );
		?>
	</div>
	<?php
	$schedule = trim( (string) get_post_meta( $id, 'event_schedule', true ) );
	if ( $schedule ) : ?>
		<p class="stayora-event-programme-schedule"><?php echo esc_html( $schedule ); ?></p>
	<?php else :
		$link = stayora_get_event_contact( $id );
		$button = do_blocks( stayora_pattern_button( $link['title'], $link['url'], 'stayora-text' ) );
		if ( '_blank' === $link['target'] ) {
			$processor = new WP_HTML_Tag_Processor( $button );
			if ( $processor->next_tag( 'a' ) ) {
				$processor->set_attribute( 'target', '_blank' );
				$processor->set_attribute( 'rel', 'noopener noreferrer' );
			}
			$button = $processor->get_updated_html();
		}
		echo $button;
	endif;
	?>
</div>
