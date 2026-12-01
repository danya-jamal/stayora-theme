<?php
/** Dynamic services content and ACF fields. */

defined( 'ABSPATH' ) || exit;

add_filter( 'upload_mimes', function ( $mimes ) {
	if ( current_user_can( 'manage_options' ) ) {
		$mimes['svg'] = 'image/svg+xml';
	}
	return $mimes;
} );

/** Seed the services already represented by the approved design. */
add_action( 'init', function () {
	if ( get_option( 'stayora_services_seeded' ) ) {
		return;
	}

	$services = array(
		array( 'Oceanfront Spa & Wellness', 'Featuring seaweed wraps, hot stone massages, and our signature “Ocean Glow” facial.', 'imgBedNearSwimmingPoolBeach1.png', 'services-spa.svg', 'Spa terrace beside turquoise water' ),
		array( 'Bespoke In-Suite & Private Dining', 'Savor ocean-to-table cuisine prepared by private chefs, served on your suite’s balcony or in a secluded candlelit beach cabana.', 'services-dining.png', 'services-dining-icon.svg', 'Private dining terrace overlooking the coast' ),
		array( 'Yachting & Coastal Excursions', 'Set sail on private boat charters to explore hidden coves, sunset cruises, or guided deep-sea snorkeling tours.', 'services-yachting.png', 'services-yachting-icon.svg', 'Yacht on a blue coastal bay' ),
		array( 'Personal Concierge & Butler Service', 'Enjoy 24/7 dedicated assistance—from itinerary planning and airport transfers to personalized suite setups.', 'services-concierge.png', 'services-concierge-icon.svg', 'Concierge arranging a seaside dining table' ),
		array( 'Private Fitness & Beachfront Yoga', 'Greet the morning with guided outdoor yoga sessions, personal training on the sand, or private sound bath meditation.', 'services-yoga.png', 'services-yoga-icon.svg', 'Light-filled wellness room with ocean view' ),
		array( 'Private Events & Celebrations', 'Celebrate intimate weddings, milestone anniversaries, or private gatherings with bespoke event design and catering.', 'services-celebrations.png', 'services-celebrations-icon.svg', 'Celebration table set beside the water' ),
	);

	if ( get_posts( array( 'post_type' => 'stayora_service', 'post_status' => 'any', 'numberposts' => 1 ) ) ) {
		update_option( 'stayora_services_seeded', 1, false );
		return;
	}

	foreach ( $services as $index => $service ) {
		$post_id = wp_insert_post( array(
			'post_type'    => 'stayora_service',
			'post_status'  => 'publish',
			'post_title'   => $service[0],
			'post_content' => '<!-- wp:paragraph --><p>' . esc_html( $service[1] ) . '</p><!-- /wp:paragraph -->',
			'post_excerpt' => $service[1],
			'menu_order'   => $index,
		) );
		if ( is_wp_error( $post_id ) ) {
			continue;
		}
		update_post_meta( $post_id, 'service_image_alt', $service[4] );
		update_post_meta( $post_id, '_stayora_service_image_asset', $service[2] );
		update_post_meta( $post_id, '_stayora_service_icon_asset', $service[3] );
	}

	update_option( 'stayora_services_seeded', 1, false );
}, 20 );

/** Move existing ACF descriptions into editable native paragraph blocks once. */
add_action( 'init', function () {
	if ( get_option( 'stayora_service_descriptions_in_blocks_v1' ) || ! post_type_exists( 'stayora_service' ) ) {
		return;
	}

	$services = get_posts( array(
		'post_type'      => 'stayora_service',
		'post_status'    => 'any',
		'posts_per_page' => -1,
	) );
	foreach ( $services as $service ) {
		if ( trim( $service->post_content ) ) {
			continue;
		}
		$description = get_post_meta( $service->ID, 'service_description', true ) ?: $service->post_excerpt;
		if ( ! $description ) {
			continue;
		}
		wp_update_post( array(
			'ID'           => $service->ID,
			'post_content' => '<!-- wp:paragraph --><p>' . esc_html( $description ) . '</p><!-- /wp:paragraph -->',
		) );
	}

	update_option( 'stayora_service_descriptions_in_blocks_v1', 1, false );
}, 25 );

/** Move the initial ACF images into WordPress's native Featured Image field. */
add_action( 'init', function () {
	if ( get_option( 'stayora_service_featured_images_v1' ) || ! post_type_exists( 'stayora_service' ) ) {
		return;
	}

	$services = get_posts( array(
		'post_type'      => 'stayora_service',
		'post_status'    => 'any',
		'posts_per_page' => -1,
	) );
	if ( ! $services ) {
		return;
	}

	foreach ( $services as $service ) {
		$image_id = absint( get_post_meta( $service->ID, 'service_image', true ) );
		if ( $image_id && ! has_post_thumbnail( $service->ID ) ) {
			set_post_thumbnail( $service->ID, $image_id );
		}
	}

	update_option( 'stayora_service_featured_images_v1', 1, false );
}, 30 );

