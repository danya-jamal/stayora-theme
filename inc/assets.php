<?php
/** Shared frontend assets. */

defined( 'ABSPATH' ) || exit;

/**
 * Resolve theme-file placeholders used by block templates and template parts.
 *
 * Block template HTML is not evaluated as PHP, so static block markup uses a
 * placeholder and this filter supplies the current theme URI at render time.
 * This keeps assets working when WordPress is installed below the domain root.
 */
function stayora_url_placeholders() {
	return array(
		'{{STAYORA_HOME_URL}}'  => untrailingslashit( home_url() ),
		'{{STAYORA_THEME_URI}}' => untrailingslashit( get_theme_file_uri() ),
	);
}

function stayora_replace_url_placeholders( $value ) {
	if ( is_array( $value ) ) {
		foreach ( $value as $key => $nested ) {
			$value[ $key ] = stayora_replace_url_placeholders( $nested );
		}
		return $value;
	}
	return is_string( $value ) ? strtr( $value, stayora_url_placeholders() ) : $value;
}

/** Resolve URL attributes before core and Kadence blocks sanitize them. */
add_filter( 'render_block_data', function ( $parsed_block ) {
	$block_name = $parsed_block['blockName'] ?? '';
	$core_blocks = array( 'core/navigation-link', 'core/navigation-submenu', 'core/button', 'core/image' );
	if ( str_starts_with( $block_name, 'kadence/' ) ) {
		$parsed_block['attrs'] = stayora_replace_url_placeholders( $parsed_block['attrs'] ?? array() );
		return $parsed_block;
	}
	if ( ! in_array( $block_name, $core_blocks, true ) ) {
		return $parsed_block;
	}

	foreach ( array( 'url', 'href' ) as $attribute ) {
		if ( isset( $parsed_block['attrs'][ $attribute ] ) ) {
			$parsed_block['attrs'][ $attribute ] = stayora_replace_url_placeholders( $parsed_block['attrs'][ $attribute ] );
		}
	}

	return $parsed_block;
}, 5 );

/** Resolve placeholders present in saved inner HTML and legacy content. */
function stayora_resolve_theme_file_uris( $html ) {
	$replacements = array_map( 'esc_url', stayora_url_placeholders() );
	$html = str_replace(
		array_keys( $replacements ),
		array_values( $replacements ),
		$html
	);
	$legacy = '/wp-content/themes/stayora-theme/';
	$theme  = trailingslashit( get_theme_file_uri() );
	return str_replace(
		array( '="' . $legacy, "='" . $legacy ),
		array( '="' . esc_url( $theme ), "='" . esc_url( $theme ) ),
		$html
	);
}

add_filter( 'render_block', 'stayora_resolve_theme_file_uris', 5 );

add_action( 'wp_enqueue_scripts', function () {
	$relative = 'assets/css/theme.css';
	$path     = get_theme_file_path( $relative );
	// Emit layout rules with the document: heroes must not await a separate CSS request.
	wp_register_style( 'stayora-shared', false, array(), null );
	wp_enqueue_style( 'stayora-shared' );
	$css = file_get_contents( $path );
	$css = str_replace( "url('../", "url('" . trailingslashit( get_theme_file_uri( 'assets' ) ), $css );
	wp_add_inline_style( 'stayora-shared', $css );

	if ( is_front_page() || is_post_type_archive( 'event' ) ) {
		wp_enqueue_style( 'stayora-event-swiper', 'https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css', array(), '12' );
		wp_enqueue_script( 'stayora-event-swiper', 'https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js', array(), '12', true );
		$events_relative = 'assets/js/event-gallery.js';
		$events_path = get_theme_file_path( $events_relative );
		wp_enqueue_script( 'stayora-event-gallery', get_theme_file_uri( $events_relative ), array( 'stayora-event-swiper' ), file_exists( $events_path ) ? (string) filemtime( $events_path ) : wp_get_theme()->get( 'Version' ), true );
	}

	if ( is_front_page() || is_page( 'about' ) ) {
		$leaf_script = 'assets/js/leaf-motion.js';
		wp_enqueue_script( 'stayora-leaf-motion', get_theme_file_uri( $leaf_script ), array(), (string) filemtime( get_theme_file_path( $leaf_script ) ), true );
	}

	if ( is_page( 'about' ) ) {
		$about_script = 'assets/js/about.js';
		wp_enqueue_script( 'stayora-about', get_theme_file_uri( $about_script ), array(), (string) filemtime( get_theme_file_path( $about_script ) ), true );
	}

	if ( is_singular( 'post' ) ) {
		$single_script = 'assets/js/single-post.js';
		wp_enqueue_script( 'stayora-single-post', get_theme_file_uri( $single_script ), array(), (string) filemtime( get_theme_file_path( $single_script ) ), true );
	}

	if ( is_front_page() ) {
		$lightbox_relative = 'assets/js/gallery-lightbox.js';
		$lightbox_path     = get_theme_file_path( $lightbox_relative );
		wp_enqueue_script(
			'stayora-gallery-lightbox',
			get_theme_file_uri( $lightbox_relative ),
			array(),
			file_exists( $lightbox_path ) ? (string) filemtime( $lightbox_path ) : wp_get_theme()->get( 'Version' ),
			true
		);


		$services_relative = 'assets/js/service-carousel.js';
		$services_path     = get_theme_file_path( $services_relative );
		wp_enqueue_script(
			'stayora-service-carousel',
			get_theme_file_uri( $services_relative ),
			array(),
			file_exists( $services_path ) ? md5_file( $services_path ) : wp_get_theme()->get( 'Version' ),
			true
		);
	}
	if ( is_front_page() || is_post_type_archive( 'rooms' ) ) {
		$room_cards_relative = 'assets/js/room-card-interactions.js';
		$room_cards_path     = get_theme_file_path( $room_cards_relative );
		wp_enqueue_script(
			'stayora-room-card-interactions',
			get_theme_file_uri( $room_cards_relative ),
			array(),
			file_exists( $room_cards_path ) ? (string) filemtime( $room_cards_path ) : wp_get_theme()->get( 'Version' ),
			true
		);

	}

} );

