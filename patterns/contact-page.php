<?php
/**
 * Title: Contact page content
 * Slug: stayora-theme/contact-page
 * Categories: contact
 */
$details = stayora_pattern_group(
	__( 'Contact details', 'stayora-theme' ),
	'stayora-contact-details stayora-section-wrap',
	stayora_pattern_group( __( 'Address', 'stayora-theme' ), 'stayora-contact-card', stayora_pattern_heading( __( 'Visit us', 'stayora-theme' ), 2 ) . stayora_pattern_paragraph( __( 'Shatt Road, next to Radisson Blu Hotel, Tripoli - Libya', 'stayora-theme' ) ) ) .
	stayora_pattern_group( __( 'Email', 'stayora-theme' ), 'stayora-contact-card', stayora_pattern_heading( __( 'Email us', 'stayora-theme' ), 2 ) . '<!-- wp:paragraph --><p><a href="mailto:info@stayora.com">info@stayora.com</a></p><!-- /wp:paragraph -->' ) .
	stayora_pattern_group( __( 'Phone', 'stayora-theme' ), 'stayora-contact-card', stayora_pattern_heading( __( 'Call us', 'stayora-theme' ), 2 ) . '<!-- wp:paragraph --><p><a href="tel:+218912345678">+218 91 234 5678</a></p><!-- /wp:paragraph -->' )
);
echo stayora_pattern_group(
	__( 'Contact Stayora', 'stayora-theme' ),
	'stayora-contact-intro',
	stayora_pattern_group( __( 'Contact introduction', 'stayora-theme' ), 'stayora-section-heading stayora-section-wrap', stayora_pattern_paragraph( __( 'Contact', 'stayora-theme' ), 'stayora-eyebrow' ) . stayora_pattern_heading( __( 'Plan Your Stay by the Sea', 'stayora-theme' ), 1 ) . stayora_pattern_paragraph( __( 'Our team is here to help with room enquiries, events, and every detail of your visit.', 'stayora-theme' ) ) ) . $details,
	'section'
);