function stayora_service_icon_html( $post_id ) {
	$attachment_id = function_exists( 'get_field' ) ? absint( get_field( 'service_icon', $post_id, false ) ) : 0;
	if ( $attachment_id ) {
		return sprintf( '<img src="%1$s" alt="" />', esc_url( wp_get_attachment_url( $attachment_id ) ) );
	}

	$asset = sanitize_file_name( get_post_meta( $post_id, '_stayora_service_icon_asset', true ) );
	if ( ! $asset ) {
		return '';
	}

	return sprintf( '<img src="%1$s" alt="" />', esc_url( get_theme_file_uri( 'assets/images/figma/' . $asset ) ) );
}

function stayora_render_services( $attributes = array() ) {
	$attributes = shortcode_atts( array( 'limit' => -1, 'home' => 0 ), $attributes, 'stayora_services' );
	$is_home    = (bool) absint( $attributes['home'] );
	$args = array(
		'post_type'      => 'stayora_service',
		'post_status'    => 'publish',
		'posts_per_page' => $is_home ? -1 : intval( $attributes['limit'] ),
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'ASC' ),
		'no_found_rows'  => true,
	);

	$query = new WP_Query( $args );
	if ( ! $query->have_posts() ) {
		return '';
	}

	$output = $is_home ? '<div class="stayora-service-carousel" data-stayora-service-carousel aria-roledescription="carousel"><div class="stayora-service-carousel__track" aria-live="polite">' : '';
	$index  = 0;
	while ( $query->have_posts() ) {
		$query->the_post();
		$post_id     = get_the_ID();
		$alt         = get_post_meta( $post_id, 'service_image_alt', true );
		$image_id    = get_post_thumbnail_id( $post_id );
		$image_url   = $image_id ? wp_get_attachment_image_url( $image_id, 'full' ) : '';
		$image_meta  = $image_id ? wp_get_attachment_metadata( $image_id ) : array();
		$icon_id     = function_exists( 'get_field' ) ? absint( get_field( 'service_icon', $post_id, false ) ) : 0;
		$icon_url    = $icon_id ? wp_get_attachment_url( $icon_id ) : '';
		if ( ! $icon_url ) {
			$icon_asset = sanitize_file_name( get_post_meta( $post_id, '_stayora_service_icon_asset', true ) );
			$icon_url   = $icon_asset ? get_theme_file_uri( 'assets/images/figma/' . $icon_asset ) : '';
		}

		if ( $is_home ) {
			$unique_id = 'stayora-service-' . $post_id;
			$row_attrs = wp_json_encode( array(
				'uniqueID'         => $unique_id,
				'columns'          => 2,
				'colLayout'        => 'equal',
				'columnGutter'     => 'custom',
				'customGutter'     => array( 64, 32, 24 ),
				'gutterType'       => 'px',
				'verticalAlignment'=> 'middle',
				'maxWidth'         => 1200,
				'className'        => 'stayora-home-service-feature stayora-dynamic-service',
			) );
			$image_attrs = wp_json_encode( array(
				'id'       => $image_id,
				'url'      => $image_url,
				'alt'      => $alt,
				'uniqueID' => $unique_id . '-image',
				'className'=> 'stayora-service-photo',
			) );
			$heading_attrs = wp_json_encode( array(
				'uniqueID' => $unique_id . '-heading',
				'level'    => 3,
				'content'  => get_the_title(),
				'className'=> 'stayora-service-title',
			) );
			$width  = isset( $image_meta['width'] ) ? absint( $image_meta['width'] ) : 590;
			$height = isset( $image_meta['height'] ) ? absint( $image_meta['height'] ) : 579;
			$content = trim( get_the_content() );
			if ( ! $content ) {
				$content = '<!-- wp:paragraph --><p>' . esc_html( get_the_excerpt() ) . '</p><!-- /wp:paragraph -->';
			}

			$blocks  = '<!-- wp:kadence/rowlayout ' . $row_attrs . ' -->';
			$blocks .= '<div class="wp-block-kadence-rowlayout stayora-home-service-feature stayora-dynamic-service"><div class="kt-row-column-wrap kt-has-2-columns kt-row-layout-equal kt-tab-layout-inherit kt-mobile-layout-row kt-row-valign-middle">';
			$blocks .= '<!-- wp:kadence/column {"id":1,"uniqueID":"' . esc_attr( $unique_id ) . '-media","className":"stayora-service-media-column"} -->';
			$blocks .= '<div class="wp-block-kadence-column stayora-service-media-column"><div class="kt-inside-inner-col">';
			$blocks .= '<!-- wp:kadence/image ' . $image_attrs . ' --><figure class="wp-block-kadence-image stayora-service-photo"><img src="' . esc_url( $image_url ) . '" alt="' . esc_attr( $alt ) . '" class="kb-img wp-image-' . absint( $image_id ) . '" width="' . $width . '" height="' . $height . '"/></figure><!-- /wp:kadence/image -->';
			$blocks .= '</div></div><!-- /wp:kadence/column -->';
			$blocks .= '<!-- wp:kadence/column {"id":2,"uniqueID":"' . esc_attr( $unique_id ) . '-content","className":"stayora-home-service-copy"} -->';
			$blocks .= '<div class="wp-block-kadence-column stayora-home-service-copy"><div class="kt-inside-inner-col">';
			if ( $icon_url ) {
				$blocks .= '<!-- wp:kadence/image {"url":"' . esc_url( $icon_url ) . '","alt":"","uniqueID":"' . esc_attr( $unique_id ) . '-icon","className":"stayora-home-service-icon"} --><figure class="wp-block-kadence-image stayora-home-service-icon"><img src="' . esc_url( $icon_url ) . '" alt="" class="kb-img"/></figure><!-- /wp:kadence/image -->';
			}
			$blocks .= '<!-- wp:kadence/advancedheading ' . $heading_attrs . ' --><h3 class="kt-adv-heading stayora-service-title" data-kb-block="kb-adv-heading-' . esc_attr( $unique_id ) . '-heading">' . esc_html( get_the_title() ) . '</h3><!-- /wp:kadence/advancedheading -->';
			$blocks .= $content;
			$blocks .= '</div></div><!-- /wp:kadence/column -->';
			$blocks .= '</div></div><!-- /wp:kadence/rowlayout -->';

			$output .= '<div class="stayora-service-carousel__slide' . ( 0 === $index ? ' is-active' : '' ) . '" data-service-slide aria-hidden="' . ( 0 === $index ? 'false' : 'true' ) . '">' . do_blocks( $blocks ) . '</div>';
		} else {
			$description = trim( wp_strip_all_tags( do_blocks( get_the_content() ) ) ) ?: get_the_excerpt();
			$image       = get_the_post_thumbnail( $post_id, 'full', array( 'alt' => $alt ) );
			$icon        = stayora_service_icon_html( $post_id );
			$row_class = 'stayora-service-row stayora-dynamic-service' . ( $index % 2 ? ' stayora-service-row-reverse' : '' );
			$output .= '<div class="wp-block-group ' . esc_attr( $row_class ) . '"><figure class="wp-block-image stayora-service-photo">' . $image . '</figure><div class="wp-block-group stayora-service-copy"><figure class="wp-block-image stayora-service-icon">' . $icon . '</figure><div class="stayora-service-headings"><h2 class="wp-block-heading">' . esc_html( get_the_title() ) . '</h2><p>' . esc_html( $description ) . '</p></div></div></div>';
		}
		$index++;
	}
	wp_reset_postdata();
	if ( $is_home ) {
		$output .= '</div><div class="stayora-service-carousel__controls"><button type="button" class="stayora-service-carousel__arrow stayora-service-carousel__arrow--previous" data-service-previous aria-label="' . esc_attr__( 'Previous service', 'stayora-theme' ) . '"><span aria-hidden="true"></span></button><button type="button" class="stayora-service-carousel__arrow stayora-service-carousel__arrow--next" data-service-next aria-label="' . esc_attr__( 'Next service', 'stayora-theme' ) . '"><span aria-hidden="true"></span></button></div></div>';
	}

	return $output;
}

