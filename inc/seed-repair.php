<?php
/**
 * One-time repairs for sites seeded before every image was part of the seed.
 *
 * Runs only on sites the starter seeder has completed (never on the original local site),
 * only for an administrator page load (so SVG uploads and unfiltered block markup are allowed),
 * and only once per repair version.
 */

defined( 'ABSPATH' ) || exit;

const STAYORA_REPAIR_VERSION = '4';

/** The local Contact page layout, with the theme's icons and the given Contact Form 7 shortcode. */
function stayora_seed_contact_content( $form_shortcode ) {
	$icon = static fn( $path ) => esc_url( get_theme_file_uri( $path ) );
	$card = static function ( $name, $src, $heading, $text ) {
		return '<!-- wp:group {"metadata":{"name":"' . $name . '"},"className":"stayora-contact-card","layout":{"type":"default"}} -->'
			. '<div class="wp-block-group stayora-contact-card"><!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->'
			. '<figure class="wp-block-image size-full"><img src="' . $src . '" alt=""/></figure><!-- /wp:image -->'
			. '<!-- wp:heading --><h2 class="wp-block-heading">' . esc_html( $heading ) . '</h2><!-- /wp:heading -->'
			. '<!-- wp:paragraph --><p>' . esc_html( $text ) . '</p><!-- /wp:paragraph --></div><!-- /wp:group -->';
	};
	$form = $form_shortcode ? '<!-- wp:shortcode -->' . "\n" . $form_shortcode . "\n" . '<!-- /wp:shortcode -->' : '';
	return '<!-- wp:group {"metadata":{"name":"Contact introduction"},"className":"stayora-contact-hero","layout":{"type":"default"}} -->'
		. '<div class="wp-block-group stayora-contact-hero"><!-- wp:paragraph {"className":"stayora-eyebrow"} --><p class="stayora-eyebrow">Contact Us</p><!-- /wp:paragraph -->'
		. '<!-- wp:heading {"level":1} --><h1 class="wp-block-heading">Get In Touch</h1><!-- /wp:heading -->'
		. '<!-- wp:paragraph --><p>Whether you have a question about your upcoming stay, wish to book a private event, or simply want to say hello, we are here to assist you.</p><!-- /wp:paragraph --></div><!-- /wp:group -->'
		. "\n\n"
		. '<!-- wp:group {"metadata":{"name":"Contact form and information"},"className":"stayora-contact-section","layout":{"type":"default"}} -->'
		. '<div class="wp-block-group stayora-contact-section"><!-- wp:group {"metadata":{"name":"Contact layout"},"className":"stayora-contact-layout","layout":{"type":"default"}} -->'
		. '<div class="wp-block-group stayora-contact-layout"><!-- wp:group {"metadata":{"name":"Send an enquiry"},"className":"stayora-contact-form","layout":{"type":"default"}} -->'
		. '<div class="wp-block-group stayora-contact-form">' . $form . '</div><!-- /wp:group -->'
		. '<!-- wp:group {"metadata":{"name":"Contact information"},"className":"stayora-contact-cards","layout":{"type":"default"}} -->'
		. '<div class="wp-block-group stayora-contact-cards">'
		. $card( 'Get In Touch', $icon( 'assets/images/contact/phone.svg' ), 'Get In Touch', '21400 Pacific Sunset Blvd, Malibu, CA 90265' )
		. $card( 'Email Us', $icon( 'assets/images/figma/imgCarbonEmail.svg' ), 'Email Us', 'anfo@styora.com' )
		. $card( 'Our Location', $icon( 'assets/images/figma/imgClarityMapMarkerLine.svg' ), 'Our Location', 'Shatt Road, next to Radisson Blu Hotel, Tripoli - Libya' )
		. '</div><!-- /wp:group --></div><!-- /wp:group --></div><!-- /wp:group -->'
		. "\n\n"
		. '<!-- wp:group {"metadata":{"name":"Interactive location map"},"className":"stayora-contact-map","layout":{"type":"default"}} -->'
		. '<div class="wp-block-group stayora-contact-map"><!-- wp:stayora/location-map {"locationName":"Stayora","latitude":32.8955,"longitude":13.1995,"mapHeight":441,"buttonText":"Open in Google Maps"} -->'
		. '<div class="wp-block-stayora-location-map"><div class="stayora-leaflet-map" style="height:441px" data-latitude="32.8955" data-longitude="13.1995" data-location-name="Stayora" data-button-text="Open in Google Maps" role="region" aria-label="Stayora location map"></div>'
		. '<a class="stayora-map-fallback" href="https://www.google.com/maps/search/?api=1&#038;query=32.8955%2C13.1995" target="_blank" rel="noopener noreferrer">Stayora — Open in Google Maps</a></div><!-- /wp:stayora/location-map --></div><!-- /wp:group -->';
}

