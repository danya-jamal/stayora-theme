<?php
/** Editable event posts and the events section. */

defined( 'ABSPATH' ) || exit;

// Definitions are maintained in acf-json/post_type_stayora_event.json and
// acf-json/group_stayora_event.json, and edited through ACF's administration screens.
// ACF coerces its unset user-deletion setting to false; preserve WordPress's
// original nullable default for this migrated definition without re-registering it.
add_filter( 'acf/post_type/registration_args', function ( $args, $definition ) {
	if ( 'post_type_stayora_event' === ( $definition['key'] ?? '' ) &&
		array_key_exists( 'delete_with_user', $definition ) && null === $definition['delete_with_user'] ) {
		unset( $args['delete_with_user'] );
	}
	return $args;
}, 10, 2 );

/** Import a supplied design image into the Media Library so it can be replaced in the editor. */
function stayora_event_seed_image( $filename, $title ) {
	$path = get_theme_file_path( 'assets/images/figma/' . $filename );
	if ( ! file_exists( $path ) ) {
		return 0;
	}
	$upload = wp_upload_bits( $filename, null, file_get_contents( $path ) );
	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}
	$attachment_id = wp_insert_attachment( array(
		'post_mime_type' => wp_check_filetype( $filename )['type'],
		'post_title'     => $title,
		'post_status'    => 'inherit',
	), $upload['file'] );
	if ( is_wp_error( $attachment_id ) ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	wp_update_attachment_metadata( $attachment_id, wp_generate_attachment_metadata( $attachment_id, $upload['file'] ) );
	update_post_meta( $attachment_id, '_wp_attachment_image_alt', $title );
	return $attachment_id;
}


function stayora_render_event_rows( $attributes = array() ) {
	$attributes = shortcode_atts( array( 'home' => 0 ), $attributes, 'stayora_events' );
	$is_home = (bool) absint( $attributes['home'] );
	$events = new WP_Query( array( 'post_type' => 'event', 'post_status' => 'publish', 'posts_per_page' => $is_home ? 2 : -1, 'orderby' => 'date', 'order' => 'ASC', 'no_found_rows' => true ) );
	if ( ! $events->have_posts() ) {
		return '';
	}
	$output = '';
	$index = 0;
	while ( $events->have_posts() ) {
		$events->the_post();
		$post_id = get_the_ID();
		$gallery = stayora_get_event_gallery( $post_id );
		$schedule = function_exists( 'get_field' ) ? trim( (string) get_field( 'event_schedule', $post_id ) ) : '';
		$link = function_exists( 'get_field' ) ? get_field( 'event_cta_link', $post_id ) : null;
		$contact = get_page_by_path( 'contact' );
		$url = is_array( $link ) && ! empty( $link['url'] ) ? $link['url'] : ( $contact && 'publish' === $contact->post_status ? get_permalink( $contact ) : 'mailto:info@stayora.com' );
		$label = is_array( $link ) && ! empty( $link['title'] ) ? $link['title'] : __( 'Contact Us', 'stayora-theme' );
		$target = is_array( $link ) && ! empty( $link['target'] ) ? $link['target'] : '_self';
		$description = get_the_excerpt() ?: wp_strip_all_tags( get_the_content() );
		$detail_class = $is_home ? 'stayora-home-event-detail' : 'stayora-event-detail';
		$detail = '';
		if ( count( $gallery ) > 1 ) {
			$detail = '<div class="' . $detail_class . ' stayora-event-gallery swiper" aria-label="' . esc_attr( get_the_title() . ' ' . __( 'gallery', 'stayora-theme' ) ) . '"><div class="swiper-wrapper">';
			foreach ( $gallery as $image_id ) {
				$detail .= '<div class="swiper-slide">' . wp_get_attachment_image( $image_id, 'medium', false, array( 'loading' => 'lazy' ) ) . '</div>';
			}
			$detail .= '</div><div class="swiper-pagination"></div></div>';
		} elseif ( $gallery ) {
			$detail = '<figure class="' . $detail_class . '">' . wp_get_attachment_image( $gallery[0], 'medium', false, array( 'loading' => 'lazy' ) ) . '</figure>';
		}
		$featured = get_the_post_thumbnail( $post_id, 'large', array( 'loading' => 'lazy' ) );
		$media = '<figure class="' . ( $is_home ? 'stayora-home-event-photo' : 'stayora-event-photo' ) . '">' . $featured . '</figure>';
		$heading = $is_home ? 'h3' : 'h2';
		$copy = '<div class="' . ( $is_home ? 'stayora-home-event-copy' : 'stayora-event-copy' ) . '"><' . $heading . '>' . esc_html( get_the_title() ) . '</' . $heading . '>' . $detail . '<p>' . esc_html( $description ) . '</p>';
		$copy .= $schedule ? '<p class="stayora-event-schedule">' . esc_html( $schedule ) . '</p>' : '<div class="wp-block-buttons"><div class="wp-block-button is-style-' . ( $is_home ? 'stayora-text' : 'stayora-outline' ) . '"><a class="wp-block-button__link" href="' . esc_url( $url ) . '" target="' . esc_attr( $target ) . '"' . ( '_blank' === $target ? ' rel="noopener noreferrer"' : '' ) . '>' . esc_html( $label ) . '</a></div></div>';
		$copy .= '</div>';
		$row_class = $is_home ? 'stayora-home-event-row' : 'stayora-event-row';
		$output .= '<div class="' . $row_class . ' stayora-dynamic-event' . ( $index % 2 ? ' ' . $row_class . '-reverse' : '' ) . '">' . $media . $copy . '</div>';
		$index++;
	}
	wp_reset_postdata();
	return $output;
}

