<?php
/** Small helpers for composing editable core blocks in theme patterns. */

defined( 'ABSPATH' ) || exit;

function stayora_pattern_group( $name, $class_name, $content, $tag_name = 'div' ) {
	$attributes = array(
		'metadata'  => array( 'name' => $name ),
		'className' => $class_name,
		'layout'    => array( 'type' => 'default' ),
	);
	if ( 'div' !== $tag_name ) {
		$attributes['tagName'] = $tag_name;
	}
	$tag = tag_escape( $tag_name );
	return '<!-- wp:group ' . wp_json_encode( $attributes ) . ' -->' .
		'<' . $tag . ' class="wp-block-group ' . esc_attr( $class_name ) . '">' . $content . '</' . $tag . '>' .
		'<!-- /wp:group -->';
}

function stayora_pattern_heading( $text, $level = 2, $class_name = '' ) {
	$level      = min( 6, max( 1, (int) $level ) );
	$attributes = array( 'level' => $level );
	if ( $class_name ) {
		$attributes['className'] = $class_name;
	}
	$class = 'wp-block-heading' . ( $class_name ? ' ' . $class_name : '' );
	return '<!-- wp:heading ' . wp_json_encode( $attributes ) . ' -->' .
		'<h' . $level . ' class="' . esc_attr( $class ) . '">' . esc_html( $text ) . '</h' . $level . '>' .
		'<!-- /wp:heading -->';
}

function stayora_pattern_paragraph( $text, $class_name = '' ) {
	$attributes = $class_name ? ' ' . wp_json_encode( array( 'className' => $class_name ) ) : '';
	$class      = $class_name ? ' class="' . esc_attr( $class_name ) . '"' : '';
	return '<!-- wp:paragraph' . $attributes . ' -->' .
		'<p' . $class . '>' . esc_html( $text ) . '</p><!-- /wp:paragraph -->';
}

function stayora_pattern_image( $relative_path, $alt, $class_name = '' ) {
	$path = get_theme_file_path( $relative_path );
	$size = file_exists( $path ) ? getimagesize( $path ) : false;
	if ( ! $size && file_exists( $path ) && 'svg' === pathinfo( $path, PATHINFO_EXTENSION ) ) {
		$handle = fopen( $path, 'r' );
		$head   = $handle ? fread( $handle, 1024 ) : '';
		if ( $handle ) {
			fclose( $handle );
		}
		if ( preg_match( '/<svg[^>]*\bwidth="([0-9.]+)"[^>]*\bheight="([0-9.]+)"/s', $head, $matches ) ) {
			$size = array( (int) $matches[1], (int) $matches[2] );
		}
	}
	if ( ! $size ) {
		return '';
	}
	$attributes = array( 'sizeSlug' => 'full', 'linkDestination' => 'none' );
	if ( $class_name ) {
		$attributes['className'] = $class_name;
	}
	$class = 'wp-block-image size-full' . ( $class_name ? ' ' . $class_name : '' );
	return '<!-- wp:image ' . wp_json_encode( $attributes ) . ' -->' .
		'<figure class="' . esc_attr( $class ) . '"><img src="' . esc_url( get_theme_file_uri( $relative_path ) ) . '" alt="' . esc_attr( $alt ) . '"/></figure>' .
		'<!-- /wp:image -->';
}

/** Portable image records understood by Kadence Gallery before Media import. */
function stayora_pattern_kadence_images( $images ) {
	return array_map( static function ( $image ) {
		$path = get_theme_file_path( $image[0] );
		$size = is_readable( $path ) ? wp_getimagesize( $path ) : false;
		$url  = '{{STAYORA_THEME_URI}}/' . ltrim( $image[0], '/' );
		return array(
			'url' => $url, 'fullUrl' => $url, 'lightUrl' => $url, 'thumbUrl' => $url,
			'width' => $size ? (int) $size[0] : 1200, 'height' => $size ? (int) $size[1] : 800,
			'alt' => $image[1] ?? '',
		);
	}, $images );
}

