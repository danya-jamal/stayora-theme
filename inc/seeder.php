<?php
/** Seed editable starter content once after theme activation. */

defined( 'ABSPATH' ) || exit;

const STAYORA_SEED_VERSION = '1';

add_action( 'after_switch_theme', static function () {
	if ( STAYORA_SEED_VERSION !== get_option( 'stayora_seed_version' ) ) {
		update_option( 'stayora_seed_pending', STAYORA_SEED_VERSION, false );
	}
} );

function stayora_seed_pattern_content( $slugs ) {
	$registry = WP_Block_Patterns_Registry::get_instance();
	$content = implode( "\n\n", array_map( static function ( $slug ) use ( $registry ) {
		$pattern = $registry->get_registered( 'stayora-theme/' . sanitize_key( $slug ) );
		return $pattern['content'] ?? '<!-- wp:pattern {"slug":"stayora-theme/' . sanitize_key( $slug ) . '"} /-->';
	}, $slugs ) );
	return stayora_seed_hydrate_kadence_content( $content );
}

function stayora_seed_page( $slug, $title, $patterns, $template = '' ) {
	$page = get_page_by_path( $slug, OBJECT, 'page' );
	if ( $page ) {
		$page_id = $page->ID;
	} else {
		$page_id = wp_insert_post( wp_slash( array(
			'post_type' => 'page', 'post_status' => 'publish', 'post_name' => $slug,
			'post_title' => $title, 'post_content' => stayora_seed_pattern_content( $patterns ),
		) ), true );
	}
	if ( ! is_wp_error( $page_id ) && $template ) {
		update_post_meta( $page_id, '_wp_page_template', $template );
	}
	return $page_id;
}

function stayora_seed_attachment( $relative_path, $alt = '' ) {
	$existing = get_posts( array(
		'post_type' => 'attachment', 'post_status' => 'inherit', 'posts_per_page' => 1,
		'meta_key' => '_stayora_seed_asset', 'meta_value' => $relative_path, 'fields' => 'ids',
	) );
	if ( $existing ) { return (int) $existing[0]; }
	$path = get_theme_file_path( $relative_path );
	if ( ! is_readable( $path ) ) { return 0; }
	$upload = wp_upload_bits( wp_basename( $path ), null, file_get_contents( $path ) );
	if ( ! empty( $upload['error'] ) ) { return 0; }
	$filetype = wp_check_filetype( $upload['file'] );
	$id = wp_insert_attachment( array(
		'post_mime_type' => $filetype['type'], 'post_title' => sanitize_text_field( pathinfo( $path, PATHINFO_FILENAME ) ),
		'post_status' => 'inherit',
	), $upload['file'] );
	if ( ! $id || is_wp_error( $id ) ) { return 0; }
	require_once ABSPATH . 'wp-admin/includes/image.php';
	update_post_meta( $id, '_wp_attachment_metadata', wp_generate_attachment_metadata( $id, $upload['file'] ) );
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	update_post_meta( $id, '_stayora_seed_asset', $relative_path );
	return $id;
}

function stayora_seed_kadence_image( $relative_path, $alt = '' ) {
	$id = stayora_seed_attachment( $relative_path, $alt );
	if ( ! $id ) { return array(); }
	$full = wp_get_attachment_image_src( $id, 'full' );
	$thumb = wp_get_attachment_image_src( $id, 'large' );
	if ( ! $full ) { return array(); }
	return array(
		'id' => $id,
		'link' => get_attachment_link( $id ),
		'alt' => $alt,
		'url' => $full[0],
		'fullUrl' => $full[0],
		'lightUrl' => $full[0],
		'thumbUrl' => $thumb ? $thumb[0] : $full[0],
		'width' => (int) $full[1],
		'height' => (int) $full[2],
	);
}

