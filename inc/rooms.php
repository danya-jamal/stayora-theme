<?php
/** Rooms archive bindings and reusable room data blocks. */
defined( 'ABSPATH' ) || exit;

/** Limit all room data renderers to readable room posts. */
function stayora_room_context_id( $block ) {
	$id = absint( $block->context['postId'] ?? 0 );
	$post = get_post( $id );
	if ( ! $post || 'rooms' !== $post->post_type || ( 'publish' !== $post->post_status && ! current_user_can( 'edit_post', $id ) ) || ( post_password_required( $post ) && ! current_user_can( 'edit_post', $id ) ) ) {
		return 0;
	}
	return $id;
}

/** Turn an editable bed configuration into the compact count used on cards. */
function stayora_room_beds_short( $description ) {
	$description = sanitize_text_field( $description );
	if ( '' === $description ) { return ''; }
	preg_match_all( '/(?:^|[+,;&\/]|\band\b)\s*(\d+)\s+/i', $description, $matches );
	$count = array_sum( array_map( 'intval', $matches[1] ?? array() ) );
	if ( ! $count && preg_match( '/\b(\d+)\b/', $description, $match ) ) { $count = absint( $match[1] ); }
	if ( ! $count && preg_match( '/\b(?:king|queen|double|full|twin|single|sofa|bunk)\b/i', $description ) ) { $count = 1; }
	return $count ? sprintf( _n( '%d Bed', '%d Beds', $count, 'stayora-theme' ), $count ) : '';
}

/** Scalar values used by bound core Paragraph and Button blocks. */
function stayora_room_binding_value( $key, $id, $format = '' ) {
	if ( 'permalink' === $key ) { return get_permalink( $id ); }
	$value = get_post_meta( $id, $key, true );
	if ( 'room_price' === $key ) {
		return sanitize_text_field( $value );
	}
	if ( 'room_area' === $key ) { return $value ? absint( $value ) . ' ft²' : ''; }
	if ( 'room_guests' === $key ) { return $value ? sprintf( _n( '%d Guest', '%d Guests', absint( $value ), 'stayora-theme' ), absint( $value ) ) : ''; }
	if ( 'room_beds_short' === $key ) { return stayora_room_beds_short( get_post_meta( $id, 'room_bed', true ) ); }
	if ( 'room_bed' === $key && 'count' === $format ) { return stayora_room_beds_short( $value ); }
	return 'room_bed' === $key ? sanitize_text_field( $value ) : '';
}

add_action( 'init', function () {
	if ( ! post_type_exists( 'rooms' ) ) { return; }
	foreach ( array( 'room_price', 'room_area', 'room_bed', 'room_beds_short', 'room_guests' ) as $key ) {
		// ACF stores scalar values as strings. Keep its stored format stable in REST.
		register_post_meta( 'rooms', $key, array(
			'type' => 'string', 'single' => true, 'show_in_rest' => true,
			'sanitize_callback' => 'sanitize_textarea_field',
			'auth_callback' => function ( $allowed, $key, $id ) { return current_user_can( 'edit_post', $id ); },
		) );
	}
	foreach ( array( 'room_area_icon', 'room_bed_icon', 'room_guests_icon' ) as $key ) {
		register_post_meta( 'rooms', $key, array( 'type' => 'integer', 'single' => true, 'show_in_rest' => true, 'sanitize_callback' => 'absint', 'auth_callback' => function ( $allowed, $key, $id ) { return current_user_can( 'edit_post', $id ); } ) );
	}
	register_block_bindings_source( 'stayora/room', array(
		'label' => __( 'ACF Room details', 'stayora-theme' ),
		'uses_context' => array( 'postId', 'postType' ),
		'get_value_callback' => function ( $args, $block, $attribute ) {
			$id = stayora_room_context_id( $block );
			if ( ! $id ) { return ''; }
			$key = $args['key'] ?? '';
			if ( 'core/image' === $block->name && 'url' === $attribute && in_array( $key, array( 'room_area_icon', 'room_bed_icon', 'room_guests_icon' ), true ) ) { $image = absint( get_post_meta( $id, $key, true ) ); return $image && 'attachment' === get_post_type( $image ) && 'trash' !== get_post_status( $image ) ? ( wp_get_attachment_url( $image ) ?: '' ) : ''; }
			if ( 'core/button' === $block->name && 'url' === $attribute && 'permalink' === $key ) { return get_permalink( $id ); }
			if ( ( in_array( $block->name, array( 'core/paragraph', 'core/heading' ), true ) && 'content' === $attribute ) || ( 'core/button' === $block->name && 'text' === $attribute ) ) { return nl2br( esc_html( stayora_room_binding_value( $key, $id, $args['format'] ?? '' ) ) ); }
			return '';
		},
	) );
	register_block_type( get_theme_file_path( 'blocks/room-data' ) );
	register_block_type( get_theme_file_path( 'blocks/room-card' ) );
}, 25 );

