<?php
/** Shared Leaflet assets and the editable Location Map block. */
defined( 'ABSPATH' ) || exit;
add_action( 'init', function () {
 wp_register_style('stayora-leaflet',get_theme_file_uri('assets/vendor/leaflet/leaflet.css'),array(),'1.9.4');
 wp_register_script('stayora-leaflet',get_theme_file_uri('assets/vendor/leaflet/leaflet.js'),array(),'1.9.4',true);
 wp_register_script('stayora-contact-map',get_theme_file_uri('assets/js/contact-map.js'),array('stayora-leaflet'),(string)filemtime(get_theme_file_path('assets/js/contact-map.js')),true);
 register_block_type(get_theme_file_path('blocks/location-map'));
});
