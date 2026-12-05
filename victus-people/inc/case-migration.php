<?php
defined( 'ABSPATH' ) || exit;

// Read saved values (including disabled rows) without depending on the retired flexible field.
function vp_case_old_fields( $id, $prefix, $fields ) {
	$row = array();
	foreach ( $fields as $field ) {
		$name = $field['name'];
		$key = $prefix . '_' . $name;
		if ( ! metadata_exists( 'post', $id, $key ) ) { continue; }
		$value = get_post_meta( $id, $key, true );
		if ( 'repeater' === $field['type'] ) {
			$items = array();
			for ( $i = 0; $i < (int) $value; $i++ ) {
				$items[] = vp_case_old_fields( $id, $key . '_' . $i, $field['sub_fields'] );
			}
			$value = $items;
		}
		$row[ $name ] = $value;
	}
	return $row;
}

function vp_case_migrate_story( $id ) {
	$layouts = get_post_meta( $id, 'case_sections', true );
	if ( ! is_array( $layouts ) ) {
		// Cases created before the section builder displayed a title and either a quote or a summary.
		$layouts = metadata_exists( 'post', $id, '_case_sections' ) ? array() : array( 'introduction', get_post_meta( $id, 'quote', true ) ? 'testimonial' : 'metrics' );
	}
	$meta = get_post_meta( $id, '_case_sections_layout_meta', true );
	$disabled = array_map( 'intval', $meta['disabled'] ?? array() );
	foreach ( vp_case_story_order() as $section ) {
		$name = 'case_' . $section;
		if ( metadata_exists( 'post', $id, '_' . $name ) ) { continue; }
		$key = 'field_vp_case_' . $name;
		$matches = array_keys( $layouts, $section, true );
		$testimonial = 'quotation' === $section && ! $matches && in_array( 'testimonial', $layouts, true );
		if ( $testimonial ) { $matches = array_keys( $layouts, 'testimonial', true ); }
		$enabled = array_diff( $matches, $disabled );
		if ( ! $matches ) {
			// Only these two layouts can display fallback content when their inputs are empty.
			if ( in_array( $section, array( 'introduction', 'metrics' ), true ) ) { update_field( $key, array( 'visible' => 0 ), $id ); }
			continue;
		}

		$index = $enabled ? reset( $enabled ) : reset( $matches );
		$prefix = 'case_sections_' . $index;
		$field = acf_get_field( $key );
		$row = $testimonial ? vp_case_original_quotation( $id ) : vp_case_old_fields( $id, $prefix, $field['sub_fields'] );
		if ( 'findings' === $section ) {
			$count = (int) get_post_meta( $id, $prefix . '_energies', true );
			for ( $i = 0; $i < $count; $i++ ) {
				$energy = $prefix . '_energies_' . $i;
				$colour = get_post_meta( $id, $energy . '_energy', true );
				if ( in_array( $colour, array( 'red', 'blue', 'yellow', 'green' ), true ) ) {
					$row[ $colour ] = get_post_meta( $id, $energy . '_people', true );
				}
			}
		}
		$row['visible'] = $enabled ? 1 : 0;
		update_field( $key, $row, $id );
	}
}

add_action( 'wp_loaded', static function () {
	if ( get_option( 'vp_fixed_case_fields_v1' ) || ! function_exists( 'acf_get_field' ) ) { return; }
	global $wpdb;
	$lock = 'vp_cases_' . md5( DB_NAME . $wpdb->prefix );
	if ( '1' !== (string) $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, 0)', $lock ) ) ) { return; }
	try {
		$ids = get_posts( array(
			'post_type' => 'case_study', 'post_status' => array_keys( get_post_stati() ),
			'posts_per_page' => -1, 'fields' => 'ids',
			'meta_query' => array(
				'relation' => 'OR',
				array( 'key' => '_case_sections', 'compare' => 'EXISTS' ),
				array( 'key' => 'quote', 'compare' => 'EXISTS' ),
			),
		) );
		foreach ( $ids as $id ) { vp_case_migrate_story( $id ); }
		update_option( 'vp_fixed_case_fields_v1', 1, false );
	} finally {
		$wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) );
	}
} );