/** Keep existing saved homepage galleries in sync with the photo reveal timing. */
add_filter( 'render_block_data', function ( $parsed ) {
 if ( ! is_admin() && is_front_page() && 'kadence/advancedgallery' === ( $parsed['blockName'] ?? '' ) && 'fluidcarousel' === ( $parsed['attrs']['type'] ?? '' ) ) {
  $classes = explode( ' ', $parsed['attrs']['className'] ?? '' );
  if ( 'stayora-coastal-gallery' === ( $parsed['attrs']['uniqueID'] ?? '' ) || in_array( 'stayora-coastal-gallery', $classes, true ) ) {
   $parsed['attrs']['transSpeed'] = 650;
  }
 }
 return $parsed;
} );

/** Render portable theme parts even when older database copies still exist. */
add_filter( 'render_block', function ( $html, $block ) {
	if ( 'core/template-part' !== ( $block['blockName'] ?? '' ) ) {
		return $html;
	}
	$slug = $block['attrs']['slug'] ?? '';
	$parts = array( 'header' => 'header', 'footer' => 'footer', 'mobile-menu' => 'div' );
	if ( ! isset( $parts[ $slug ] ) ) { return $html; }
	$markup = file_get_contents( get_theme_file_path( 'parts/' . $slug . '.html' ) );
	if ( false === $markup ) { return $html; }
	// Keep the block's own wrapper settings (e.g. the header's "stayora-nav-part" class, which drives
	// the mobile burger menu) and run shortcodes as core's template-part block does.
	$tag = tag_escape( $block['attrs']['tagName'] ?? $parts[ $slug ] );
	$class = trim( 'wp-block-template-part ' . ( $block['attrs']['className'] ?? '' ) );
	return '<' . $tag . ' class="' . esc_attr( $class ) . '">' . do_shortcode( do_blocks( $markup ) ) . '</' . $tag . '>';
}, 10, 2 );

/** Discover above-the-fold fonts before CSS parsing to prevent a late type-size swap. */
add_action( 'wp_head', function () {
	foreach ( array( 'bricolage-regular.ttf', 'bricolage-semibold.ttf', 'playfair-regular.ttf', 'playfair-medium.ttf' ) as $font ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/ttf" crossorigin>' . "\n", esc_url( get_theme_file_uri( 'assets/fonts/' . $font ) ) );
	}
}, 1 );

/** Make preset-dependent layout available before external block styles arrive. */
add_action( 'wp_head', function () {
 echo '<style id="stayora-initial-global-styles">' . wp_get_global_stylesheet() . '</style>';
}, 0 );

/** Identify overlay headers before parsing the main content (avoid :has() load shifts). */
add_filter( 'body_class', function ( $classes ) {
 if ( is_page( array( 'about', 'services', 'contact' ) ) || is_post_type_archive( array( 'event', 'rooms' ) ) || is_singular( 'rooms' ) ) {
  $classes[] = 'stayora-overlay-header';
 }
 return $classes;
} );

