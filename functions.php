<?php
/** Stayora theme bootstrap. */

defined( 'ABSPATH' ) || exit;

/** Keep high-resolution uploads available for full-bleed heroes (WordPress defaults to 2560px). */
add_filter( 'big_image_size_threshold', static function () { return 3000; } );

require_once __DIR__ . '/inc/setup.php';
require_once __DIR__ . '/inc/assets.php';
require_once __DIR__ . '/inc/pattern-helpers.php';
require_once __DIR__ . '/inc/newsletter.php';
require_once __DIR__ . '/inc/services.php';
require_once __DIR__ . '/inc/events.php';
require_once __DIR__ . '/inc/single-post.php';
require_once __DIR__ . '/inc/single-navigation.php';
require_once __DIR__ . '/inc/single-gallery.php';
require_once __DIR__ . '/inc/blog.php';
require_once __DIR__ . '/inc/contact-map.php';
require_once __DIR__ . '/inc/contact-validation.php';
require_once __DIR__ . '/inc/service-icon-bindings.php';
require_once __DIR__ . '/inc/rooms.php';
require_once __DIR__ . '/inc/search.php';
require_once __DIR__ . '/inc/seeder.php';
require_once __DIR__ . '/inc/seed-repair.php';