function stayora_pattern_button( $label, $url, $style = '' ) {
	$attributes = $style ? ' ' . wp_json_encode( array( 'className' => 'is-style-' . $style ) ) : '';
	$class      = 'wp-block-button' . ( $style ? ' is-style-' . $style : '' );
	return '<!-- wp:buttons --><div class="wp-block-buttons">' .
		'<!-- wp:button' . $attributes . ' -->' .
		'<div class="' . esc_attr( $class ) . '"><a class="wp-block-button__link wp-element-button" href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></div>' .
		'<!-- /wp:button --></div><!-- /wp:buttons -->';
}

function stayora_pattern_photo_hero( $eyebrow, $title, $description = '' ) {
	$image   = stayora_pattern_image( 'assets/images/figma/hero-coast.png', '', 'stayora-hero-photo' );
	$content = stayora_pattern_paragraph( $eyebrow, 'stayora-eyebrow' ) .
		stayora_pattern_heading( $title, 1, 'stayora-hero-title' );
	if ( $description ) {
		$content .= stayora_pattern_paragraph( $description, 'stayora-hero-description' );
	}
	return stayora_pattern_group( 'Hero copy', 'stayora-hero-copy', $content ) . $image;
}

/** Editable Kadence row/column composition used by the About patterns. */
function stayora_pattern_kadence_row( $name, $uid, $columns, $class_name = '' ) {
	$attrs = array( 'kbVersion' => 2, 'uniqueID' => $uid, 'metadata' => array( 'name' => $name ), 'columns' => count( $columns ), 'colLayout' => 'equal', 'columnGutter' => 'none', 'tabletLayout' => 'row', 'mobileLayout' => 'row', 'padding' => array( 0, 0, 0, 0 ), 'tabletPadding' => array( 0, 0, 0, 0 ), 'mobilePadding' => array( 0, 0, 0, 0 ), 'className' => $class_name );
	$html = '<!-- wp:kadence/rowlayout ' . wp_json_encode( $attrs ) . ' -->';
	foreach ( $columns as $index => $content ) {
		$column_uid = $uid . '-' . ( $index + 1 );
		$html .= '<!-- wp:kadence/column ' . wp_json_encode( array( 'id' => $index + 1, 'uniqueID' => $column_uid, 'metadata' => array( 'name' => $name . ' column ' . ( $index + 1 ) ), 'padding' => array( 0, 0, 0, 0 ) ) ) . ' --><div class="wp-block-kadence-column kadence-column' . esc_attr( $column_uid ) . '"><div class="kt-inside-inner-col">' . $content . '</div></div><!-- /wp:kadence/column -->';
	}
	return $html . '<!-- /wp:kadence/rowlayout -->';
}

/** Named core groups keep the About compositions fully editable without plugin setup. */
function stayora_pattern_about_grid( $name, $uid, $columns, $class_name = '' ) {
	$content = '';
	foreach ( $columns as $index => $column ) {
		$content .= stayora_pattern_group( $name . ' column ' . ( $index + 1 ), 'stayora-about-column', $column );
	}
	return stayora_pattern_group( $name, $class_name, $content );
}

/**
 * Editable placeholder for the Home services carousel, as on the original Home page.
 * The theme hides it and renders the live Services carousel in its place (inc/services.php).
 */
function stayora_pattern_home_service_placeholder() {
	return stayora_pattern_group(
		__( 'Featured service', 'stayora-theme' ),
		'stayora-home-service-feature',
		stayora_pattern_image( 'assets/images/figma/imgBedNearSwimmingPoolBeach1.png', __( 'Spa terrace overlooking the turquoise sea', 'stayora-theme' ) ) .
		stayora_pattern_group(
			__( 'Spa description', 'stayora-theme' ),
			'stayora-home-service-copy',
			stayora_pattern_image( 'assets/images/figma/imgVector1.svg', '', 'stayora-home-service-icon' ) .
			stayora_pattern_heading( __( 'Oceanfront Spa & Wellness', 'stayora-theme' ), 3 ) .
			stayora_pattern_paragraph( __( 'Rejuvenate with holistic sea-salt scrubs, hydrotherapy, and open-air pavilion massages listening to the gentle ocean tide.', 'stayora-theme' ) )
		)
	);
}