/** Create the local "Stayora Contact" form once and return its shortcode. */
function stayora_seed_contact_form_shortcode() {
	if ( ! class_exists( 'WPCF7_ContactForm' ) ) { return ''; }
	$existing = get_posts( array( 'post_type' => 'wpcf7_contact_form', 'title' => 'Stayora Contact', 'posts_per_page' => 1, 'fields' => 'ids' ) );
	if ( $existing ) {
		$id = (int) $existing[0];
	} else {
		$form = WPCF7_ContactForm::get_template( array( 'title' => 'Stayora Contact' ) );
		$mail = array_merge( (array) $form->prop( 'mail' ), array(
			'subject' => 'Stayora contact enquiry from [first-name] [last-name]',
			'sender' => 'Stayora <wordpress@stayora.com>',
			'body' => "From: [first-name] [last-name]\nEmail: [your-email]\nPhone: [your-phone]\n\n[your-message]",
			'recipient' => 'info@stayora.com',
			'additional_headers' => 'Reply-To: [your-email]',
		) );
		$form->set_properties( array(
			'form' => "<p><label>First Name [text* first-name autocomplete:given-name]</label></p>\n<p><label>Last Name [text* last-name autocomplete:family-name]</label></p>\n<p><label>Email [email* your-email autocomplete:email]</label></p>\n<p><label>Phone Number [tel your-phone autocomplete:tel]</label></p>\n<p><label>Message [textarea* your-message]</label></p><p>[submit \"Submit\"]</p>",
			'mail' => $mail,
		) );
		$id = (int) $form->save();
	}
	return $id ? sprintf( '[contact-form-7 id="%d" title="Stayora Contact"]', $id ) : '';
}

/** Three-image "Our story" columns, as on the local About page. */
function stayora_seed_about_story_columns() {
	$images = array(
		array( 'assets/images/figma/Rectangle-91.png', '' ),
		array( 'assets/images/figma/about-roots-2.png', 'Quiet beach framed by coastal trees' ),
		array( 'assets/images/figma/about-roots-4.png', 'Beachfront cabana shaded by palms' ),
	);
	$markup = '';
	foreach ( $images as $index => $image ) {
		$id = stayora_seed_attachment( $image[0], $image[1] );
		if ( ! $id ) { return ''; }
		$markup .= '<!-- wp:group {"metadata":{"name":"Coastal images column ' . ( $index + 1 ) . '"},"className":"stayora-about-column","layout":{"type":"default"}} -->'
			. '<div class="wp-block-group stayora-about-column"><!-- wp:image {"id":' . $id . ',"sizeSlug":"full","linkDestination":"none"} -->'
			. '<figure class="wp-block-image size-full"><img src="' . esc_url( wp_get_attachment_image_url( $id, 'full' ) ) . '" alt="' . esc_attr( $image[1] ) . '" class="wp-image-' . $id . '"/></figure>'
			. '<!-- /wp:image --></div><!-- /wp:group -->';
	}
	return $markup;
}

function stayora_repair_services() {
	foreach ( get_posts( array( 'post_type' => 'stayora_service', 'post_status' => 'any', 'posts_per_page' => -1 ) ) as $service ) {
		if ( ! has_post_thumbnail( $service->ID ) ) {
			$asset = sanitize_file_name( get_post_meta( $service->ID, '_stayora_service_image_asset', true ) );
			$image = $asset ? stayora_seed_attachment( 'assets/images/figma/' . $asset, (string) get_post_meta( $service->ID, 'service_image_alt', true ) ) : 0;
			if ( $image ) { set_post_thumbnail( $service->ID, $image ); }
		}
		if ( ! absint( get_post_meta( $service->ID, 'service_icon', true ) ) ) {
			$asset = sanitize_file_name( get_post_meta( $service->ID, '_stayora_service_icon_asset', true ) );
			$icon = $asset ? stayora_seed_attachment( 'assets/images/figma/' . $asset ) : 0;
			if ( $icon ) { update_post_meta( $service->ID, 'service_icon', $icon ); }
		}
	}
}