function stayora_seed_hydrate_kadence_blocks( $blocks, $galleries ) {
	foreach ( $blocks as &$block ) {
		if ( 'kadence/advancedgallery' === ( $block['blockName'] ?? '' ) ) {
			$unique_id = $block['attrs']['uniqueID'] ?? '';
			if ( isset( $galleries[ $unique_id ] ) ) {
				$images = array_values( array_filter( array_map( static function ( $image ) {
					return stayora_seed_kadence_image( $image[0], $image[1] ?? '' );
				}, $galleries[ $unique_id ] ) ) );
				$block['attrs']['ids'] = array_column( $images, 'id' );
				$block['attrs']['imagesDynamic'] = $images;
			}
		}
		if ( ! empty( $block['innerBlocks'] ) ) {
			$block['innerBlocks'] = stayora_seed_hydrate_kadence_blocks( $block['innerBlocks'], $galleries );
		}
	}
	unset( $block );
	return $blocks;
}

function stayora_seed_hydrate_kadence_content( $content ) {
	$galleries = array(
		'stayora-about-hero' => array(
			array( 'assets/images/figma/about-hero.png', 'Stayora resort beside the sea' ),
			array( 'assets/images/figma/about-pool-panorama.png', 'Pool terrace overlooking the sea' ),
		),
		'stayora-services-hero' => array(
			array( 'assets/images/figma/services-dining.png', 'Coastal dining at Stayora' ),
			array( 'assets/images/figma/services-yachting.png', 'Yachting beside the coast' ),
		),
		'stayora-coastal-gallery' => array(
			array( 'assets/images/figma/imgRectangle70.webp', 'Stayora coastal view' ),
			array( 'assets/images/figma/imgRectangle71.webp', 'Relaxing beside the sea' ),
			array( 'assets/images/figma/imgRectangle73.webp', 'Stayora guest experience' ),
			array( 'assets/images/figma/imgRectangle74.png', 'Seaside architecture' ),
		),
	);
	return serialize_blocks( stayora_seed_hydrate_kadence_blocks( parse_blocks( $content ), $galleries ) );
}

function stayora_seed_room_faqs( $room ) {
	return array(
		array( 'question' => $room['faq'][0], 'answer' => $room['faq'][1] ),
		array( 'question' => 'Check-in and check-out', 'answer' => sprintf( 'Check-in for the %s starts at 3:00 PM; check-out is by 11:00 AM. Early arrival or late departure must be requested and confirmed before your stay.', $room['title'] ) ),
		array( 'question' => 'Cancellation policy', 'answer' => sprintf( 'The sample flexible rate for this %s-sq.-ft suite may be cancelled without a room charge until %s hours before arrival. Later cancellation or a no-show incurs the first night’s rate. Confirm the selected rate terms before booking.', $room['area'], $room['cancel'] ) ),
		array( 'question' => 'Guest and extra-bed policy', 'answer' => sprintf( 'Maximum occupancy is %s guests using the listed beds (%s). Additional rollaway beds are not included; please confirm any cot request before booking.', $room['guests'], strtolower( $room['bed'] ) ) ),
		array( 'question' => 'Smoking and pets', 'answer' => sprintf( 'The %s is non-smoking, including its outdoor areas. Pets are not accommodated; contact the property in advance about assistance animals.', $room['title'] ) ),
		array( 'question' => 'Quiet hours and visitors', 'answer' => 'Quiet hours are 10:00 PM to 8:00 AM. Overnight stays are limited to registered guests; arrange daytime visitors with reception.' ),
	);
}