/**
 * Editable event rows for the Home events preview, as on the original Home page.
 * The theme replaces them with the live Events on output (inc/events.php).
 */
function stayora_pattern_home_event_placeholders() {
	$row = static function ( $name, $class_name, $photo, $photo_alt, $details_name, $detail, $text, $button ) {
		return stayora_pattern_group(
			$name,
			$class_name,
			stayora_pattern_image( 'assets/images/figma/' . $photo, $photo_alt, 'stayora-home-event-photo' ) .
			stayora_pattern_group(
				$details_name,
				'stayora-home-event-copy',
				stayora_pattern_heading( $name, 3 ) .
				stayora_pattern_image( 'assets/images/figma/' . $detail, '', 'stayora-home-event-detail' ) .
				stayora_pattern_paragraph( $text ) .
				$button
			)
		);
	};
	return $row( __( 'Seaside Wedding', 'stayora-theme' ), 'stayora-home-event-row', 'imgLuxuriousVillaWithModernArchitecturalDesign31.png', __( 'Seaside wedding setting', 'stayora-theme' ), __( 'Wedding details', 'stayora-theme' ), 'imgImage19.png', __( 'Exchange vows where golden sands meet crystal waters under a blanket of sunset hues.', 'stayora-theme' ), stayora_pattern_button( __( 'Explore events', 'stayora-theme' ), home_url( '/events/' ), 'stayora-outline' ) ) .
		$row( __( 'Curated Dining Affairs', 'stayora-theme' ), 'stayora-home-event-row stayora-home-event-row-reverse', 'imgLuxuriousVillaWithModernArchitecturalDesign32.png', __( 'Relaxed coastal gathering', 'stayora-theme' ), __( 'Dining details', 'stayora-theme' ), 'imgImage20.png', __( 'Unwind by the water with artisanal drinks and curated poolside service designed for ultimate relaxation.', 'stayora-theme' ), '' );
}

