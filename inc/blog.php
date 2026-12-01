<?php
/** Keep blog searches and archives in the reusable listing template. */
defined( 'ABSPATH' ) || exit;

/** Return the newest marked post, or the newest published post as a fallback. */
function stayora_blog_featured_post_id() {
	static $id = null;
	if ( null !== $id ) { return $id; }
	$posts = get_posts( array(
		'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 1,
		'fields' => 'ids', 'ignore_sticky_posts' => true,
		'meta_query' => array( array( 'key' => 'featured_post', 'value' => '1' ) ),
	) );
	if ( ! $posts ) {
		$posts = get_posts( array(
			'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 1,
			'fields' => 'ids', 'ignore_sticky_posts' => true,
		) );
	}
	$id = $posts ? (int) $posts[0] : 0;
	return $id;
}

/** Keep the spotlight populated and avoid duplicating its post in the grid. */
add_filter( 'query_loop_block_query_vars', function ( $query, $block ) {
	$query_id = (int) ( $block->context['queryId'] ?? 0 );
	if ( 61 !== $query_id && 62 !== $query_id ) { return $query; }
	if ( is_archive() || is_search() ) {
		if ( 62 !== $query_id ) { return $query; }
		// Keep the block's count/order while retaining the visitor's blog filters.
		global $wp_query;
		foreach ( array( 's', 'cat', 'category_name', 'category__in', 'category__not_in', 'category__and', 'tag', 'tag_id', 'tag__in', 'tag__not_in', 'tag__and', 'tag_slug__in', 'tag_slug__and', 'author', 'author_name', 'author__in', 'author__not_in', 'year', 'monthnum', 'day', 'm', 'w', 'hour', 'minute', 'second', 'date_query', 'tax_query' ) as $key ) {
			$value = $wp_query->get( $key );
			if ( ! empty( $value ) ) { $query[ $key ] = $value; }
		}
		$query['post_type'] = 'post';
		return $query;
	}
	$id = stayora_blog_featured_post_id();
	if ( 61 === $query_id ) {
		$query['post__in'] = $id ? array( $id ) : array( 0 );
		$query['posts_per_page'] = 1;
		$query['ignore_sticky_posts'] = true;
	} elseif ( $id ) {
		$query['post__not_in'] = array_merge( $query['post__not_in'] ?? array(), array( $id ) );
	}
	return $query;
}, 10, 2 );

add_filter( 'render_block_core/group', function ( $html, $block ) {
	if ( str_contains( $block['attrs']['className'] ?? '', 'stayora-blog-feature' ) && ( is_archive() || is_search() ) ) {
		return '';
	}
	if ( 'stayora-blog-feature' === ( $block['attrs']['className'] ?? '' ) && ! str_contains( $html, 'wp-block-post-title' ) ) {
		return '';
	}
	return $html;
}, 10, 2 );

add_filter( 'render_block_core/search', function ( $html, $block ) {
	if ( ! str_contains( $block['attrs']['className'] ?? '', 'stayora-blog-search' ) ) {
		return $html;
	}
	return str_replace( '</form>', '<input type="hidden" name="post_type" value="post"></form>', $html );
}, 10, 2 );