function stayora_seed_rooms() {
	$rooms = array(
		array( 'slug'=>'coastal-garden-suite-1','title'=>'Coastal Garden King Suite','date'=>'2026-01-01 12:00:00','price'=>'$195','area'=>460,'bed'=>'1 King Bed','beds'=>'1 Bed','guests'=>2,'image'=>'imgRectangle77.png','cancel'=>48,'content'=>'A peaceful retreat for two, this garden-facing suite pairs a separate sitting corner with a furnished terrace. Soft natural finishes, blackout curtains and a king bed make it an inviting base for slow mornings and relaxed evenings. The spacious bathroom has a walk-in shower, while a coffee station and a desk add practical comforts for longer stays.','faq'=>array('Does this suite have outdoor space?','Yes. A private furnished terrace faces the garden; it does not include a private pool.'),'amenities'=>array('Furnished garden terrace','King bed with cotton linens','Walk-in rain shower','Coffee and tea station','Complimentary Wi-Fi','Daily housekeeping') ),
		array( 'slug'=>'coastal-garden-suite-2','title'=>'Coastal Garden Twin Suite','date'=>'2026-01-02 12:00:00','price'=>'$185','area'=>440,'bed'=>'2 Twin Beds','beds'=>'2 Beds','guests'=>2,'image'=>'imgRectangle78.png','cancel'=>48,'content'=>'Designed for friends or travelling companions, this bright garden suite offers two individual beds and a comfortable reading area. A shaded balcony provides a quiet spot for morning coffee. A walk-in shower, generous wardrobe storage and a compact work desk keep the space practical without losing its relaxed coastal character.','faq'=>array('Can the beds be joined?','The suite is arranged with two separate twin beds; a joined-bed setup is not offered in this sample room configuration.'),'amenities'=>array('Shaded garden balcony','Two individual twin beds','Walk-in shower','Work desk','Complimentary Wi-Fi','In-room safe') ),
		array( 'slug'=>'coastal-garden-suite-3','title'=>'Coastal Garden Family Suite','date'=>'2026-01-03 12:00:00','price'=>'$285','area'=>720,'bed'=>'1 King + 2 Twin Beds','beds'=>'3 Beds','guests'=>4,'image'=>'imgRectangle79.png','cancel'=>48,'content'=>'With two sleeping areas and a shared lounge, this garden suite gives families room to settle in. Adults have a king bed, while a second area has two twin beds. A dining nook is useful for snacks and relaxed breakfasts, and the furnished patio opens toward the landscaped garden. One shared bathroom includes a walk-in shower.','faq'=>array('How many people can stay?','The suite accommodates up to four guests in one king bed and two twin beds. A cot may be requested, subject to availability and confirmation.'),'amenities'=>array('Two separate sleeping areas','Shared family lounge','Furnished garden patio','Dining nook','Mini refrigerator','Complimentary Wi-Fi') ),
		array( 'slug'=>'coastal-garden-suite-4','title'=>'Coastal Garden Terrace Suite','date'=>'2026-01-04 12:00:00','price'=>'$245','area'=>580,'bed'=>'1 King Bed','beds'=>'1 Bed','guests'=>2,'image'=>'room-gallery-4.png','cancel'=>72,'content'=>'An expansive terrace is the highlight of this king suite, offering space to read, dine or unwind outdoors. Inside, a generous sitting area and warm finishes create a restful setting for two. The bathroom includes a soaking tub and a separate shower. A coffee machine, wardrobe and writing desk support stays that last beyond the weekend.','faq'=>array('Is the terrace shared?','No. The furnished terrace is reserved for this suite. It overlooks the garden and has no private hot tub.'),'amenities'=>array('Large private terrace','Outdoor dining table','King bed','Soaking tub and separate shower','Coffee machine','Daily housekeeping') ),
		array( 'slug'=>'coastal-garden-suite-5','title'=>'Coastal Garden Studio Suite','date'=>'2026-01-05 12:00:00','price'=>'$225','area'=>520,'bed'=>'1 Queen Bed','beds'=>'1 Bed','guests'=>2,'image'=>'room-gallery-5.png','cancel'=>72,'content'=>'This open-plan studio combines a queen sleeping area, a cosy sofa and a small kitchenette for independent stays. The kitchenette includes a refrigerator, sink and microwave for light meals; there is no full cooking range. Garden-facing windows bring in natural light, while a compact dining table doubles as a workspace. The bathroom features a walk-in shower.','faq'=>array('Can I prepare meals here?','The kitchenette is suitable for snacks and reheating meals, with a sink, refrigerator and microwave. It does not have a hob or oven.'),'amenities'=>array('Open-plan studio layout','Queen bed','Light-meal kitchenette','Refrigerator and microwave','Dining and work table','Complimentary Wi-Fi') ),
		array( 'slug'=>'coastal-garden-suite-6','title'=>'Coastal Garden Two-Bedroom Suite','date'=>'2026-01-06 12:00:00','price'=>'$365','area'=>980,'bed'=>'1 King + 1 Queen Bed','beds'=>'2 Beds','guests'=>4,'image'=>'room-gallery-6.png','cancel'=>72,'latitude'=>'32.869080','longitude'=>'13.246704','content'=>'Made for two couples or a small group, this generous suite has two enclosed bedrooms and a shared living room. The main bedroom has a king bed and the second a queen bed. Two bathrooms make mornings easier, while a dining area and a furnished garden balcony provide spaces to gather. This is a garden-facing suite rather than an ocean-view accommodation.','faq'=>array('Are both bedrooms private?','Yes. Each bedroom has a closing door. The living room, dining area and garden-facing balcony are shared by guests in the suite.'),'amenities'=>array('Two enclosed bedrooms','Two private bathrooms','Separate living room','Shared dining area','Furnished garden balcony','In-room safe') ),
	);
	$gallery_files = array( 'about-roots-2.png', 'about-intro-room.png', 'about-roots-4.png', 'room-gallery-4.png', 'room-gallery-5.png', 'room-gallery-6.png' );
	$gallery = array_map( static fn( $file ) => stayora_seed_attachment( 'assets/images/figma/' . $file ), $gallery_files );
	$icon_files = array( 'room-amenity-balcony.svg','room-amenity-bed.svg','room-amenity-bath.svg','room-amenity-coffee.svg','room-amenity-safe.svg','room-amenity-housekeeping.svg' );
	$icons = array_map( static fn( $file ) => stayora_seed_attachment( 'assets/images/figma/' . $file ), $icon_files );
	foreach ( $rooms as $index => $room ) {
		if ( get_page_by_path( $room['slug'], OBJECT, 'rooms' ) ) { continue; }
		$id = wp_insert_post( array( 'post_type'=>'rooms','post_status'=>'publish','post_name'=>$room['slug'],'post_title'=>$room['title'],'post_date'=>$room['date'],'menu_order'=>$index + 1,'post_content'=>'<!-- wp:paragraph --><p>' . esc_html( $room['content'] ) . '</p><!-- /wp:paragraph -->' ), true );
		if ( is_wp_error( $id ) ) { continue; }
		$featured = stayora_seed_attachment( 'assets/images/figma/' . $room['image'], $room['title'] );
		if ( $featured ) { set_post_thumbnail( $id, $featured ); }
		$fields = array( 'field_stayora_room_price'=>$room['price'],'field_stayora_room_area'=>$room['area'],'field_stayora_room_bed'=>$room['bed'],'field_stayora_room_guests'=>$room['guests'],'field_stayora_room_gallery'=>array_values( array_filter( $gallery ) ),'field_stayora_room_amenities'=>array_map( static fn( $label, $i ) => array( 'room_amenity_icon'=>$icons[$i] ?? 0,'room_amenity_label'=>$label ), $room['amenities'], array_keys( $room['amenities'] ) ),'field_stayora_room_faqs'=>stayora_seed_room_faqs( $room ) );
		foreach ( $fields as $key => $value ) { function_exists( 'update_field' ) ? update_field( $key, $value, $id ) : update_post_meta( $id, preg_replace( '/^field_stayora_/', '', $key ), $value ); }
		update_post_meta( $id, 'room_beds_short', $room['beds'] ); update_post_meta( $id, 'room_latitude', $room['latitude'] ?? '32.8955' ); update_post_meta( $id, 'room_longitude', $room['longitude'] ?? '13.1995' );
	}
}

