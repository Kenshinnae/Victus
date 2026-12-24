<?php
defined( 'ABSPATH' ) || exit;

add_filter( 'body_class', function ( $classes ) {
	if ( is_page_template( 'page-i2i-live-event.php' ) ) {
		$rows = vp_field( 'event_sections' ) ?: array();
		if ( 'event_hero' === ( $rows[0]['acf_fc_layout'] ?? '' ) ) { $classes[] = 'has-event-hero'; }
	}
	return $classes;
} );

function vp_contact_permalink() {
	$manifest = get_option( 'vp_starter_v1_ids', array() );
	$id = $manifest['post:contact-us'] ?? 0;
	if ( ! $id || 'publish' !== get_post_status( $id ) ) {
		$pages = get_posts( array( 'post_type' => 'page', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_wp_page_template', 'meta_value' => 'page-contact-us.php' ) );
		$id = $pages[0] ?? 0;
	}
	return $id ? get_permalink( vp_language_post( $id ) ) : '';
}

function vp_event_youtube_id( $url ) {
	$parts = wp_parse_url( $url );
	$host = strtolower( $parts['host'] ?? '' );
	$path = trim( $parts['path'] ?? '', '/' );
	$id = '';
	if ( 'youtu.be' === $host ) {
		$id = $path;
	} elseif ( in_array( $host, array( 'youtube.com', 'www.youtube.com', 'm.youtube.com', 'www.youtube-nocookie.com' ), true ) ) {
		parse_str( $parts['query'] ?? '', $query );
		$id = 'watch' === $path ? ( $query['v'] ?? '' ) : preg_replace( '~^(?:embed|shorts|live)/~', '', $path );
	}
	return is_string( $id ) && preg_match( '/^[A-Za-z0-9_-]{11}$/D', $id ) ? $id : '';
}