add_shortcode( 'stayora_services', 'stayora_render_services' );

/** Keep existing inserted patterns dynamic without changing unrelated page blocks. */
add_filter( 'render_block_core/group', function ( $html, $block ) {
	$class_name = $block['attrs']['className'] ?? '';
	// Skip groups that already render services, or that hold the [stayora_services] shortcode
	// (shortcodes run after blocks, so the filter would otherwise add a second copy).
	if ( false !== strpos( $html, 'stayora-dynamic-service' ) || false !== strpos( $html, '[stayora_services' ) ) {
		return $html;
	}

	$dynamic = '';
	if ( false !== strpos( $class_name, 'stayora-home-services' ) ) {
		$dynamic = stayora_render_services( array( 'limit' => 1, 'home' => 1 ) );
	} elseif ( false !== strpos( $class_name, 'stayora-services-list' ) ) {
		$dynamic = stayora_render_services();
	}
	if ( ! $dynamic ) {
		return $html;
	}

	$closing_tag = str_ends_with( rtrim( $html ), '</section>' ) ? '</section>' : '</div>';
	$position    = strrpos( $html, $closing_tag );
	if ( false === $position ) {
		return $html;
	}

	return substr_replace( $html, $dynamic, $position, 0 );
}, 10, 2 );

/** Let the native Services Query Loop request the existing manual order in the editor. */
add_filter( 'rest_stayora_service_collection_params', function ( $params ) {
 if ( isset( $params['orderby']['enum'] ) && ! in_array( 'menu_order', $params['orderby']['enum'], true ) ) {
  $params['orderby']['enum'][] = 'menu_order';
 }
 return $params;
} );
