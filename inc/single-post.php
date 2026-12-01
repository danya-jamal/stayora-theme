<?php
/** Dynamic links for the current story. */

defined( 'ABSPATH' ) || exit;

add_shortcode( 'stayora_post_image_expand', function () {
	$image_id = get_post_thumbnail_id();
	if ( ! $image_id ) {
		return '';
	}
	return '<a class="stayora-single-expand" href="' . esc_url( wp_get_attachment_url( $image_id ) ) . '" aria-label="' . esc_attr__( 'Open full-size image', 'stayora-theme' ) . '"><img src="' . esc_url( get_theme_file_uri( 'assets/images/figma/single-image-expand.svg' ) ) . '" alt="" width="16" height="16"></a>';
} );

add_shortcode( 'stayora_post_share', function () {
	$url = rawurlencode( get_permalink() );
	$title = rawurlencode( get_the_title() );
	$links = array(
		array( 'Facebook', 'https://www.facebook.com/sharer/sharer.php?u=' . $url, 'single-share-facebook.svg' ),
		array( 'WhatsApp', 'https://api.whatsapp.com/send?text=' . $title . '%20' . $url, 'single-share-whatsapp.svg' ),
		array( 'Instagram', 'https://www.instagram.com/', 'single-share-instagram.svg' ),
		array( 'LinkedIn', 'https://www.linkedin.com/sharing/share-offsite/?url=' . $url, 'single-share-linkedin.svg' ),
		array( 'Telegram', 'https://t.me/share/url?url=' . $url . '&text=' . $title, 'single-share-telegram.svg' ),
	);
	$output = '<div class="stayora-single-share"><h2>' . esc_html__( 'Share:', 'stayora-theme' ) . '</h2><div class="stayora-single-share-links">';
	foreach ( $links as $link ) {
		$output .= '<a href="' . esc_url( $link[1] ) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr( $link[0] ) . '"><img src="' . esc_url( get_theme_file_uri( 'assets/images/figma/' . $link[2] ) ) . '" alt="" width="24" height="24"></a>';
	}
	return $output . '</div></div>';
} );

add_shortcode( 'stayora_post_archives', function () {
	global $wpdb;
	$months = $wpdb->get_results( "SELECT YEAR(post_date) AS year, MONTH(post_date) AS month, COUNT(ID) AS total FROM {$wpdb->posts} WHERE post_type = 'post' AND post_status = 'publish' GROUP BY YEAR(post_date), MONTH(post_date) ORDER BY year DESC, month ASC" );
	$years = array();
	foreach ( $months as $month ) {
		$years[ $month->year ][] = $month;
	}
	$output = '<div class="stayora-archive-years">';
	foreach ( $years as $year => $items ) {
		$output .= '<details class="stayora-archive-year" open><summary>' . esc_html( $year ) . '</summary><ul>';
		foreach ( $items as $month ) {
			$output .= '<li><a href="' . esc_url( get_month_link( $year, $month->month ) ) . '">' . esc_html( wp_date( 'F', mktime( 12, 0, 0, $month->month, 1, $year ) ) . ' (' . $month->total . ')' ) . '</a></li>';
		}
		$output .= '</ul></details>';
	}
	return $output . '</div>';
} );

