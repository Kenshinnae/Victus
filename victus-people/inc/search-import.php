<?php
defined( 'ABSPATH' ) || exit;

/** Seed editable Yoast settings once, after the content and permalinks exist. */
function vp_import_search_settings() {
	if ( ! class_exists( 'WPSEO_Options' ) || ! class_exists( 'WPSEO_Meta' ) || get_option( 'vp_search_setup_v1' ) ) { return; }
	$snippets = wp_json_file_decode( get_theme_file_path( 'starter-content/search-snippets.json' ), array( 'associative' => true ) );
	if ( ! $snippets ) { throw new RuntimeException( 'Could not read the English search snippets.' ); }
	// Use the site's actual permalink paths, including the front page and custom post types.
	$ids = get_posts( array( 'post_type' => array( 'page', 'post', 'service', 'case_study' ), 'post_status' => 'publish', 'fields' => 'ids', 'posts_per_page' => -1 ) );
	$types = array( '/about/' => 'AboutPage', '/contact/' => 'ContactPage', '/blog/' => 'CollectionPage', '/case-study/' => 'CollectionPage', '/free-resources/' => 'CollectionPage' );
	$case_seed = wp_json_file_decode( get_theme_file_path( 'starter-content/case-studies.json' ), array( 'associative' => true ) );
	$sample_titles = array();
	foreach ( $case_seed['posts'] ?? array() as $case ) {
		if ( in_array( $case['key'], array( 'study-2', 'study-3', 'study-4' ), true ) ) {
			$sample_titles[ 'post:' . $case['key'] ] = $case['title'];
		}
	}
	$root = trailingslashit( home_url() );
	foreach ( $ids as $id ) {
		$url = get_permalink( $id );
		if ( strpos( $url, $root ) !== 0 ) { continue; }
		$path = '/' . substr( $url, strlen( $root ) );
		if ( isset( $types[ $path ] ) && ! WPSEO_Meta::get_value( 'schema_page_type', $id ) ) {
			WPSEO_Meta::set_value( 'schema_page_type', $types[ $path ], $id );
		}
		foreach ( $snippets[ $path ] ?? array() as $key => $text ) {
			$field = 'description' === $key ? 'metadesc' : 'title';
			if ( '' === WPSEO_Meta::get_value( $field, $id ) ) { WPSEO_Meta::set_value( $field, $text, $id ); }
		}
		if ( 'case_study' === get_post_type( $id ) && '0' === (string) WPSEO_Meta::get_value( 'meta-robots-noindex', $id ) ) {
			$title = get_post_field( 'post_title', $id, 'raw' );
			$key = get_post_meta( $id, '_vp_starter_key', true );
			if ( 0 === stripos( $title, 'Lorem ipsum' ) || $title === ( $sample_titles[ $key ] ?? null ) ) {
				WPSEO_Meta::set_value( 'meta-robots-noindex', '1', $id );
			}
		}
	}
	$options = array(
		'company_name' => 'Victus People', 'website_name' => 'Victus People',
		'title-ptarchive-service' => 'Leadership and Team Training in Thailand %%page%% | Victus People',
		'metadesc-ptarchive-service' => 'Explore Insights Discovery®, high-performing team programmes, leadership development, executive coaching and cross-cultural training with Victus People in Thailand.',
		'title-tax-vp_contributor' => 'Articles by %%term_title%% %%page%% | Victus People',
		'metadesc-tax-vp_contributor' => 'Browse articles and newsletters by %%term_title%% on leadership and team development at Victus People.',
		'title-tax-category' => '%%term_title%% Articles %%page%% | Victus People',
		'metadesc-tax-category' => 'Explore the %%term_title%% archive from Victus People, with articles, interviews and practical ideas for leaders and teams.',
		'title-tax-post_tag' => '%%term_title%% %%page%% | Victus People',
		'metadesc-tax-post_tag' => 'Browse Victus People articles tagged “%%term_title%%” and explore related perspectives on leadership and teamwork.',
		'metadesc-post' => '%%excerpt%%',
	);
	$logo = (int) get_option( 'options_footer_logo' );
	if ( $logo && wp_attachment_is_image( $logo ) && ! WPSEO_Options::get( 'company_logo_id' ) ) {
		$options['company_logo_id'] = $logo;
		$options['company_logo'] = wp_get_attachment_url( $logo );
	}
	foreach ( $options as $key => $value ) {
		$current = WPSEO_Options::get( $key );
		$default = WPSEO_Options::get_default( 'wpseo_titles', $key );
		if ( empty( $current ) || $current === $default ) { WPSEO_Options::set( $key, $value ); }
	}
	// Use the Insights Discovery workshop photograph as the fallback sharing image.
	$manifest = get_option( 'vp_starter_v1_ids', array() );
	$photo = get_post_thumbnail_id( $manifest['post:service-1'] ?? 0 );
	if ( $photo && wp_attachment_is_image( $photo ) && ! WPSEO_Options::get( 'og_default_image' ) ) {
		WPSEO_Options::set( 'og_default_image_id', $photo );
		WPSEO_Options::set( 'og_default_image', wp_get_attachment_url( $photo ) );
	}
	if ( 'Victus people' === get_option( 'blogname' ) ) { update_option( 'blogname', 'Victus People' ); }
	update_option( 'vp_search_setup_v1', 1, false );
}