function stayora_seed_event_gallery_alts() {
	return array(
		'imgImage19.png' => 'Seaside wedding table with flowers and glassware',
		'imgImage20.png' => 'Cocktails and a plated dessert',
		'events-yoga-detail.png' => 'Blue cocktail with a lime garnish beside a sunlit pool',
		'events-yoga-closeup.png' => 'Meditation at the water’s edge at sunset',
	);
}

/** Build the core Gallery block that the single event template renders as its slider. */
function stayora_seed_event_gallery_block( $files ) {
	$alts = stayora_seed_event_gallery_alts();
	$inner = '';
	foreach ( $files as $file ) {
		$alt = $alts[ $file ] ?? '';
		$id = stayora_seed_attachment( 'assets/images/figma/' . $file, $alt );
		if ( ! $id ) { continue; }
		$src = wp_get_attachment_image_url( $id, 'full' );
		$inner .= '<!-- wp:image {"id":' . $id . ',"sizeSlug":"full","linkDestination":"none"} --><figure class="wp-block-image size-full"><img src="' . esc_url( $src ) . '" alt="' . esc_attr( $alt ) . '" class="wp-image-' . $id . '"/></figure><!-- /wp:image -->';
	}
	if ( ! $inner ) { return ''; }
	return '<!-- wp:gallery {"linkTo":"none","className":"stayora-editable-event-gallery","metadata":{"name":"Event gallery"}} --><figure class="wp-block-gallery has-nested-images columns-default is-cropped stayora-editable-event-gallery">' . $inner . '</figure><!-- /wp:gallery -->' . "\n\n";
}

