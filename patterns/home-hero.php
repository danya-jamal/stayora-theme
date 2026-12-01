<?php
/**
 * Title: Home hero
 * Slug: stayora-theme/home-hero
 * Categories: featured
 */
$video_url  = wp_make_link_relative( get_theme_file_uri( 'assets/video/stayora-hero.mp4' ) );
$poster_url = wp_make_link_relative( get_theme_file_uri( 'assets/images/figma/hero-coast.png' ) );
$video      = '<!-- wp:video ' . wp_json_encode(
	array(
		'autoplay'   => true,
		'controls'   => false,
		'loop'       => true,
		'muted'      => true,
		'poster'     => $poster_url,
		'className'  => 'stayora-home-hero-video',
	)
) . ' --><figure class="wp-block-video stayora-home-hero-video"><video autoplay loop muted poster="' . esc_url( $poster_url ) . '" src="' . esc_url( $video_url ) . '"></video></figure><!-- /wp:video -->';
echo stayora_pattern_group(
	__( 'Home hero', 'stayora-theme' ),
	'stayora-home-hero',
	stayora_pattern_group(
		__( 'Hero introduction', 'stayora-theme' ),
		'stayora-home-hero-copy',
		stayora_pattern_heading( __( 'Where Serenity Meets the Horizon', 'stayora-theme' ), 1 ) .
		stayora_pattern_paragraph( __( 'Escape to a private seaside haven crafted for slow living, coastal elegance, and unforgettable oceanfront views.', 'stayora-theme' ) ) .
		stayora_pattern_button( __( 'Explore Rooms', 'stayora-theme' ), wp_make_link_relative( home_url( '/shop/' ) ), 'stayora-light' )
	) .
	stayora_pattern_image( 'assets/images/figma/hero-coast.png', '', 'stayora-home-hero-photo' ) . $video,
	'section'
);