/** Populate the native single-room Accordion from the existing ACF FAQ repeater. */
add_filter( 'render_block_core/accordion', function ( $html, $block, $instance ) {
	$class_name = $block['attrs']['className'] ?? '';
	if ( false === strpos( $class_name, 'stayora-room-faq-template' ) ) { return $html; }
	$room_id = stayora_room_context_id( $instance );
	if ( ! $room_id ) {
		$queried_id = absint( get_queried_object_id() );
		$room_id    = 'rooms' === get_post_type( $queried_id ) ? $queried_id : 0;
	}
	if ( ! $room_id || ! function_exists( 'get_field' ) ) { return $html; }
	$rows  = get_field( 'room_faqs', $room_id );
	$items = '';
	foreach ( is_array( $rows ) ? $rows : array() as $row ) {
		$question = trim( (string) ( $row['question'] ?? '' ) );
		$answer   = trim( (string) ( $row['answer'] ?? '' ) );
		if ( '' === $question || '' === $answer ) { continue; }
		$items .= '<!-- wp:accordion-item --><div class="wp-block-accordion-item">' .
			'<!-- wp:accordion-heading {"level":3} --><h3 class="wp-block-accordion-heading has-icon has-icon-right"><button type="button" class="wp-block-accordion-heading__toggle"><span class="wp-block-accordion-heading__toggle-title">' . esc_html( $question ) . '</span><span class="wp-block-accordion-heading__toggle-icon" aria-hidden="true">+</span></button></h3><!-- /wp:accordion-heading -->' .
			'<!-- wp:accordion-panel --><div class="wp-block-accordion-panel" role="region"><!-- wp:paragraph --><p>' . nl2br( esc_html( $answer ) ) . '</p><!-- /wp:paragraph --></div><!-- /wp:accordion-panel --></div><!-- /wp:accordion-item -->';
	}
	if ( '' === $items ) { return $html; }
	return do_blocks( '<!-- wp:accordion {"autoclose":true,"className":"stayora-room-faqs"} --><div class="wp-block-accordion stayora-room-faqs" role="group">' . $items . '</div><!-- /wp:accordion -->' );
}, 10, 3 );

