<?php
/**
 * Title: About introduction
 * Slug: stayora-theme/about-intro
 * Categories: text, image
 */
$mark = stayora_pattern_image( 'assets/images/figma/about-mark.svg', '', 'stayora-about-mark' );
$copy = stayora_pattern_group(
	__( 'Introduction', 'stayora-theme' ),
	'stayora-about-intro-copy',
	$mark . stayora_pattern_paragraph(
		__( 'Stayora was envisioned as a breath of fresh air—a space where modern architecture steps back to let nature take center stage.', 'stayora-theme' ),
		'stayora-about-intro-text'
	)
);
echo stayora_pattern_group(
	__( 'About introduction', 'stayora-theme' ),
	'stayora-about-intro',
	stayora_pattern_about_grid( 'Introduction layout', 'stayora-about-intro', array(
		stayora_pattern_image( 'assets/images/figma/about-intro-room.png', __( 'Modern seaside villa and pool', 'stayora-theme' ), 'stayora-about-intro-left' ),
		$copy,
		stayora_pattern_image( 'assets/images/figma/about-roots-1.png', __( 'Bright arched lounge overlooking the sea', 'stayora-theme' ), 'stayora-about-intro-right' ),
	), 'stayora-about-intro-layout stayora-section-wrap' ),
	'section'
);
