<?php
/** Native Button blocks linked to the adjacent story. */

defined( 'ABSPATH' ) || exit;

function stayora_adjacent_story( $direction, $post_id = 0 ) {
	$story = get_post( $post_id ?: get_the_ID() );
	if ( ! $story || 'post' !== $story->post_type ) {
		return null;
	}

	// WordPress's adjacent-post lookup reads the current global post.
	$original_post   = $GLOBALS['post'] ?? null;
	$GLOBALS['post'] = $story;
	try {
		$adjacent = get_adjacent_post( false, '', 'previous' === $direction );
	} finally {
		$GLOBALS['post'] = $original_post;
	}

	return $adjacent instanceof WP_Post ? $adjacent : null;
}

add_action( 'init', function () {
	register_block_style( 'core/button', array(
		'name'  => 'stayora-post-previous',
		'label' => __( 'Previous story', 'stayora-theme' ),
	) );
	register_block_style( 'core/button', array(
		'name'  => 'stayora-post-next',
		'label' => __( 'Next story', 'stayora-theme' ),
	) );

	register_block_bindings_source( 'stayora/adjacent-story', array(
		'label'              => __( 'Adjacent story URL', 'stayora-theme' ),
		'uses_context'       => array( 'postId' ),
		'get_value_callback' => function ( $args, $block ) {
			$direction = 'previous' === ( $args['direction'] ?? '' ) ? 'previous' : 'next';
			$adjacent  = stayora_adjacent_story( $direction, $block->context['postId'] ?? 0 );
			return $adjacent ? get_permalink( $adjacent ) : false;
		},
	) );
} );

/** Keep the native Button block visible but unavailable at the end of the story list. */
add_filter( 'render_block_core/button', function ( $html, $block, $instance ) {
	$binding = $block['attrs']['metadata']['bindings']['url'] ?? array();
	if ( 'stayora/adjacent-story' !== ( $binding['source'] ?? '' ) ) {
		return $html;
	}

	$direction = 'previous' === ( $binding['args']['direction'] ?? '' ) ? 'previous' : 'next';
	$adjacent  = stayora_adjacent_story( $direction, $instance->context['postId'] ?? 0 );
	$processor = new WP_HTML_Tag_Processor( $html );
	if ( $processor->next_tag( 'A' ) ) {
		if ( $adjacent ) {
			$processor->set_attribute( 'href', get_permalink( $adjacent ) );
			$processor->set_attribute( 'rel', 'previous' === $direction ? 'prev' : 'next' );
		} else {
			$processor->remove_attribute( 'href' );
			$processor->set_attribute( 'aria-disabled', 'true' );
			$processor->set_attribute( 'tabindex', '-1' );
		}
	}
	return $processor->get_updated_html();
}, 10, 3 );
