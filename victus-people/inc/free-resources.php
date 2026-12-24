<?php
defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_type( 'vp_resource', array(
		'labels' => array(
			'name' => 'Free Resources', 'singular_name' => 'Resource', 'all_items' => 'All resources',
			'add_new' => 'Add resource', 'add_new_item' => 'Add resource', 'edit_item' => 'Edit resource',
			'featured_image' => 'Resource cover', 'set_featured_image' => 'Set resource cover',
			'remove_featured_image' => 'Remove cover', 'attributes' => 'Display order',
		),
		'public' => false, 'show_ui' => true, 'show_in_nav_menus' => false, 'rewrite' => false,
		'menu_icon' => 'dashicons-download', 'supports' => array( 'title', 'thumbnail', 'page-attributes', 'revisions' ),
	) );
	register_taxonomy( 'vp_resource_category', 'vp_resource', array(
		'labels' => array( 'name' => 'Resource categories', 'singular_name' => 'Resource category', 'add_new_item' => 'Add resource category' ),
		'public' => false, 'show_ui' => true, 'show_admin_column' => true, 'hierarchical' => true,
		'meta_box_cb' => false, 'rewrite' => false,
	) );
} );

function vp_resource_url( $value ) {
	if ( ! is_string( $value ) || ! filter_var( $value, FILTER_VALIDATE_URL ) ) { return ''; }
	$parts = wp_parse_url( $value );
	return ! empty( $parts['host'] ) && in_array( strtolower( $parts['scheme'] ?? '' ), array( 'http', 'https' ), true ) ? $value : '';
}

add_filter( 'acf/validate_value/key=field_vp_resource_resource_url', function ( $valid, $value ) {
	return true === $valid && $value && ! vp_resource_url( $value ) ? 'Enter a full http:// or https:// destination.' : $valid;
}, 10, 2 );

function vp_resource_summary( $id ) {
	$html = (string) get_post_meta( $id, 'resource_summary', true );
	return wp_kses( wpautop( $html ), array_fill_keys( array( 'p', 'br', 'strong', 'em', 'b', 'i', 'ul', 'ol', 'li' ), array() ) );
}

function vp_resource_groups() {
	$items = get_posts( array(
		'suppress_filters' => false, 'post_type' => 'vp_resource', 'post_status' => 'publish', 'has_password' => false,
		'numberposts' => -1, 'orderby' => array( 'menu_order' => 'ASC', 'ID' => 'ASC' ),
	) );
	$groups = array();
	foreach ( $items as $item ) {
		if ( get_post_meta( $item->ID, 'feature_only', true ) || ! vp_request_destination( $item->ID ) ) { continue; }
		$terms = get_the_terms( $item, 'vp_resource_category' );
		if ( ! $terms || is_wp_error( $terms ) ) { continue; }
		foreach ( $terms as $term ) {
			$groups[ $term->term_id ]['name'] = $term->name;
			$groups[ $term->term_id ]['items'][] = $item;
		}
	}
	uasort( $groups, static function ( $a, $b ) { return strnatcasecmp( $a['name'], $b['name'] ); } );
	return $groups;
}