function stayora_repair_room_icons() {
	$icons = array(
		'room_area_icon' => stayora_seed_attachment( 'assets/images/figma/room-area.svg' ),
		'room_bed_icon' => stayora_seed_attachment( 'assets/images/figma/room-bed.svg' ),
		'room_guests_icon' => stayora_seed_attachment( 'assets/images/figma/room-guests.svg' ),
	);
	foreach ( get_posts( array( 'post_type' => 'rooms', 'post_status' => 'any', 'posts_per_page' => -1 ) ) as $room ) {
		foreach ( $icons as $key => $id ) {
			if ( $id && ! absint( get_post_meta( $room->ID, $key, true ) ) ) { update_post_meta( $room->ID, $key, $id ); }
		}
	}
}

/** Give the Home coastal gallery its five local images and move it below the welcome section. */
function stayora_repair_home() {
	$home = get_page_by_path( 'home', OBJECT, 'page' );
	if ( ! $home ) { return; }
	$images = array_values( array_filter( array_map( static fn( $image ) => stayora_seed_kadence_image( $image[0], $image[1] ), array(
		array( 'assets/images/figma/imgRectangle70.webp', 'Stayora coastal view' ),
		array( 'assets/images/figma/imgRectangle71.webp', 'Relaxing beside the sea' ),
		array( 'assets/images/figma/imgRectangle73.webp', 'Stayora guest experience' ),
		array( 'assets/images/figma/imgRectangle75.png', 'Stayora seaside moment' ),
		array( 'assets/images/figma/imgRectangle74.png', 'Seaside architecture' ),
	) ) ) );
	$set_gallery = static function ( $blocks ) use ( &$set_gallery, $images ) {
		foreach ( $blocks as &$block ) {
			if ( 'kadence/advancedgallery' === ( $block['blockName'] ?? '' ) && 'stayora-coastal-gallery' === ( $block['attrs']['uniqueID'] ?? '' ) && $images ) {
				$block['attrs']['ids'] = array_column( $images, 'id' );
				$block['attrs']['imagesDynamic'] = $images;
			}
			if ( ! empty( $block['innerBlocks'] ) ) { $block['innerBlocks'] = $set_gallery( $block['innerBlocks'] ); }
		}
		unset( $block );
		return $blocks;
	};
	$blocks = $set_gallery( parse_blocks( $home->post_content ) );
	$sections = array_values( array_filter( $blocks, static fn( $block ) => ! empty( $block['blockName'] ) ) );
	$gallery_index = $welcome_index = null;
	foreach ( $sections as $index => $section ) {
		$html = serialize_block( $section );
		if ( null === $gallery_index && false !== strpos( $html, 'stayora-coastal-gallery' ) ) { $gallery_index = $index; }
		if ( null === $welcome_index && false !== strpos( $html, 'A Refined Sanctuary Shaped by the Sea' ) ) { $welcome_index = $index; }
	}
	if ( null !== $gallery_index && null !== $welcome_index && $gallery_index !== $welcome_index + 1 && $gallery_index !== $welcome_index ) {
		$gallery = array_splice( $sections, $gallery_index, 1 );
		$target = $gallery_index < $welcome_index ? $welcome_index : $welcome_index + 1;
		array_splice( $sections, $target, 0, $gallery );
	}
	$content = implode( "\n\n", array_map( 'serialize_block', $sections ) );
	if ( $content !== $home->post_content ) {
		wp_update_post( wp_slash( array( 'ID' => $home->ID, 'post_content' => $content ) ) );
	}
}