function stayora_seed_events() {
	$events = array(
		array('slug'=>'seaside-wedding','title'=>'Seaside Wedding','date'=>'2026-01-01 12:00:00','text'=>'Exchange vows where golden sands meet crystal waters under a blanket of sunset hues.','wide'=>'events-wedding-wide.png','gallery'=>array('imgImage19.png'),'schedule'=>'','measure'=>'compact','framing'=>'cover'),
		array('slug'=>'curated-dining-affairs','title'=>'Curated Dining Affairs','date'=>'2026-01-02 12:00:00','text'=>'Unwind by the water with artisanal drinks and curated poolside service designed for ultimate relaxation.','wide'=>'events-yoga-detail.png','gallery'=>array('imgImage20.png'),'schedule'=>'Everyday, 02:00 PM','measure'=>'regular','framing'=>'portrait'),
		array('slug'=>'beachfront-yoga','title'=>'Beachfront Yoga','date'=>'2026-01-03 12:00:00','text'=>'Rejuvenate mind and body with guided beach yoga and wellness sessions set against the sound of the ocean.','wide'=>'events-yoga-wide.png','gallery'=>array('events-yoga-closeup.png'),'schedule'=>'','measure'=>'wide','framing'=>'portrait'),
		array('slug'=>'curated-dining-affairs-sunset','title'=>'Curated Dining Affairs','date'=>'2026-11-18 09:38:47','text'=>'Unwind by the water with artisanal drinks and curated poolside service designed for ultimate relaxation.','wide'=>'events-sunset-wide.png','gallery'=>array('imgImage20.png','events-yoga-detail.png'),'schedule'=>'Everyday, 02:00 PM','measure'=>'wide','framing'=>'cover'),
	);
	foreach ( $events as $index => $event ) {
		if ( get_page_by_path( $event['slug'], OBJECT, 'event' ) ) { continue; }
		$id = wp_insert_post( wp_slash( array( 'post_type'=>'event','post_status'=>'publish','post_name'=>$event['slug'],'post_title'=>$event['title'],'post_excerpt'=>$event['text'],'post_content'=>stayora_seed_event_gallery_block( $event['gallery'] ) . '<!-- wp:paragraph --><p>' . esc_html( $event['text'] ) . '</p><!-- /wp:paragraph -->','post_date'=>$event['date'],'menu_order'=>$index + 1 ) ), true );
		if ( is_wp_error( $id ) ) { continue; }
		$featured = stayora_seed_attachment( 'assets/images/figma/' . $event['wide'], $event['title'] ); if ( $featured ) { set_post_thumbnail( $id, $featured ); }
		$gallery = array_map( static fn( $file ) => stayora_seed_attachment( 'assets/images/figma/' . $file ), $event['gallery'] );
		$fields = array( 'field_stayora_event_gallery'=>array_values(array_filter($gallery)),'field_stayora_event_detail_framing'=>$event['framing'],'field_stayora_event_schedule'=>$event['schedule'],'field_stayora_event_cta_link'=>array('url'=>'mailto:info@stayora.com','title'=>'Contact US','target'=>'_self'),'field_stayora_event_text_measure'=>$event['measure'] );
		foreach ( $fields as $key => $value ) { if ( function_exists( 'update_field' ) ) { update_field( $key, $value, $id ); } }
	}
}

