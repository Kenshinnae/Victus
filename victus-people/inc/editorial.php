<?php
defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	foreach ( array( 'about', 'blog', 'resources', 'event', 'contact', 'home', 'extra', 'builder' ) as $page ) {
		register_post_meta( 'page', '_' . $page . '_sections_layout_meta', array(
			'type' => 'object', 'single' => true, 'show_in_rest' => false, 'revisions_enabled' => true,
		) );
	}
	register_taxonomy( 'vp_contributor', 'post', array(
		'labels' => array( 'name' => 'Guest authors', 'singular_name' => 'Guest author', 'add_new_item' => 'Add guest author' ),
		'public' => true, 'show_ui' => true, 'show_in_rest' => true,
		'rewrite' => array( 'slug' => 'contributors', 'with_front' => false ),
		'description' => 'For guest bylines, add the author’s name, biography and portrait here.',
	) );
}, 20 );

add_action( 'acf/init', function () {
	acf_add_local_field_group( array(
		'key' => 'group_vp_author', 'title' => 'Guest author portrait',
		'fields' => array( array( 'key' => 'field_vp_author_portrait', 'name' => 'portrait', 'label' => 'Portrait', 'type' => 'image', 'return_format' => 'id' ) ),
		'location' => array( array( array( 'param' => 'taxonomy', 'operator' => '==', 'value' => 'vp_contributor' ) ) ),
	) );
	acf_add_local_field_group( array(
		'key' => 'group_vp_article_cover', 'title' => 'Article cover', 'position' => 'side',
		'fields' => array( array( 'key' => 'field_vp_post_cover', 'name' => 'article_cover', 'label' => 'Wide cover (optional)', 'type' => 'image', 'return_format' => 'id', 'instructions' => 'The featured image appears on cards and is also used here unless you choose a separate cover.' ) ),
		'location' => array( array( array( 'param' => 'post_type', 'operator' => '==', 'value' => 'post' ) ) ),
	) );
} );

function vp_blog_page_id() {
	$manifest = get_option( 'vp_starter_v1_ids', array() );
	return (int) vp_language_post( get_option( 'page_for_posts' ) ?: ( $manifest['post:blog'] ?? 0 ) );
}

function vp_editorial_sections( $kind, $id ) {
	$key = $kind . '_sections';
	$rows = $id ? (array) ( vp_field( $key, $id ) ?: array() ) : array();
	if ( 'blog' === $kind && ! $rows && ( ! $id || ! metadata_exists( 'post', $id, '_' . $key ) ) ) {
		$rows = array( array( 'acf_fc_layout' => 'blog_hero', 'heading' => $id ? get_the_title( $id ) : 'Blog' ), array( 'acf_fc_layout' => 'articles', 'heading' => 'Our Articles' ) );
	}
	$hero = array_search( $kind . '_hero', wp_list_pluck( $rows, 'acf_fc_layout' ), true );
	if ( false === $hero ) { echo '<h1 class="sr-only">' . esc_html( $id ? get_the_title( $id ) : 'Blog' ) . '</h1>'; }
	foreach ( $rows as $index => $row ) {
		if ( vp_render_component( $row ) ) { continue; }
		$row['primary'] = $index === $hero;
		$row['index'] = $index;
		$row['page_id'] = $id;
		get_template_part( 'template-parts/editorial/' . sanitize_key( $row['acf_fc_layout'] ), null, $row );
	}
}

function vp_editorial_title( $row ) {
	$tag = ! empty( $row['primary'] ) ? 'h1' : 'h2';
	echo '<' . $tag . '>' . vp_case_lines( $row['heading'] ?? '' );
	if ( ! empty( $row['accent'] ) ) { echo ' <em>' . vp_case_lines( $row['accent'] ) . '</em>'; }
	echo '</' . $tag . '>';
}

function vp_blog_query_number( $name ) {
	return isset( $_GET[ $name ] ) && is_scalar( $_GET[ $name ] ) ? absint( wp_unslash( $_GET[ $name ] ) ) : 0;
}

// Preserve the embedded video and its start time without requiring an oEmbed network request.
add_filter( 'pre_render_block', static function ( $html, $block ) {
	if ( null !== $html || 'core/embed' !== $block['blockName'] || ! is_singular( 'post' ) ) { return $html; }
	$url = $block['attrs']['url'] ?? '';
	$video = vp_event_youtube_id( $url );
	if ( ! $video ) { return $html; }
	parse_str( wp_parse_url( $url, PHP_URL_QUERY ) ?: '', $query );
	$src = 'https://www.youtube-nocookie.com/embed/' . $video;
	if ( preg_match( '/^(\d+)s?$/', (string) ( $query['t'] ?? $query['start'] ?? '' ), $match ) ) {
		$src = add_query_arg( 'start', absint( $match[1] ), $src );
	}
	return '<figure class="wp-block-embed"><iframe loading="lazy" title="' . esc_attr( 'Video — ' . get_the_title() ) . '" src="' . esc_url( $src ) . '" referrerpolicy="strict-origin-when-cross-origin" allow="encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe></figure>';
}, 10, 2 );