/** Responsive WebP variants are generated from the original local image files. */
function stayora_responsive_images() {
 static $images;
 if ( null === $images ) {
  $path = get_theme_file_path( 'assets/responsive/manifest.json' );
  $images = is_readable( $path ) ? ( json_decode( file_get_contents( $path ), true ) ?: array() ) : array();
 }
 return $images;
}

function stayora_hero_image_key() {
 if ( is_front_page() ) return 'theme/figma/hero-coast.png';
 if ( is_singular( 'rooms' ) ) {
  $image = wp_get_attachment_url( get_post_thumbnail_id( get_queried_object_id() ) );
  $base = trailingslashit( wp_get_upload_dir()['baseurl'] );
  if ( $image && str_starts_with( $image, $base ) ) {
   return 'uploads/' . rawurldecode( substr( $image, strlen( $base ) ) );
  }
 }
 return '';
}

function stayora_hero_image_sizes( $entry ) {
 // Cover crops need enough pixels for the frame height even on narrow screens.
 $cover_width = (int) ceil( 650 * $entry[1] / $entry[2] );
 return "max(100vw, {$cover_width}px)";
}

function stayora_image_candidates( $entry ) {
 return implode( ', ', array_map( static function ( $width ) use ( $entry ) {
  return get_theme_file_uri( "assets/responsive/{$entry[0]}-{$width}.webp" ) . " {$width}w";
 }, $entry[3] ) );
}

add_action( 'wp_head', function () {
 $entry = stayora_responsive_images()[ stayora_hero_image_key() ] ?? null;
 if ( $entry ) {
  printf( '<link rel="preload" as="image" imagesrcset="%s" imagesizes="%s" fetchpriority="high">' . "\n", esc_attr( stayora_image_candidates( $entry ) ), esc_attr( stayora_hero_image_sizes( $entry ) ) );
 }
}, 0 );