function stayora_seed_missing_requirements() {
	$missing = array();
	if ( ! function_exists( 'get_field' ) ) { $missing[] = 'Advanced Custom Fields'; }
	if ( ! WP_Block_Type_Registry::get_instance()->is_registered( 'kadence/advancedgallery' ) ) { $missing[] = 'Kadence Blocks (kadence/advancedgallery)'; }
	if ( ! post_type_exists( 'rooms' ) ) { $missing[] = 'Rooms post type'; }
	if ( ! post_type_exists( 'event' ) ) { $missing[] = 'Event post type'; }
	return $missing;
}

// Only one request may seed at a time; concurrent page loads otherwise create duplicate posts and images.
function stayora_seed_lock() {
	if ( add_option( 'stayora_seed_lock', time(), '', false ) ) { return true; }
	$locked_at = (int) get_option( 'stayora_seed_lock' );
	if ( $locked_at && time() - $locked_at < 600 ) { return false; }
	update_option( 'stayora_seed_lock', time(), false );
	return true;
}

add_action( 'admin_notices', static function () {
	if ( ! current_user_can( 'manage_options' ) || STAYORA_SEED_VERSION === get_option( 'stayora_seed_version' ) ) { return; }
	$missing = get_option( 'stayora_seed_missing' );
	if ( ! $missing ) { return; }
	printf( '<div class="notice notice-warning"><p>%s</p></div>', esc_html( 'Stayora starter content is waiting for: ' . implode( ', ', (array) $missing ) ) );
} );

add_action( 'init', static function () {
	if ( STAYORA_SEED_VERSION === get_option( 'stayora_seed_version' ) ) { return; }
	// Seed when activation flagged it, or on a fresh site that has no Home page yet (existing sites are left alone).
	if ( STAYORA_SEED_VERSION !== get_option( 'stayora_seed_pending' ) && get_page_by_path( 'home', OBJECT, 'page' ) ) { return; }
	// Keep the seed pending until both required plugins have registered their APIs.
	$missing = stayora_seed_missing_requirements();
	if ( $missing ) { update_option( 'stayora_seed_missing', $missing, false ); return; }
	delete_option( 'stayora_seed_missing' );
	// Mark pending before work starts so an interrupted run resumes on the next request.
	update_option( 'stayora_seed_pending', STAYORA_SEED_VERSION, false );
	if ( ! stayora_seed_lock() ) { return; }
	if ( function_exists( 'set_time_limit' ) ) { @set_time_limit( 300 ); }
	$home = stayora_seed_page( 'home', 'Home', array( 'home-hero','home-welcome','home-gallery','home-rooms','home-services','home-events','home-stories' ) );
	stayora_seed_page( 'about', 'About', array( 'about-hero','about-intro','about-panorama','about-story','about-values' ) );
	stayora_seed_page( 'services', 'Services', array( 'services-hero','services-list' ) );
	stayora_seed_page( 'contact', 'Contact', array( 'contact-page' ) );
	$blog = stayora_seed_page( 'blog', 'Blog', array( 'blog-hero','blog-stories' ), 'page-blog' );
	stayora_seed_rooms(); stayora_seed_events();
	if ( ! is_wp_error( $home ) && ! is_wp_error( $blog ) ) {
		update_option( 'show_on_front', 'page' ); update_option( 'page_on_front', (int) $home ); update_option( 'page_for_posts', (int) $blog );
		update_option( 'stayora_seed_version', STAYORA_SEED_VERSION, false ); delete_option( 'stayora_seed_pending' ); flush_rewrite_rules();
	}
	delete_option( 'stayora_seed_lock' );
}, 99 );

