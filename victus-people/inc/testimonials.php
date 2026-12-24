<?php
defined( 'ABSPATH' ) || exit;

add_action( 'init', static function () {
	register_post_type( 'testimonial', array(
		'labels' => array( 'name' => 'Testimonials', 'singular_name' => 'Testimonial', 'add_new_item' => 'Add testimonial', 'edit_item' => 'Edit testimonial', 'attributes' => 'Testimonial order', 'featured_image' => 'Author portrait', 'set_featured_image' => 'Set author portrait' ),
		'public' => false, 'show_ui' => true, 'rewrite' => false, 'query_var' => false,
		'menu_icon' => 'dashicons-format-quote',
		'supports' => array( 'title', 'thumbnail', 'page-attributes', 'revisions' ),
	) );
} );

add_filter( 'enter_title_here', static function ( $placeholder, $post ) {
	return 'testimonial' === $post->post_type ? 'Client name' : $placeholder;
}, 10, 2 );

function vp_home_carousel_posts( $type, $selection ) {
	$args = array( 'suppress_filters' => false, 'post_type' => $type, 'post_status' => 'publish', 'has_password' => false, 'numberposts' => -1, 'fields' => 'ids', 'orderby' => array( 'menu_order' => 'ASC', 'ID' => 'ASC' ) );
	if ( $selection ) {
		$args['post__in'] = array_map( 'absint', $selection );
		$args['orderby'] = 'post__in';
	}
	return get_posts( $args );
}

// The four original interview pages already have indexed /case-study/ addresses.
function vp_is_legacy_interview( $id ) {
	return in_array( get_post_meta( $id, '_vp_starter_key', true ), array( 'post:case-1', 'post:case-2', 'post:case-3', 'post:case-4' ), true );
}
// Send retired review URLs to the cards, while leaving real case-study pages in place.
add_action( 'template_redirect', static function () {
	if ( ! in_array( $_SERVER['REQUEST_METHOD'] ?? '', array( 'GET', 'HEAD' ), true ) ) { return; }
	global $wp;
	$path = trim( $wp->request, '/' );
	if ( ( is_404() || is_attachment() ) && preg_match( '~^(case-study|testimonials)/([^/]+)$~D', $path, $match ) ) {
		$review = get_page_by_path( $match[2], OBJECT, array( 'testimonial' ) );
		if ( ! $review || ( 'case-study' === $match[1] && ! vp_is_legacy_interview( $review->ID ) ) ) { return; }
	} elseif ( '' === $path && ! empty( $wp->query_vars['p'] ) ) {
		$review = get_post( (int) $wp->query_vars['p'] );
	} elseif ( '' === $path && isset( $_GET['testimonial'] ) && is_string( $_GET['testimonial'] ) ) {
		$review = get_page_by_path( wp_unslash( $_GET['testimonial'] ), OBJECT, array( 'testimonial' ) );
	} else {
		return;
	}
	if ( $review && 'testimonial' === $review->post_type && 'publish' === $review->post_status && '' === $review->post_password ) {
		$home = (int) get_option( 'page_on_front' );
		$anchor = $home && vp_home_section( 'home_reviews', $home ) ? '#testimonials' : '';
		wp_safe_redirect( vp_language_home() . $anchor, 301 );
		exit;
	}
}, 1 );