/** Keep the stored short value synchronized for integrations that read room meta directly. */
function stayora_sync_room_beds_short( $post_id ) {
	if ( 'rooms' !== get_post_type( $post_id ) || wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) { return; }
	$short = stayora_room_beds_short( get_post_meta( $post_id, 'room_bed', true ) );
	if ( $short !== get_post_meta( $post_id, 'room_beds_short', true ) ) { update_post_meta( $post_id, 'room_beds_short', $short ); }
}
add_action( 'save_post_rooms', 'stayora_sync_room_beds_short' );
add_action( 'init', function () {
	if ( '2' === get_option( 'stayora_room_beds_short_version' ) || ! post_type_exists( 'rooms' ) ) { return; }
	$ids = get_posts( array( 'post_type' => 'rooms', 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids' ) );
	foreach ( $ids as $id ) { stayora_sync_room_beds_short( $id ); }
	update_option( 'stayora_room_beds_short_version', '2', false );
}, 30 );

/** Add the complete fact as a native tooltip while CSS safely ellipsizes the card value. */
add_filter( 'render_block_core/paragraph', function ( $html, $block, $instance ) {
	$class_name = $block['attrs']['className'] ?? '';
	$is_fact = false !== strpos( $class_name, 'stayora-room-card-feature-value' );
	$is_description = false !== strpos( $class_name, 'stayora-room-card-description' );
	if ( ! $is_fact && ! $is_description ) { return $html; }
	$binding = $block['attrs']['metadata']['bindings']['content'] ?? array();
	$value = trim( wp_strip_all_tags( $html ) );
	if ( 'stayora/room' === ( $binding['source'] ?? '' ) ) {
		$id = stayora_room_context_id( $instance );
		if ( ! $id ) { return $html; }
		$value = stayora_room_binding_value( $binding['args']['key'] ?? '', $id, $binding['args']['format'] ?? '' );
	}
	if ( '' === $value ) { return $html; }
	$tags = new WP_HTML_Tag_Processor( $html );
	if ( $tags->next_tag( 'P' ) ) { $tags->set_attribute( 'title', $value ); }
	return $tags->get_updated_html();
}, 10, 3 );

/** Expose the complete archive-card description when its one-line preview is truncated. */
add_filter( 'render_block_core/post-excerpt', function ( $html, $block ) {
	if ( false === strpos( $block['attrs']['className'] ?? '', 'stayora-room-card-excerpt' ) ) { return $html; }
	$text = trim( wp_strip_all_tags( $html ) );
	if ( '' === $text ) { return $html; }
	$tags = new WP_HTML_Tag_Processor( $html );
	if ( $tags->next_tag( array( 'class_name' => 'wp-block-post-excerpt__excerpt' ) ) ) {
		$tags->set_attribute( 'title', $text );
	}
	return $tags->get_updated_html();
}, 10, 2 );

/** Correct the legacy saved homepage card value while keeping its paragraph editable. */
add_filter( 'render_block_core/paragraph', function ( $html ) {
	if ( is_admin() || ! is_front_page() || 'sq. ft' !== trim( wp_strip_all_tags( $html ) ) ) { return $html; }
	return preg_replace( '/>\s*sq\. ft\s*</', '>550 sq. ft<', $html, 1 ) ?: $html;
}, 20 );

add_action( 'enqueue_block_editor_assets', function () {
	wp_enqueue_script( 'stayora-room-bindings', get_theme_file_uri( 'assets/js/room-bindings.js' ), array( 'wp-blocks', 'wp-core-data', 'wp-i18n' ), (string) filemtime( get_theme_file_path( 'assets/js/room-bindings.js' ) ), true );
} );

/** Replace the old saved archive pattern reference once; future Site Editor saves remain authoritative. */
add_action( 'init', function () {
	if ( '1' === get_option( 'stayora_rooms_archive_editable_gallery' ) ) { return; }
	$template = get_block_template( get_stylesheet() . '//archive-rooms', 'wp_template' );
	$file = get_theme_file_path( 'templates/archive-rooms.html' );
	if ( $template && ! empty( $template->wp_id ) && is_readable( $file ) ) {
		$result = wp_update_post( array( 'ID' => $template->wp_id, 'post_content' => file_get_contents( $file ) ), true );
		if ( is_wp_error( $result ) ) { return; }
	}
	update_option( 'stayora_rooms_archive_editable_gallery', '1', false );
}, 40 );

/** Add native adjacent-room links to an existing saved FSE template without replacing editor changes. */
add_action( 'wp_loaded', function () {
	if ( '2' === get_option( 'stayora_single_room_navigation' ) ) { return; }
	$template = get_block_template( get_stylesheet() . '//single-rooms', 'wp_template' );
	if ( ! $template ) { return; }
	if ( $template && ! empty( $template->wp_id ) && ! str_contains( $template->content, 'stayora-room-navigation' ) ) {
		$navigation = '<!-- wp:group {"metadata":{"name":"Previous and next rooms"},"className":"stayora-single-navigation stayora-room-navigation","layout":{"type":"flex","justifyContent":"space-between","flexWrap":"nowrap"}} --><div class="wp-block-group stayora-single-navigation stayora-room-navigation">' .
			'<!-- wp:post-navigation-link {"type":"previous","label":"Previous","showTitle":false,"className":"is-style-stayora-post-previous"} /-->' .
			'<!-- wp:post-navigation-link {"type":"next","label":"Next","showTitle":false,"className":"is-style-stayora-post-next"} /-->' .
			'</div><!-- /wp:group -->';
		$position = strrpos( $template->content, '</main>' );
		if ( false === $position ) { return; }
		$content = substr_replace( $template->content, $navigation, $position, 0 );
		$result = wp_update_post( array( 'ID' => $template->wp_id, 'post_content' => $content ), true );
		if ( is_wp_error( $result ) ) { return; }
	}
	update_option( 'stayora_single_room_navigation', '2', false );
}, 41 );

/** Replace only the legacy saved single-room hero media and copy blocks. */
add_action( 'wp_loaded', function () {
	if ( '1' === get_option( 'stayora_single_room_hero_triptych' ) ) { return; }
	$template = get_block_template( get_stylesheet() . '//single-rooms', 'wp_template' );
	if ( ! $template || empty( $template->wp_id ) ) {
		update_option( 'stayora_single_room_hero_triptych', '1', false );
		return;
	}
	$content = preg_replace(
		'/<!-- wp:post-featured-image (?=[^>]*stayora-rooms-hero-photo).*?\/-->/s',
		'<!-- wp:stayora\/room-data {"view":"hero-gallery"} /-->',
		$template->content,
		1,
		$media_replacements
	);
	$content = preg_replace(
		'/<!-- wp:post-excerpt (?=[^>]*stayora-rooms-hero-description).*?\/-->/s',
		'<!-- wp:stayora\/room-data {"view":"hero-excerpt"} /-->',
		$content,
		1,
		$excerpt_replacements
	);
	if ( null === $content ) { return; }
	if ( $media_replacements || $excerpt_replacements ) {
		$result = wp_update_post( array( 'ID' => $template->wp_id, 'post_content' => $content ), true );
		if ( is_wp_error( $result ) ) { return; }
	}
	update_option( 'stayora_single_room_hero_triptych', '1', false );
}, 42 );

/** Restore the ACF-backed photo gallery in older saved single-room templates. */
add_action( 'wp_loaded', function () {
	if ( '1' === get_option( 'stayora_single_room_photo_gallery' ) ) { return; }
	$template = get_block_template( get_stylesheet() . '//single-rooms', 'wp_template' );
	if ( ! $template || empty( $template->wp_id ) ) {
		update_option( 'stayora_single_room_photo_gallery', '1', false );
		return;
	}
	if ( ! str_contains( $template->content, '"uniqueID":"stayora-room-gallery"' ) ) {
		$gallery = '<!-- wp:kadence/advancedgallery {"kbVersion":2,"uniqueID":"stayora-room-gallery","type":"carousel","columns":[4,3,3,2,1,1],"gutter":[32,32,32],"imageRatio":"port34","slidesScroll":"1","transSpeed":400,"autoPlay":false,"arrowStyle":"none","dotStyle":"dark","linkTo":"none","metadata":{"name":"Room photo gallery"},"className":"stayora-room-kadence-gallery"} /-->';
		$content = preg_replace( '/(?=<!-- wp:group (?=[^>]*stayora-room-location)[^>]*-->)/', $gallery . "\n", $template->content, 1, $replacements );
		if ( null === $content || ! $replacements ) { return; }
		$result = wp_update_post( array( 'ID' => $template->wp_id, 'post_content' => $content ), true );
		if ( is_wp_error( $result ) ) { return; }
	}
	update_option( 'stayora_single_room_photo_gallery', '1', false );
}, 43 );


/** Format a local attachment for Kadence without substituting fallback media. */
function stayora_room_attachment_image( $id ) {
	$id = absint( $id );
	if ( ! $id || ! wp_attachment_is_image( $id ) || 'trash' === get_post_status( $id ) ) { return null; }
	$full = wp_get_attachment_image_src( $id, 'full' );
	if ( ! $full ) { return null; }
	$original_url = wp_get_original_image_url( $id );
	$original_path = wp_get_original_image_path( $id );
	$original_size = $original_path && is_readable( $original_path ) ? wp_getimagesize( $original_path ) : false;
	if ( $original_url && $original_size && $original_size[0] > $full[1] ) {
		$full = array( $original_url, $original_size[0], $original_size[1] );
	}
	return array(
		'id' => $id, 'url' => $full[0], 'fullUrl' => $full[0], 'lightUrl' => $full[0],
		'thumbUrl' => $full[0], 'width' => $full[1], 'height' => $full[2],
		'alt' => (string) get_post_meta( $id, '_wp_attachment_image_alt', true ),
	);
}

/** Supply the current room's ordered ACF gallery to Kadence. */
function stayora_room_gallery_images( $room_id ) {
	$gallery = function_exists( 'get_field' )
		? get_field( 'room_gallery', $room_id, false )
		: get_post_meta( $room_id, 'room_gallery', true );
	$images = array();
	foreach ( is_array( $gallery ) ? $gallery : array() as $image ) {
		$image_data = stayora_room_attachment_image( is_array( $image ) ? ( $image['ID'] ?? $image['id'] ?? 0 ) : $image );
		if ( $image_data ) { $images[] = $image_data; }
	}
	return $images;
}

/** Build the hero exclusively from this room's featured image and ACF gallery. */
function stayora_room_hero_images( $room_id ) {
	$featured_id = absint( get_post_thumbnail_id( $room_id ) );
	$featured = stayora_room_attachment_image( $featured_id );
	if ( ! $featured ) { return array(); }
	$images = array( $featured );
	$used = array( $featured_id => true );
	foreach ( stayora_room_gallery_images( $room_id ) as $image ) {
		$id = absint( $image['id'] ?? 0 );
		if ( ! $id || isset( $used[ $id ] ) ) { continue; }
		$images[] = $image;
		$used[ $id ] = true;
		if ( 3 === count( $images ) ) { break; }
	}
	return $images;
}

/** Populate only the single-room Kadence gallery at front-end render time (no Pro). */
function stayora_render_room_gallery( $html, $parsed, $instance ) {
	if ( is_admin() || ! is_singular( 'rooms' ) || 'kadence/advancedgallery' !== ( $parsed['blockName'] ?? '' ) || 'stayora-room-gallery' !== ( $parsed['attrs']['uniqueID'] ?? '' ) ) {
		return $html;
	}
	$room_id = get_queried_object_id();
	$context = (object) array( 'context' => array( 'postId' => $room_id ) );
	if ( ! stayora_room_context_id( $context ) ) { return ''; }
	$images = stayora_room_gallery_images( $room_id );
	if ( ! $images ) { return ''; }
	$type = WP_Block_Type_Registry::get_instance()->get_registered( 'kadence/advancedgallery' );
	if ( ! $type || ! is_callable( $type->render_callback ) ) { return $html; }
	// Retain every saved carousel option; replace only its image source.
	$attributes = $type->prepare_attributes_for_render( $parsed['attrs'] ?? array() );
	$attributes['kbVersion'] = 2;
	$attributes['imagesDynamic'] = $images;
	$attributes['ids'] = array_column( $images, 'id' );
	// Call Kadence's registered renderer directly, avoiding recursive render_block filters.
	$rendered = call_user_func( $type->render_callback, $attributes, '', $instance );
	// The direct renderer runs after WordPress has left this block's support context.
	$tags = new WP_HTML_Tag_Processor( $rendered );
	if ( $tags->next_tag() ) {
		$tags->add_class( 'wp-block-kadence-advancedgallery' );
		foreach ( preg_split( '/\s+/', trim( $attributes['className'] ?? '' ) ) as $class ) {
			if ( '' !== $class ) { $tags->add_class( $class ); }
		}
	}
	return $tags->get_updated_html();
}
add_filter( 'render_block', 'stayora_render_room_gallery', 10, 3 );
