<?php
defined( 'ABSPATH' ) || exit;

// Old homepages stored each field directly on the page. Supply the original rows until
// the first builder save, including repeater field keys, image IDs and hand-edited text.
add_filter( 'acf/load_value/key=field_vp_home_sections', static function ( $value, $id, $field ) {
	if ( $value || ! is_numeric( $id ) || metadata_exists( 'post', $id, 'home_sections' ) || metadata_exists( 'post', $id, '_home_sections' ) ) {
		return $value;
	}
	$rows = array();
	$has_content = false;
	foreach ( $field['layouts'] as $layout ) {
		if ( 0 !== strpos( $layout['name'], 'home_' ) ) { continue; }
		$row = array( 'acf_fc_layout' => $layout['name'] );
		foreach ( $layout['sub_fields'] as $sub ) {
			$has_content = $has_content || metadata_exists( 'post', $id, $sub['name'] );
			$row[ $sub['key'] ] = acf_get_value( $id, $sub );
		}
		$rows[] = $row;
	}
	return $has_content ? $rows : $value;
}, 10, 3 );

function vp_home_sections( $id ) {
	return array_values( (array) ( vp_field( 'field_vp_home_sections', $id ) ?: array() ) );
}

function vp_home_section( $name, $id ) {
	foreach ( vp_home_sections( $id ) as $row ) {
		if ( $name === $row['acf_fc_layout'] ) { return $row; }
	}
	return array();
}

function vp_home_button( $row, $name, $style = 'orange' ) {
	get_template_part( 'template-parts/cta', null, array( 'label' => $row[ $name . '_label' ], 'url' => $row[ $name . '_url' ], 'style' => $style, 'loading' => 'hero_cta' === $name ? 'eager' : 'lazy' ) );
}

function vp_render_home( $rows ) {
	$parts = array(
		'home_hero' => 'hero', 'home_highlights' => 'clients', 'home_process' => 'process',
		'home_services' => 'services', 'home_score' => 'stories', 'home_reviews' => 'reviews',
		'home_giving' => 'giving', 'home_articles' => 'articles', 'home_end' => 'closing',
	);
	$names = wp_list_pluck( $rows, 'acf_fc_layout' );
	if ( ! in_array( 'home_hero', $names, true ) ) { echo '<h1 class="sr-only">' . esc_html( get_the_title( get_queried_object_id() ) ) . '</h1>'; }
	$columns = array( 'home_problems', 'home_outcomes' );
	for ( $i = 0, $count = count( $rows ); $i < $count; $i++ ) {
		$row = $rows[ $i ];
		$name = $row['acf_fc_layout'];
		if ( vp_render_component( $row ) ) { continue; }
		if ( in_array( $name, $columns, true ) ) {
			// Keep adjacent challenge and outcome columns together in their chosen order.
			$pair = array( $row );
			$next = $names[ $i + 1 ] ?? '';
			if ( $next !== $name && in_array( $next, $columns, true ) ) { $pair[] = $rows[ ++$i ]; }
			get_template_part( 'template-parts/challenges', null, $pair );
		} elseif ( 'home_faq' === $name ) {
			get_template_part( 'template-parts/components/faq', null, array( 'heading' => $row['faq_title'], 'eyebrow' => $row['faq_eyebrow'], 'items' => $row['faqs'] ) );
		} elseif ( isset( $parts[ $name ] ) ) {
			$row['stories_anchor'] = 'home_score' === $name || ! in_array( 'home_score', $names, true );
			get_template_part( 'template-parts/' . $parts[ $name ], null, $row );
		}
	}
}

add_filter( 'body_class', static function ( $classes ) {
	if ( ( is_front_page() || is_page_template( 'front-page.php' ) ) && 'home_hero' === ( vp_home_sections( get_queried_object_id() )[0]['acf_fc_layout'] ?? '' ) ) { $classes[] = 'has-home-hero'; }
	return $classes;
} );