add_shortcode( 'stayora_events', 'stayora_render_event_rows' );

/** Existing pages already contain the static pattern; replace only its event rows on output. */
add_filter( 'render_block_core/group', function ( $html, $block ) {
	$class_name = $block['attrs']['className'] ?? '';
	$is_home = str_contains( $class_name, 'stayora-home-event-list' );
	if ( ! $is_home && ! str_contains( $class_name, 'stayora-events-list' ) ) {
		return $html;
	}
	if ( str_contains( $html, 'stayora-dynamic-event' ) ) {
		return $html;
	}
	$rows = stayora_render_event_rows( array( 'home' => $is_home ? 1 : 0 ) );
	if ( ! $rows ) {
		return $html;
	}
	$open_end = strpos( $html, '>' );
	$close = strrpos( $html, $is_home ? '</div>' : '</section>' );
	if ( false === $open_end || false === $close ) {
		return $html;
	}
	return substr( $html, 0, $open_end + 1 ) . $rows . substr( $html, $close );
}, 10, 2 );

/** Register the small server-data block used inside the core Events Query Loop. */
add_action( 'init', function () {
	register_block_type( get_theme_file_path( 'blocks/event-details' ) );
} );

/** Preserve chronological event ordering without an extra ordering field. */
add_action( 'pre_get_posts', function ( $query ) {
	if ( ! is_admin() && $query->is_main_query() && $query->is_post_type_archive( 'event' ) ) {
		$query->set( 'orderby', array( 'date' => 'ASC', 'ID' => 'ASC' ) );
		$query->set( 'posts_per_page', 12 );
	}
} );

function stayora_is_event_gallery( $block ) {
	return 'core/gallery' === $block['blockName']
		&& in_array( 'stayora-editable-event-gallery', explode( ' ', $block['attrs']['className'] ?? '' ), true );
}

function stayora_get_event_gallery( $post_id ) {
	$ids = array();
	foreach ( parse_blocks( get_post_field( 'post_content', $post_id ) ) as $block ) {
		if ( ! stayora_is_event_gallery( $block ) ) {
			continue;
		}
		foreach ( $block['innerBlocks'] as $image ) {
			if ( 'core/image' === $image['blockName'] && ! empty( $image['attrs']['id'] ) ) {
				$ids[] = absint( $image['attrs']['id'] );
			}
		}
	}
	return $ids;
}

add_filter( 'acf/prepare_field/name=event_gallery', '__return_false' );

function stayora_get_event_contact( $post_id ) {
	$link = get_post_meta( $post_id, 'event_cta_link', true );
	$contact = get_page_by_path( 'contact' );
	return array(
		'url' => is_array( $link ) && ! empty( $link['url'] ) ? $link['url'] : ( $contact && 'publish' === $contact->post_status ? get_permalink( $contact ) : 'mailto:info@stayora.com' ),
		'title' => is_array( $link ) && ! empty( $link['title'] ) ? $link['title'] : __( 'Contact Us', 'stayora-theme' ),
		'target' => is_array( $link ) && '_blank' === ( $link['target'] ?? '' ) ? '_blank' : '_self',
	);
}

add_filter( 'manage_event_posts_columns', function ( $columns ) {
	$columns['event_featured_image'] = __( 'Event photo', 'stayora-theme' );
	return $columns;
} );
add_action( 'manage_event_posts_custom_column', function ( $column, $post_id ) {
	if ( 'event_featured_image' === $column ) {
		echo get_the_post_thumbnail( $post_id, array( 100, 60 ) );
	}
}, 10, 2 );