function stayora_seed_posts() {
	$posts = array(
		array( 'slug' => 'the-art-of-a-perfect-coastal-weekend', 'title' => 'The Art of a Perfect Coastal Weekend', 'date' => '2026-11-01 07:35:15', 'cat' => array( 'Travel', 'travel' ), 'image' => 'stayora-story-1.png',
			'extra' => array( array( 'assets/images/figma/imgRectangle70.webp', 'Sculptural seaside villa at sunset' ), array( 'assets/images/figma/imgRectangle71.webp', 'Villas along the water at dusk' ) ),
			'text' => array( 'A weekend by the ocean does not need a packed itinerary. Slow mornings, time outdoors, and unplanned moments can make a short stay feel wonderfully long.', 'Let the shoreline set the pace. Start with breakfast, leave space for a walk, and choose the moments that help you rest.' ) ),
		array( 'slug' => 'seven-hidden-gems-along-the-coast', 'title' => 'Seven Hidden Gems Along the Coast', 'date' => '2026-10-31 07:35:16', 'cat' => array( 'Local Guide', 'local-guide' ), 'image' => 'stayora-story-2.png',
			'text' => array( 'There is more to the coast than its famous beaches. Look for quiet viewpoints, paths by the water, and places where the landscape is the main attraction.', 'The best discoveries often come from slowing down and noticing what is nearby. Ask a local for a favorite stretch of shore before you set out.' ) ),
		array( 'slug' => 'how-to-start-your-morning-by-the-sea', 'title' => 'How to Start Your Morning by the Sea', 'date' => '2026-10-30 07:35:16', 'cat' => array( 'Wellness', 'wellness' ), 'image' => 'stayora-story-3.png',
			'text' => array( 'Wake with the sound of the sea, enjoy a fresh breakfast, and move through the morning at your own pace.', 'A little time outside can turn an ordinary morning into a memorable part of the trip. Take the view in before making plans for the day.' ) ),
		array( 'slug' => 'from-local-shores-to-your-table', 'title' => 'From Local Shores to Your Table', 'date' => '2026-10-29 07:35:17', 'cat' => array( 'Local Guide', 'local-guide' ), 'image' => 'stayora-story-4.png',
			'text' => array( 'Coastal dining invites you to slow down and enjoy the setting as much as the meal.', 'Gather around the table, enjoy seasonal flavors, and make room for conversation. The simplest meals are often the ones you remember.' ) ),
		array( 'slug' => 'the-best-places-to-watch-sunset', 'title' => 'The Best Places to Watch Sunset', 'date' => '2026-10-28 07:35:17', 'cat' => array( 'Travel', 'travel' ), 'image' => 'stayora-story-5.png',
			'text' => array( 'There is something about watching the sun disappear over the water. A quiet shoreline can be all you need.', 'Arrive a little early, find a comfortable spot, and let the light change around you. It is a gentle way to close the day.' ) ),
		array( 'slug' => 'simple-ways-to-make-your-stay-restful', 'title' => 'Simple Ways to Make Your Stay Restful', 'date' => '2026-10-27 07:35:17', 'cat' => array( 'Wellness', 'wellness' ), 'image' => 'stayora-story-6.png',
			'text' => array( 'From quiet afternoons to ocean walks and uninterrupted sleep, a restful stay begins with giving yourself permission to pause.', 'Keep your plans light. Make time for the moments that leave you feeling refreshed, whether that means a walk, a book, or simply looking out to sea.' ) ),
	);
	foreach ( $posts as $post ) {
		if ( get_page_by_path( $post['slug'], OBJECT, 'post' ) ) { continue; }
		$sources = array_merge( array( array( 'assets/images/stories/' . $post['image'], $post['title'] ) ), $post['extra'] ?? array() );
		$images = array_values( array_filter( array_map( static fn( $image ) => stayora_seed_kadence_image( $image[0], $image[1] ), $sources ) ) );
		$gallery = array(
			'kbVersion' => 2, 'uniqueID' => 'stayora-post-gallery', 'type' => 'slider', 'slideType' => 'slide', 'transSpeed' => 420,
			'autoPlay' => false, 'arrowStyle' => 'none', 'dotStyle' => 'dark', 'linkTo' => 'media', 'lightbox' => 'none',
			'className' => 'stayora-post-gallery', 'metadata' => array( 'name' => 'Story image gallery' ),
			'ids' => array_column( $images, 'id' ), 'imagesDynamic' => $images,
		);
		$content = serialize_block( array( 'blockName' => 'kadence/advancedgallery', 'attrs' => $gallery, 'innerBlocks' => array(), 'innerHTML' => '', 'innerContent' => array() ) ) . "\n\n";
		foreach ( $post['text'] as $paragraph ) {
			$content .= '<!-- wp:paragraph --><p>' . esc_html( $paragraph ) . '</p><!-- /wp:paragraph -->';
		}
		$term = term_exists( $post['cat'][1], 'category' );
		if ( ! $term ) { $term = wp_insert_term( $post['cat'][0], 'category', array( 'slug' => $post['cat'][1] ) ); }
		$term_id = is_wp_error( $term ) ? 0 : (int) ( is_array( $term ) ? $term['term_id'] : $term );
		$id = wp_insert_post( wp_slash( array(
			'post_type' => 'post', 'post_status' => 'publish', 'post_name' => $post['slug'], 'post_title' => $post['title'],
			'post_excerpt' => $post['text'][0], 'post_date' => $post['date'], 'post_content' => $content,
			'post_category' => $term_id ? array( $term_id ) : array(),
		) ), true );
		if ( ! is_wp_error( $id ) && $images ) { set_post_thumbnail( $id, $images[0]['id'] ); }
	}
}

