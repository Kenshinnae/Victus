<?php
defined( 'ABSPATH' ) || exit;

// Set the template only on the new auto-draft WordPress creates for this shortcut.
add_action( 'load-post-new.php', static function () {
	if ( '1' !== ( $_GET['vp_builder'] ?? '' ) || ! current_user_can( get_post_type_object( 'page' )->cap->create_posts ) ) { return; }
	add_action( 'wp_after_insert_post', static function ( $id, $post, $update ) {
		if ( ! $update && 'page' === $post->post_type && 'auto-draft' === $post->post_status && current_user_can( 'edit_post', $id ) ) {
			add_post_meta( $id, '_wp_page_template', 'template-victus-builder.php', true );
		}
	}, 10, 3 );
} );

// ACF omits hidden rows. Skip incomplete lists before deciding which section
// sits behind the site header or assigning anchors to repeated designs.
function vp_builder_rows() {
	$rows = array();
	foreach ( vp_rows( 'builder_sections' ) as $row ) {
		switch ( $row['acf_fc_layout'] ) {
			case 'common_text':
			case 'common_media':
				if ( empty( $row['image'] ) && empty( $row['heading'] ) && empty( $row['body'] ) ) { continue 2; }
				break;
			case 'common_faq':
				if ( ! $row['items'] ) { continue 2; }
				break;
			case 'common_gallery':
				if ( ! $row['photos'] ) { continue 2; }
				break;
			case 'common_form':
				if ( ! vp_section_form_available( $row ) ) { continue 2; }
				break;
			case 'common_cta':
				if ( ! $row['heading'] && ! $row['accent'] && ! $row['body'] && empty( $row['link']['url'] ) ) { continue 2; }
				break;
			case 'home_highlights':
				if ( ! $row['metrics'] && ! $row['clients'] ) { continue 2; }
				break;
			case 'home_process':
				if ( ! $row['steps'] ) { continue 2; }
				break;
		}
		$rows[] = $row;
	}
	return $rows;
}

add_filter( 'body_class', static function ( $classes ) {
	if ( is_page_template( 'template-victus-builder.php' ) && ! post_password_required() && 'home_hero' === ( vp_builder_rows()[0]['acf_fc_layout'] ?? '' ) ) {
		$classes[] = 'has-home-hero';
	}
	return $classes;
} );

function vp_render_builder( $rows ) {
	$designs = array(
		'home_hero'       => array( 'hero', 'hero-title' ),
		'home_highlights' => array( 'clients', 'clients' ),
		'home_process'    => array( 'process', 'process' ),
		'home_services'   => array( 'services', 'services' ),
		'home_reviews'    => array( 'reviews', 'testimonials' ),
		'home_articles'   => array( 'articles', 'articles' ),
	);
	$counts = array();
	if ( ! in_array( 'home_hero', wp_list_pluck( $rows, 'acf_fc_layout' ), true ) ) {
		echo '<h1 class="wrap vp-landing-title">' . esc_html( get_the_title() ) . '</h1>';
	}
	foreach ( $rows as $row ) {
		$name = $row['acf_fc_layout'];
		// Pasted rich text should not create another page heading.
		if ( in_array( $name, array( 'common_text', 'common_media' ), true ) && ! empty( $row['body'] ) ) {
			$row['body'] = preg_replace( '~<(/?)h1(?=[\s>])~i', '<$1h2', $row['body'] );
		}
		if ( vp_render_component( $row ) || ! isset( $designs[ $name ] ) ) { continue; }
		list( $part, $anchor ) = $designs[ $name ];
		$counts[ $name ] = ( $counts[ $name ] ?? 0 ) + 1;
		$row['section_id'] = 1 === $counts[ $name ] ? $anchor : $anchor . '-' . $counts[ $name ];
		if ( 'hero' === $part ) {
			$row['secondary'] = $counts[ $name ] > 1;
			if ( ! trim( $row['hero_first'] . $row['hero_second'] . $row['hero_accent'] ) ) {
				$row['hero_first'] = get_the_title();
			}
		} elseif ( 'articles' === $part && ! $row['articles'] ) {
			$row['articles'] = get_posts( array( 'suppress_filters' => false, 'post_type' => 'post', 'post_status' => 'publish', 'has_password' => false, 'numberposts' => 6, 'fields' => 'ids' ) );
		}
		get_template_part( 'template-parts/' . $part, null, $row );
	}
}
