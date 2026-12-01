<?php
/** Bind a core Image block to the current Service's ACF icon attachment. */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	if ( ! post_type_exists( 'stayora_service' ) || ! function_exists( 'register_block_bindings_source' ) ) {
		return;
	}

	// Expose the existing attachment ID; the ACF field and its return format stay unchanged.
	register_post_meta( 'stayora_service', 'service_icon', array(
		'type'              => 'integer',
		'single'            => true,
		'default'           => 0,
		'show_in_rest'      => true,
		'sanitize_callback' => 'absint',
		'auth_callback'     => function ( $allowed, $meta_key, $post_id ) {
			return current_user_can( 'edit_post', $post_id );
		},
	) );

	register_block_bindings_source( 'stayora/service-icon', array(
		'label'              => __( 'ACF Service Icon', 'stayora-theme' ),
		'uses_context'       => array( 'postId', 'postType' ),
		'get_value_callback' => function ( $source_args, $block, $attribute_name ) {
			if ( 'core/image' !== $block->name || 'url' !== $attribute_name || 'service_icon' !== ( $source_args['key'] ?? '' ) ) {
				return '';
			}

			$post_id = absint( $block->context['postId'] ?? 0 );
			$post    = get_post( $post_id );
			if ( ! $post || 'stayora_service' !== $post->post_type || 'stayora_service' !== ( $block->context['postType'] ?? '' ) ) {
				return '';
			}
			if ( 'publish' !== $post->post_status && ! current_user_can( 'edit_post', $post_id ) ) {
				return '';
			}
			if ( post_password_required( $post ) && ! current_user_can( 'edit_post', $post_id ) ) {
				return '';
			}

			// File fields store an attachment ID even when ACF formats them as arrays.
			$raw_id = get_post_meta( $post_id, 'service_icon', true );
			if ( ! is_int( $raw_id ) && ! ( is_string( $raw_id ) && ctype_digit( $raw_id ) ) ) {
				return '';
			}
			$attachment_id = absint( $raw_id );
			if ( ! $attachment_id || 'attachment' !== get_post_type( $attachment_id ) || 'trash' === get_post_status( $attachment_id ) ) {
				return '';
			}

			return wp_get_attachment_url( $attachment_id ) ?: '';
		},
	) );
}, 20 );

add_action( 'enqueue_block_editor_assets', function () {
	wp_enqueue_script(
		'stayora-service-icon-bindings',
		get_theme_file_uri( 'assets/js/service-icon-bindings.js' ),
		array( 'wp-blocks', 'wp-core-data', 'wp-i18n' ),
		(string) filemtime( get_theme_file_path( 'assets/js/service-icon-bindings.js' ) ),
		true
	);
} );