add_filter( 'render_block', function ( $html, $block ) {
 if ( is_admin() || ! str_contains( $html, '<img' ) ) return $html;
 $images = stayora_responsive_images();
 $theme = wp_parse_url( get_theme_file_uri( 'assets/images/' ), PHP_URL_PATH );
 $upload = wp_parse_url( wp_get_upload_dir()['baseurl'], PHP_URL_PATH ) . '/';
 $hero = stayora_hero_image_key();
 $room_data_hero = 'stayora/room-data' === ( $block['blockName'] ?? '' )
  && 'hero-gallery' === ( $block['attrs']['view'] ?? '' );
 $room_featured_hero = is_singular( 'rooms' ) && 'core/post-featured-image' === ( $block['blockName'] ?? '' )
  && str_contains( $block['attrs']['className'] ?? '', 'stayora-rooms-hero-photo' );
 $hero_slider = $room_data_hero || ( 'kadence/advancedgallery' === ( $block['blockName'] ?? '' )
  && ( in_array( $block['attrs']['uniqueID'] ?? '', array( 'stayora-about-hero', 'stayora-services-hero', 'stayora-events-hero', 'stayora-rooms-hero' ), true )
   || str_contains( $html, 'stayora-rooms-hero-gallery' ) ) );
 $hero_media = $hero_slider || $room_featured_hero;
 $tags = new WP_HTML_Tag_Processor( $html );
 $slide_index = 0;
 while ( $tags->next_tag( 'IMG' ) ) {
  // Nested block filters see the same image again; preserve a hero source already upgraded below.
  if ( ! $hero_media && null !== $tags->get_attribute( 'data-stayora-hero-full' ) ) { continue; }
  $lead_slide = $hero_media && 0 === $slide_index++;
  if ( $lead_slide && null === $tags->get_attribute( 'data-splide-lazy' ) ) {
   $tags->set_attribute( 'loading', 'eager' );
   $tags->set_attribute( 'fetchpriority', 'high' );
  }
  if ( $hero_media ) {
   $attachment_id = $room_featured_hero ? get_post_thumbnail_id( get_queried_object_id() ) : absint( $tags->get_attribute( 'data-id' ) );
   $full = wp_get_attachment_image_src( $attachment_id, 'full' );
   if ( $full ) {
    $original_url = wp_get_original_image_url( $attachment_id );
    $original_path = wp_get_original_image_path( $attachment_id );
    $original_size = $original_path && is_readable( $original_path ) ? wp_getimagesize( $original_path ) : false;
    if ( $original_url && $original_size && $original_size[0] > $full[1] ) {
     $full = array( $original_url, $original_size[0], $original_size[1] );
    }
    $lazy = ! $lead_slide && null !== $tags->get_attribute( 'data-splide-lazy' );
    $tags->set_attribute( $lazy ? 'data-splide-lazy' : 'src', $full[0] );
    $tags->remove_attribute( 'srcset' );
    $tags->remove_attribute( 'data-splide-lazy-srcset' );
    $srcset = wp_get_attachment_image_srcset( $attachment_id, 'full' );
    if ( $original_url && $original_size && $original_size[0] >= $full[1] && ( ! $srcset || ! str_contains( $srcset, $original_url . ' ' ) ) ) {
     $srcset = trim( (string) $srcset, ', ' ) . ( $srcset ? ', ' : '' ) . $original_url . ' ' . $original_size[0] . 'w';
    }
   // Some imported attachments have stale metadata dimensions; describe the real full file accurately.
   $file = get_attached_file( $attachment_id );
   $actual = $file && is_readable( $file ) ? wp_getimagesize( $file ) : false;
   if ( $actual && $actual[0] > $full[1] ) {
    if ( $srcset ) {
     $srcset = preg_replace( '#' . preg_quote( $full[0], '#' ) . '\s+\d+w#', $full[0] . ' ' . $actual[0] . 'w', $srcset );
    }
    $full[1] = $actual[0];
    $full[2] = $actual[1];
   }
    if ( $srcset ) {
     $tags->set_attribute( $lazy ? 'data-splide-lazy-srcset' : 'srcset', $srcset );
    }
    $tags->set_attribute( 'sizes', stayora_hero_image_sizes( array( null, $full[1], $full[2] ) ) );
    $tags->set_attribute( 'width', (string) $full[1] );
    $tags->set_attribute( 'height', (string) $full[2] );
    $tags->set_attribute( 'data-stayora-hero-full', 'true' );
    if ( $lead_slide ) {
     $tags->remove_attribute( 'data-splide-lazy' );
     $tags->set_attribute( 'loading', 'eager' );
     $tags->set_attribute( 'fetchpriority', 'high' );
    }
    continue;
   }
  }
  $src = (string) $tags->get_attribute( 'src' );
  $host = wp_parse_url( $src, PHP_URL_HOST );
  if ( $host && $host !== wp_parse_url( home_url(), PHP_URL_HOST ) ) continue;
  $path = rawurldecode( (string) wp_parse_url( $src, PHP_URL_PATH ) );
  if ( str_starts_with( $path, $theme ) ) {
   $key = 'theme/' . substr( $path, strlen( $theme ) );
  } elseif ( str_starts_with( $path, $upload ) ) {
   $key = 'uploads/' . substr( $path, strlen( $upload ) );
  } else {
   continue;
  }
  $entry = $images[ $key ] ?? null;
  if ( ! $entry && str_starts_with( $key, 'uploads/' ) && preg_match( '/-(\d+)x(\d+)(\.[^.]+)$/', $key, $thumb ) ) {
   $original = $images[ substr( $key, 0, -strlen( $thumb[0] ) ) . $thumb[3] ] ?? null;
   // Only use the larger original if the thumbnail keeps its aspect ratio.
   if ( $original && abs( $thumb[1] * $original[2] / $original[1] - $thumb[2] ) <= 1 ) {
    $entry = $original;
   }
  }
  if ( ! $entry ) continue;
  $priority = $lead_slide || $key === $hero || ( is_singular( 'rooms' ) && ( $images[ $hero ] ?? null ) === $entry );
  $widths = $entry[3];
  $fallback = $priority ? end( $widths ) : $widths[ min( 2, count( $widths ) - 1 ) ];
  $tags->set_attribute( 'src', get_theme_file_uri( "assets/responsive/{$entry[0]}-{$fallback}.webp" ) );
  $tags->set_attribute( 'srcset', stayora_image_candidates( $entry ) );
  $tags->set_attribute( 'sizes', ( $priority || $hero_slider ) ? stayora_hero_image_sizes( $entry ) : 'auto, (max-width: 700px) 100vw, 50vw' );
  $tags->set_attribute( 'width', $tags->get_attribute( 'width' ) ?: (string) $entry[1] );
  $tags->set_attribute( 'height', $tags->get_attribute( 'height' ) ?: (string) $entry[2] );
  $tags->set_attribute( 'loading', $priority || str_contains( $key, 'Jmv05Ljmv05Ljmv0Ezremove' ) ? 'eager' : 'lazy' );
  $tags->set_attribute( 'decoding', 'async' );
  if ( $priority ) {
   $tags->set_attribute( 'fetchpriority', 'high' );
  } else {
   $tags->remove_attribute( 'fetchpriority' );
  }
 }
 return $tags->get_updated_html();
}, 20, 2 );
