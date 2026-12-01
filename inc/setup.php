<?php
/** Theme support and shared block styles. */

defined( 'ABSPATH' ) || exit;

add_shortcode( 'stayora_year', function () {
	return esc_html( wp_date( 'Y' ) );
} );

add_action( 'after_setup_theme', function () {
	add_theme_support( 'woocommerce' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/theme.css' );
} );

add_action( 'init', function () {
	register_block_style( 'core/button', array(
		'name'  => 'stayora-outline',
		'label' => __( 'Sea outline', 'stayora-theme' ),
	) );
	register_block_style( 'core/button', array(
		'name'  => 'stayora-text',
		'label' => __( 'Sand text link', 'stayora-theme' ),
	) );
	register_block_style( 'core/button', array(
		'name'  => 'stayora-light',
		'label' => __( 'Light', 'stayora-theme' ),
	) );
} );

// Keep the hero as WordPress's Video variation in the editor while allowing
// inline autoplay on mobile in the rendered page.
add_filter( 'render_block', function ( $html, $block ) {
	if ( 'core/video' !== $block['blockName'] ||
		false === strpos( $block['attrs']['className'] ?? '', 'stayora-home-hero-video' ) ) {
		return $html;
	}

	$processor = new WP_HTML_Tag_Processor( $html );
	if ( $processor->next_tag( 'video' ) ) {
		$processor->set_attribute( 'playsinline', '' );
		return $processor->get_updated_html();
	}

	return $html;
}, 10, 2 );