/** Replace a stored pattern reference with the pattern's own block markup. */
function stayora_repair_expand_pattern( $content, $slug ) {
	$pattern = WP_Block_Patterns_Registry::get_instance()->get_registered( $slug );
	if ( ! $pattern || empty( $pattern['content'] ) ) { return $content; }
	return preg_replace_callback( '/<!-- wp:pattern \{"slug":"' . preg_quote( $slug, '/' ) . '"\} \/-->/', static fn() => $pattern['content'], $content );
}

function stayora_repair_about_story() {
	$about = get_page_by_path( 'about', OBJECT, 'page' );
	if ( ! $about ) { return true; }
	$content = stayora_repair_expand_pattern( $about->post_content, 'stayora-theme/about-story' );
	$empty_gallery = '/(<div class="wp-block-group stayora-about-gallery">)\s*(<\/div>)/';
	if ( preg_match( $empty_gallery, $content ) ) {
		if ( ! is_readable( get_theme_file_path( 'assets/images/figma/Rectangle-91.png' ) ) ) { return false; }
		$columns = stayora_seed_about_story_columns();
		if ( ! $columns ) { return false; }
		$content = preg_replace_callback( $empty_gallery, static fn( $m ) => $m[1] . $columns . $m[2], $content, 1 );
	}
	if ( $content !== $about->post_content ) {
		wp_update_post( wp_slash( array( 'ID' => $about->ID, 'post_content' => $content ) ) );
	}
	return true;
}

function stayora_repair_contact() {
	$contact = get_page_by_path( 'contact', OBJECT, 'page' );
	// Done once the page holds the local layout (its form column); otherwise replace the starter content.
	if ( ! $contact || false !== strpos( $contact->post_content, 'stayora-contact-form' ) ) { return true; }
	wp_update_post( wp_slash( array( 'ID' => $contact->ID, 'post_content' => stayora_seed_contact_content( stayora_seed_contact_form_shortcode() ) ) ) );
	return true;
}

/** Replace the Home shortcodes with the editable blocks the original Home page uses. */
function stayora_repair_home_blocks() {
	$home = get_page_by_path( 'home', OBJECT, 'page' );
	if ( ! $home ) { return true; }
	$content = preg_replace_callback( '/<!-- wp:shortcode -->\s*\[stayora_services[^\]]*\]\s*<!-- \/wp:shortcode -->/', static fn() => stayora_pattern_home_service_placeholder(), $home->post_content );
	$content = preg_replace_callback( '/<!-- wp:shortcode -->\s*\[stayora_events[^\]]*\]\s*<!-- \/wp:shortcode -->/', static fn() => stayora_pattern_home_event_placeholders(), $content );
	if ( $content && $content !== $home->post_content ) {
		wp_update_post( wp_slash( array( 'ID' => $home->ID, 'post_content' => $content ) ) );
	}
	return true;
}

add_action( 'init', static function () {
	if ( STAYORA_REPAIR_VERSION === get_option( 'stayora_repair_version' ) ) { return; }
	if ( STAYORA_SEED_VERSION !== get_option( 'stayora_seed_version' ) || ! current_user_can( 'manage_options' ) ) { return; }
	if ( ! stayora_seed_lock() ) { return; }
	if ( function_exists( 'set_time_limit' ) ) { @set_time_limit( 300 ); }
	// One step per page load: hosts stop long requests, and image imports are slow.
	$steps = array(
		'services' => 'stayora_repair_services',
		'rooms' => 'stayora_repair_room_icons',
		'home' => 'stayora_repair_home',
		'home_blocks' => 'stayora_repair_home_blocks',
		'about' => 'stayora_repair_about_story',
		'contact' => 'stayora_repair_contact',
	);
	$done = (array) get_option( 'stayora_repair_steps_v' . STAYORA_REPAIR_VERSION, array() );
	foreach ( $steps as $key => $callback ) {
		if ( in_array( $key, $done, true ) ) { continue; }
		if ( false === call_user_func( $callback ) ) { continue; }
		$done[] = $key;
		update_option( 'stayora_repair_steps_v' . STAYORA_REPAIR_VERSION, $done, false );
		break;
	}
	if ( ! array_diff( array_keys( $steps ), $done ) ) { update_option( 'stayora_repair_version', STAYORA_REPAIR_VERSION, false ); }
	delete_option( 'stayora_seed_lock' );
}, 102 );
