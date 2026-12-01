<?php
/** Site-wide search and the deliberately narrower blog search. */
defined( 'ABSPATH' ) || exit;

function stayora_is_blog_search() {
	return is_search() && 'post' === get_query_var( 'post_type' );
}

add_action( 'pre_get_posts', function ( $query ) {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_search() ) {
		return;
	}
	$blog = 'post' === $query->get( 'post_type' );
	$query->set( 'post_type', $blog ? 'post' : array( 'rooms', 'stayora_service', 'event', 'post' ) );
	$query->set( 'posts_per_page', $blog ? 6 : 12 );
	$query->set( 'ignore_sticky_posts', true );
} );

// Select the reusable blog layout only for searches submitted by a blog form.
add_filter( 'render_block_data', function ( $block ) {
	if ( stayora_is_blog_search() && 'core/template-part' === ( $block['blockName'] ?? '' ) && 'search-content' === ( $block['attrs']['slug'] ?? '' ) ) {
		$block['attrs']['slug'] = 'blog-content';
	}
	// Existing saved sidebar blocks may predate the dedicated search class.
	if ( 'core/search' === ( $block['blockName'] ?? '' ) && 'Search stories' === ( $block['attrs']['label'] ?? '' ) ) {
		$block['attrs']['className'] = trim( ( $block['attrs']['className'] ?? '' ) . ' stayora-blog-search' );
	}

	return $block;
} );

// The type label is server data; card copy and layout remain native core blocks.
add_action( 'init', function () {
	register_block_style( 'core/group', array( 'name' => 'stayora-search-card', 'label' => __( 'Search result card', 'stayora-theme' ) ) );
	register_block_bindings_source( 'stayora/search-result', array(
		'label' => __( 'Search result data', 'stayora-theme' ),
		'uses_context' => array( 'postId', 'postType' ),
		'get_value_callback' => function ( $args, $block ) {
			if ( 'count' === ( $args['field'] ?? '' ) ) {
				if ( ! is_search() ) { return null; }
				global $wp_query;
				$count = (int) $wp_query->found_posts;
				return sprintf( _n( '%s result found', '%s results found', $count, 'stayora-theme' ), number_format_i18n( $count ) );
			}
			$type = $block->context['postType'] ?? get_post_type( $block->context['postId'] ?? 0 );
			$labels = array( 'rooms' => __( 'Room', 'stayora-theme' ), 'stayora_service' => __( 'Service', 'stayora-theme' ), 'event' => __( 'Event', 'stayora-theme' ), 'post' => __( 'Blog post', 'stayora-theme' ) );
			return $labels[ $type ] ?? '';
		},
	) );
} );

// Keep the search term visible above blog results without changing saved copy.
add_filter( 'render_block_core/heading', function ( $html, $block ) {
	if ( stayora_is_blog_search() && 1 === ( $block['attrs']['level'] ?? 2 ) ) {
		return render_block( array( 'blockName' => 'core/query-title', 'attrs' => array( 'type' => 'search', 'level' => 1 ), 'innerBlocks' => array(), 'innerHTML' => '', 'innerContent' => array() ) );
	}
	return $html;
}, 10, 2 );

add_action( 'wp_enqueue_scripts', function () {
	$script = 'assets/js/header-search.js';
	wp_enqueue_script( 'stayora-header-search', get_theme_file_uri( $script ), array(), (string) filemtime( get_theme_file_path( $script ) ), true );
} );

// Preserve the submitted term in the shared header, like the results form.
add_filter( 'render_block_core/html', function ( $html ) {
	if ( ! is_search() || ! str_contains( $html, 'stayora-header-search-input' ) ) {
		return $html;
	}
	$tags = new WP_HTML_Tag_Processor( $html );
	while ( $tags->next_tag( 'INPUT' ) ) {
		if ( 'stayora-header-search-input' === $tags->get_attribute( 'id' ) ) {
			$tags->set_attribute( 'value', get_search_query( false ) );
		}
	}
	return $tags->get_updated_html();
} );