/** One canonical editable room card used by every Rooms query. */
function stayora_pattern_room_card() {
	$markup = <<<'BLOCKS'
<!-- wp:group {"metadata":{"name":"Room card"},"className":"stayora-home-room-card","layout":{"type":"default"}} --><div class="wp-block-group stayora-home-room-card"><!-- wp:post-featured-image {"sizeSlug":"full","isLink":false,"className":"stayora-archive-room-photo"} /--><!-- wp:group {"metadata":{"name":"Room card copy"},"className":"stayora-home-room-card-copy","layout":{"type":"default"}} --><div class="wp-block-group stayora-home-room-card-copy"><!-- wp:post-title {"level":3,"metadata":{"name":"Room title"}} /--><!-- wp:post-excerpt {"className":"stayora-room-card-excerpt","metadata":{"name":"Room excerpt"},"moreText":"","excerptLength":1000} /--><!-- wp:group {"metadata":{"name":"Room facts and link"},"className":"stayora-home-room-card-details","layout":{"type":"default"}} --><div class="wp-block-group stayora-home-room-card-details"><!-- wp:group {"metadata":{"name":"Room facts"},"className":"stayora-room-card-features","layout":{"type":"default"}} --><div class="wp-block-group stayora-room-card-features"><!-- wp:group {"metadata":{"name":"Room area"},"className":"stayora-room-card-feature","layout":{"type":"default"}} --><div class="wp-block-group stayora-room-card-feature"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"stayora-room-card-feature-icon","metadata":{"name":"ACF area icon","bindings":{"url":{"source":"stayora/room","args":{"key":"room_area_icon"}}}}} --><figure class="wp-block-image size-full stayora-room-card-feature-icon"><img alt=""/></figure><!-- /wp:image --><!-- wp:paragraph {"metadata":{"name":"ACF area","bindings":{"content":{"source":"stayora/room","args":{"key":"room_area"}}}},"className":"stayora-room-card-feature-value"} --><p class="stayora-room-card-feature-value"></p><!-- /wp:paragraph --></div><!-- /wp:group --><!-- wp:group {"metadata":{"name":"Room bed"},"className":"stayora-room-card-feature","layout":{"type":"default"}} --><div class="wp-block-group stayora-room-card-feature"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"stayora-room-card-feature-icon","metadata":{"name":"ACF bed icon","bindings":{"url":{"source":"stayora/room","args":{"key":"room_bed_icon"}}}}} --><figure class="wp-block-image size-full stayora-room-card-feature-icon"><img alt=""/></figure><!-- /wp:image --><!-- wp:paragraph {"metadata":{"name":"ACF bed","bindings":{"content":{"source":"stayora/room","args":{"key":"room_bed","format":"count"}}}},"className":"stayora-room-card-feature-value"} --><p class="stayora-room-card-feature-value"></p><!-- /wp:paragraph --></div><!-- /wp:group --><!-- wp:group {"metadata":{"name":"Room guests"},"className":"stayora-room-card-feature","layout":{"type":"default"}} --><div class="wp-block-group stayora-room-card-feature"><!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"stayora-room-card-feature-icon","metadata":{"name":"ACF guests icon","bindings":{"url":{"source":"stayora/room","args":{"key":"room_guests_icon"}}}}} --><figure class="wp-block-image size-full stayora-room-card-feature-icon"><img alt=""/></figure><!-- /wp:image --><!-- wp:paragraph {"metadata":{"name":"ACF guests","bindings":{"content":{"source":"stayora/room","args":{"key":"room_guests"}}}},"className":"stayora-room-card-feature-value"} --><p class="stayora-room-card-feature-value"></p><!-- /wp:paragraph --></div><!-- /wp:group --></div><!-- /wp:group --><!-- wp:group {"metadata":{"name":"Rate and room details"},"className":"stayora-room-card-actions","layout":{"type":"default"}} --><div class="wp-block-group stayora-room-card-actions"><!-- wp:paragraph {"metadata":{"name":"ACF price","bindings":{"content":{"source":"stayora/room","args":{"key":"room_price"}}}},"className":"stayora-room-card-price"} --><p class="stayora-room-card-price"></p><!-- /wp:paragraph --><!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button {"metadata":{"bindings":{"url":{"source":"stayora/room","args":{"key":"permalink"}}}}} --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="{{STAYORA_HOME_URL}}/rooms/">View Details</a></div><!-- /wp:button --></div><!-- /wp:buttons --></div><!-- /wp:group --></div><!-- /wp:group --></div><!-- /wp:group --></div><!-- /wp:group -->
BLOCKS;
	return $markup;
}

/** Native rooms Query Loop shared by Home and the Rooms archive. */
function stayora_pattern_rooms_query( $per_page, $query_id, $grid_class, $pagination = false ) {
	$query = array( 'perPage' => (int) $per_page, 'pages' => 0, 'offset' => 0, 'postType' => 'rooms', 'order' => 'asc', 'orderBy' => 'date', 'author' => '', 'search' => '', 'exclude' => array(), 'sticky' => '', 'inherit' => false );
	$markup = '<!-- wp:query ' . wp_json_encode( array( 'queryId' => (int) $query_id, 'query' => $query, 'metadata' => array( 'name' => 'Rooms Query Loop' ), 'className' => 'stayora-rooms-query' ) ) . ' --><div class="wp-block-query stayora-rooms-query">';
	$markup .= '<!-- wp:post-template ' . wp_json_encode( array( 'layout' => array( 'type' => 'grid', 'columnCount' => 3 ), 'className' => $grid_class ) ) . ' --><!-- wp:stayora/room-card /--><!-- /wp:post-template -->';
	if ( $pagination ) {
		$markup .= '<!-- wp:query-pagination {"showLabel":false,"paginationArrow":"chevron","layout":{"type":"flex","justifyContent":"center"},"className":"stayora-room-pagination"} --><!-- wp:query-pagination-previous {"label":"Previous"} /--><!-- wp:query-pagination-numbers /--><!-- wp:query-pagination-next {"label":"Next"} /--><!-- /wp:query-pagination -->';
	}
	$markup .= '<!-- wp:query-no-results --><!-- wp:paragraph --><p>New rooms are on the horizon. Please check back soon.</p><!-- /wp:paragraph --><!-- /wp:query-no-results --></div><!-- /wp:query -->';
	return $markup;
}