add_action( 'init', static function () {
	if ( '1' === get_option( 'stayora_seed_posts_version' ) ) { return; }
	// Runs only after the main seed has finished on this site, so existing local sites are untouched.
	if ( STAYORA_SEED_VERSION !== get_option( 'stayora_seed_version' ) ) { return; }
	if ( ! WP_Block_Type_Registry::get_instance()->is_registered( 'kadence/advancedgallery' ) ) { return; }
	if ( ! is_readable( get_theme_file_path( 'assets/images/stories/stayora-story-1.png' ) ) ) { return; }
	if ( ! stayora_seed_lock() ) { return; }
	if ( function_exists( 'set_time_limit' ) ) { @set_time_limit( 300 ); }
	stayora_seed_posts();
	update_option( 'stayora_seed_posts_version', '1', false );
	delete_option( 'stayora_seed_lock' );
}, 100 );

// One-time repair for sites seeded before event content included its gallery slider.
add_action( 'init', static function () {
	if ( '1' === get_option( 'stayora_seed_event_gallery_version' ) ) { return; }
	if ( STAYORA_SEED_VERSION !== get_option( 'stayora_seed_version' ) || ! post_type_exists( 'event' ) ) { return; }
	if ( ! stayora_seed_lock() ) { return; }
	$galleries = array(
		'seaside-wedding' => array( 'imgImage19.png' ),
		'curated-dining-affairs' => array( 'imgImage20.png' ),
		'beachfront-yoga' => array( 'events-yoga-closeup.png' ),
		'curated-dining-affairs-sunset' => array( 'imgImage20.png', 'events-yoga-detail.png' ),
	);
	foreach ( $galleries as $slug => $files ) {
		$post = get_page_by_path( $slug, OBJECT, 'event' );
		if ( ! $post || false !== strpos( $post->post_content, 'stayora-editable-event-gallery' ) ) { continue; }
		$gallery = stayora_seed_event_gallery_block( $files );
		if ( $gallery ) { wp_update_post( wp_slash( array( 'ID' => $post->ID, 'post_content' => $gallery . $post->post_content ) ) ); }
	}
	update_option( 'stayora_seed_event_gallery_version', '1', false );
	delete_option( 'stayora_seed_lock' );
}, 101 );
