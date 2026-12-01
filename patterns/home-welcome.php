<?php
/**
 * Title: Welcome to Stayora
 * Slug: stayora-theme/home-welcome
 * Categories: text
 */
$message = stayora_pattern_paragraph( __( 'Dear Valued Guest,', 'stayora-theme' ) ) .
	stayora_pattern_paragraph( __( 'Welcome to Stayora, your beachfront sanctuary where the rhythms of the ocean and the warmth of our hospitality create a stay like no other.', 'stayora-theme' ) ) .
	stayora_pattern_paragraph( __( '   everything we do. Please feel free to reach out to any member of our team — or to me personally — if there’s anything we can do to make your stay even more exceptional.', 'stayora-theme' ) ) .
	stayora_pattern_paragraph( __( 'Thank you for choosing Stayora. We can’t wait to share our little piece of paradise with you.', 'stayora-theme' ) ) .
	stayora_pattern_paragraph( __( 'Warmest regards,', 'stayora-theme' ) );
$content = stayora_pattern_paragraph( __( 'Welcome To Stayora', 'stayora-theme' ), 'stayora-eyebrow' ) .
	stayora_pattern_heading( __( 'A Refined Sanctuary Shaped by the Sea', 'stayora-theme' ), 2 ) .
	stayora_pattern_group( __( 'Welcome letter', 'stayora-theme' ), 'stayora-home-welcome-letter', $message ) .
	stayora_pattern_paragraph( __( 'John Doe', 'stayora-theme' ), 'stayora-welcome-signature' ) .
	stayora_pattern_paragraph( __( 'General Manager', 'stayora-theme' ), 'stayora-welcome-role' );
echo stayora_pattern_group( __( 'Welcome', 'stayora-theme' ), 'stayora-home-welcome', stayora_pattern_group( __( 'Welcome message', 'stayora-theme' ), 'stayora-home-welcome-inner', $content ), 'section' );
