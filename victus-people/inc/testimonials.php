<?php
defined( 'ABSPATH' ) || exit;

add_action( 'init', static function () {
	register_post_type( 'testimonial', array(
		'labels' => array( 'name' => 'Testimonials', 'singular_name' => 'Testimonial', 'add_new_item' => 'Add testimonial', 'edit_item' => 'Edit testimonial', 'attributes' => 'Testimonial order', 'featured_image' => 'Author portrait', 'set_featured_image' => 'Set author portrait' ),
		'public' => true, 'show_in_rest' => true, 'has_archive' => false, 'show_in_nav_menus' => false,
		'menu_icon' => 'dashicons-format-quote', 'rewrite' => array( 'slug' => 'testimonials', 'with_front' => false ),
		'supports' => array( 'title', 'thumbnail', 'page-attributes', 'revisions' ),
	) );
} );

function vp_home_carousel_posts( $type, $selection ) {
	$args = array( 'post_type' => $type, 'post_status' => 'publish', 'has_password' => false, 'numberposts' => -1, 'fields' => 'ids', 'orderby' => array( 'menu_order' => 'ASC', 'ID' => 'ASC' ) );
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
add_filter( 'post_type_link', static function ( $url, $post, $leavename ) {
	if ( 'testimonial' === $post->post_type && get_option( 'permalink_structure' ) && vp_is_legacy_interview( $post->ID ) ) {
		return home_url( user_trailingslashit( '/case-study/' . ( $leavename ? '%testimonial%' : $post->post_name ) ) );
	}
	return $url;
}, 10, 3 );
add_filter( 'request', static function ( $vars ) {
	if ( ! empty( $vars['case_study'] ) && ! get_page_by_path( $vars['case_study'], OBJECT, array( 'case_study' ) ) ) {
		$review = get_page_by_path( $vars['case_study'], OBJECT, array( 'testimonial' ) );
		if ( $review && vp_is_legacy_interview( $review->ID ) ) {
			unset( $vars['case_study'] );
			$vars['post_type'] = 'testimonial';
			$vars['testimonial'] = $review->post_name;
			$vars['name'] = $review->post_name;
		}
	}
	return $vars;
} );

// Migrate saved builders only when they still use the old sequence. Move the row
// references, including invisible rows and their ACF field keys, as one transaction.
function vp_move_home_reviews( $page ) {
	global $wpdb;
	$rows = get_post_meta( $page, 'home_sections', true );
	if ( ! is_array( $rows ) ) { return; }
	$i = array_search( 'home_reviews', $rows, true );
	if ( false === $i || array_slice( $rows, $i, 3 ) !== array( 'home_reviews', 'home_giving', 'home_articles' ) ) { return; }

	$positions = array( $i => $i + 2, $i + 1 => $i, $i + 2 => $i + 1 );
	$wpdb->query( 'START TRANSACTION' );
	try {
		$values = $wpdb->get_results( $wpdb->prepare( "SELECT meta_id, meta_key FROM $wpdb->postmeta WHERE post_id = %d FOR UPDATE", $page ) );
		foreach ( $values as $value ) {
			if ( preg_match( '/^(_?home_sections_)(\d+)(_.*)$/', $value->meta_key, $m ) && isset( $positions[ $m[2] ] ) ) {
				if ( false === $wpdb->update( $wpdb->postmeta, array( 'meta_key' => $m[1] . $positions[ $m[2] ] . $m[3] ), array( 'meta_id' => $value->meta_id ) ) ) { throw new RuntimeException( 'Could not move homepage fields.' ); }
			}
		}
		$meta = get_post_meta( $page, '_home_sections_layout_meta', true );
		if ( ! empty( $meta['disabled'] ) ) {
			foreach ( $meta['disabled'] as &$index ) { $index = $positions[ $index ] ?? $index; }
			unset( $index );
		}
		if ( ! empty( $meta['renamed'] ) ) {
			$names = array();
			foreach ( $meta['renamed'] as $index => $label ) { $names[ $positions[ $index ] ?? $index ] = $label; }
			$meta['renamed'] = $names;
		}
		if ( is_array( $meta ) ) { update_post_meta( $page, '_home_sections_layout_meta', $meta ); }
		array_splice( $rows, $i, 3, array( 'home_giving', 'home_articles', 'home_reviews' ) );
		if ( ! update_post_meta( $page, 'home_sections', $rows ) ) { throw new RuntimeException( 'Could not save homepage order.' ); }
		$wpdb->query( 'COMMIT' );
	} catch ( Throwable $error ) {
		$wpdb->query( 'ROLLBACK' );
		throw $error;
	} finally {
		clean_post_cache( $page );
	}
}

function vp_case_contains_only_interview( $case ) {
	if ( $case->post_content || $case->post_excerpt ) { return false; }
	$id = $case->ID;
	$layouts = (array) get_post_meta( $id, 'case_sections', true );
	if ( array_diff( $layouts, array( '', 'introduction', 'quotation', 'testimonial' ) ) ) { return false; }
	$original = vp_case_original_quotation( $id );
	foreach ( get_post_meta( $id ) as $name => $values ) {
		if ( '' === $values[0] || '_' === $name[0] ) { continue; }
		if ( in_array( $name, array( 'context', 'summary', 'metric_prefix', 'metric_value', 'metric_caption' ), true ) ) { return false; }
		if ( 0 !== strpos( $name, 'case_' ) || in_array( $name, array( 'case_cta_label', 'case_cta_url', 'case_sections' ), true ) ) { continue; }
		if ( in_array( $name, array( 'case_quotation_quote', 'case_quotation_author' ), true ) && $values[0] === $original[ substr( $name, 15 ) ] ) { continue; }
		if ( preg_match( '/^case_(.+)_visible$/', $name, $match ) && (int) $values[0] === (int) in_array( $match[1], array( 'introduction', 'quotation' ), true ) ) { continue; }
		return false;
	}
	return true;
}

function vp_migrate_testimonials() {
	if ( get_option( 'vp_testimonial_cpt_v1' ) ) { return; }
	global $wpdb;
	$lock = 'vp_reviews_' . md5( DB_NAME . $wpdb->prefix );
	if ( '1' !== (string) $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, 0)', $lock ) ) ) { return; }
	try {
		if ( get_option( 'vp_testimonial_cpt_v1' ) ) { return; }
		$cases = get_posts( array( 'post_type' => 'case_study', 'post_status' => array_keys( get_post_stati() ), 'numberposts' => -1, 'meta_key' => 'quote' ) );
		$copies = array();
		foreach ( $cases as $case ) {
			$id = $case->ID;
			if ( '' === trim( (string) get_post_meta( $id, 'quote', true ) ) ) { continue; }
			// Keep mixed cases and their editorial content in place. Only the original
			// interview-only records move with their IDs, images and relationships intact.
			if ( vp_is_legacy_interview( $id ) && vp_case_contains_only_interview( $case ) ) {
				if ( is_wp_error( wp_update_post( array( 'ID' => $id, 'post_type' => 'testimonial' ), true ) ) ) { return; }
				continue;
			}
			$existing = get_posts( array( 'post_type' => 'testimonial', 'post_status' => array_keys( get_post_stati() ), 'meta_key' => '_vp_source_case', 'meta_value' => $id, 'fields' => 'ids', 'numberposts' => 1 ) );
			if ( $existing ) { $copies[ $id ] = $existing[0]; continue; }
			$fields = array( '_vp_source_case' => $id, '_thumbnail_id' => get_post_thumbnail_id( $id ) );
			foreach ( array( 'quote', 'person', 'position', 'logo', 'case_cta_label', 'case_cta_url' ) as $name ) {
				$fields[ $name ] = get_post_meta( $id, $name, true );
				$fields[ '_' . $name ] = 'field_vp_case_' . $name;
			}
			$copy = wp_insert_post( wp_slash( array( 'post_type' => 'testimonial', 'post_title' => $fields['person'] ?: $case->post_title,
				'post_status' => $case->post_status, 'post_password' => $case->post_password, 'post_author' => $case->post_author, 'menu_order' => $case->menu_order, 'meta_input' => $fields ) ), true );
			if ( is_wp_error( $copy ) ) { return; }
			$copies[ $id ] = $copy;
		}
		$pages = get_posts( array( 'post_type' => 'page', 'post_status' => array_keys( get_post_stati() ), 'numberposts' => -1, 'fields' => 'ids' ) );
		foreach ( $pages as $page ) {
			vp_move_home_reviews( $page );
			if ( ! $copies ) { continue; }
			foreach ( (array) get_post_meta( $page, 'event_sections', true ) as $i => $layout ) {
				if ( 'event_reviews' !== $layout ) { continue; }
				$key = "event_sections_{$i}_stories";
				$old = get_post_meta( $page, $key, true );
				if ( is_array( $old ) ) { update_post_meta( $page, $key, array_map( static function ( $id ) use ( $copies ) { return $copies[ $id ] ?? $id; }, $old ) ); }
			}
		}
		flush_rewrite_rules( false );
		update_option( 'vp_testimonial_cpt_v1', 1, false );
	} catch ( RuntimeException $error ) {
		error_log( 'Victus testimonial migration: ' . $error->getMessage() );
	} finally {
		$wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) );
	}
}
add_action( 'wp_loaded', 'vp_migrate_testimonials', 20 );
