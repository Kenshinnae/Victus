<?php
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'style', 'script', 'gallery', 'caption', 'navigation-widgets' ) );
	register_nav_menus( array( 'primary' => 'Header', 'explore' => 'Footer — Explore', 'services' => 'Footer — Our Service', 'legal' => 'Footer — Legal' ) );
} );

add_action( 'init', function () {
	foreach ( array( 'service' => array( 'Services', 'Service', 'dashicons-groups' ), 'case_study' => array( 'Case Studies', 'Case Study', 'dashicons-format-quote' ) ) as $type => $item ) {
		register_post_type( $type, array(
			'labels' => array( 'name' => $item[0], 'singular_name' => $item[1], 'add_new_item' => 'Add ' . $item[1], 'edit_item' => 'Edit ' . $item[1], 'view_item' => 'View ' . $item[1], 'attributes' => $item[1] . ' order' ),
			'public' => true, 'show_ui' => true, 'show_in_rest' => true, 'menu_icon' => $item[2],
			'has_archive' => 'service' === $type ? 'training' : false,
			'rewrite' => array( 'slug' => 'service' === $type ? 'training' : 'case-study', 'with_front' => false ),
			'supports' => array( 'title', 'thumbnail', 'page-attributes', 'revisions' ),
		) );
	}
} );

add_action( 'wp_loaded', function () {
	if ( ! get_option( 'vp_search_routes_v4' ) ) {
		flush_rewrite_rules( false );
		if ( class_exists( 'WPSEO_Sitemaps_Cache' ) ) { WPSEO_Sitemaps_Cache::invalidate( 'testimonial' ); }
		update_option( 'vp_search_routes_v4', 1 );
	}
} );

require_once __DIR__ . '/inc/languages.php';
require_once __DIR__ . '/inc/settings.php';
require_once __DIR__ . '/inc/page-components.php';
require_once __DIR__ . '/inc/page-builder.php';
require_once __DIR__ . '/inc/home-sections.php';
require_once __DIR__ . '/inc/testimonials.php';
require_once __DIR__ . '/inc/section-editor.php';

// These page layouts are edited in ACF. Blog articles retain the block editor.
add_filter( 'use_block_editor_for_post', function ( $enabled, $post ) {
	return 'page' === $post->post_type && ( in_array( $post->ID, array( (int) get_option( 'page_on_front' ), (int) get_option( 'page_for_posts' ) ), true ) || in_array( get_page_template_slug( $post ), array( 'front-page.php', 'template-victus-builder.php', 'page-case-studies.php', 'page-about.php', 'page-blog.php', 'page-free-resources.php', 'page-i2i-live-event.php', 'page-contact-us.php' ), true ) ) ? false : $enabled;
}, 10, 2 );

add_action( 'wp_enqueue_scripts', function () {
	$css = 'assets/css/site.css';
	wp_enqueue_style( 'vp-site', get_theme_file_uri( $css ), array(), filemtime( get_theme_file_path( $css ) ) );
	if ( is_singular( 'service' ) ) {
		$file = 'assets/css/service-detail.css';
		wp_enqueue_style( 'vp-service-detail', get_theme_file_uri( $file ), array( 'vp-site' ), filemtime( get_theme_file_path( $file ) ) );
		if ( in_array( 'comparison', (array) get_post_meta( get_queried_object_id(), 'service_sections', true ), true ) ) {
			$file = 'assets/css/discovery-guide.css';
			wp_enqueue_style( 'vp-discovery-guide', get_theme_file_uri( $file ), array( 'vp-service-detail' ), filemtime( get_theme_file_path( $file ) ) );
			$file = 'assets/js/energy-map.js';
			wp_enqueue_script( 'vp-energy-map', get_theme_file_uri( $file ), array(), filemtime( get_theme_file_path( $file ) ), array( 'strategy' => 'defer', 'in_footer' => true ) );
		}
	}
	$components = array( 'disclosures' );
	if ( is_singular( array( 'service', 'case_study' ) ) ) {
		$file = 'assets/css/case-chart.css';
		wp_enqueue_style( 'vp-case-chart', get_theme_file_uri( $file ), array( 'vp-site' ), filemtime( get_theme_file_path( $file ) ) );
		$components[] = 'case-chart';
	}
	if ( is_singular( 'service' ) ) { $components[] = 'discovery-wheel'; }
	if ( is_page_template( array( 'page-about.php', 'page-blog.php' ) ) || is_singular( 'post' ) || is_home() || is_archive() ) {
		$file = 'assets/css/editorial.css';
		wp_enqueue_style( 'vp-editorial', get_theme_file_uri( $file ), array( 'vp-site' ), filemtime( get_theme_file_path( $file ) ) );
		$components[] = 'editorial';
	}
	if ( is_page_template( array( 'page-i2i-live-event.php', 'page-contact-us.php' ) ) ) {
		$file = 'assets/css/event-contact.css';
		wp_enqueue_style( 'vp-event-contact', get_theme_file_uri( $file ), array( 'vp-site' ), filemtime( get_theme_file_path( $file ) ) );
	}
	if ( is_page_template( 'page-free-resources.php' ) ) {
		$file = 'assets/css/resources.css';
		wp_enqueue_style( 'vp-resources', get_theme_file_uri( $file ), array( 'vp-site' ), filemtime( get_theme_file_path( $file ) ) );
		$components[] = 'resources';
	}
	if ( is_page_template( array( 'page-information.php', 'page-free-resources.php', 'page-contact-us.php' ) ) || is_search() || is_404() || vp_has_form_section() ) {
		$file = 'assets/css/forms-and-pages.css';
		wp_enqueue_style( 'vp-forms-pages', get_theme_file_uri( $file ), array( 'vp-site' ), filemtime( get_theme_file_path( $file ) ) );
	}
	if ( is_singular( 'case_study' ) || is_front_page() || is_page_template( array( 'front-page.php', 'page-case-studies.php' ) ) ) {
		$file = 'assets/css/case-studies.css';
		wp_enqueue_style( 'vp-case-studies', get_theme_file_uri( $file ), array( 'vp-site' ), filemtime( get_theme_file_path( $file ) ) );
		if ( is_page_template( 'page-case-studies.php' ) ) { $components[] = 'case-directory'; }
	}
	if ( is_page() || is_home() || is_singular( 'service' ) ) { $components[] = 'photo-viewer'; }
	if ( is_singular( 'service' ) || is_page_template( 'page-i2i-live-event.php' ) ) { $components[] = 'event-video'; }
	foreach ( $components as $component ) {
		$file = 'assets/js/' . $component . '.js';
		wp_enqueue_script( 'vp-' . $component, get_theme_file_uri( $file ), array(), filemtime( get_theme_file_path( $file ) ), array( 'strategy' => 'defer', 'in_footer' => true ) );
	}
	$js = 'assets/js/site.js';
	wp_enqueue_script( 'vp-site', get_theme_file_uri( $js ), array(), filemtime( get_theme_file_path( $js ) ), array( 'strategy' => 'defer', 'in_footer' => true ) );
} );

require_once __DIR__ . '/inc/view.php';
require_once __DIR__ . '/inc/service-detail.php';
require_once __DIR__ . '/inc/service-builder.php';
require_once __DIR__ . '/inc/case-studies.php';
require_once __DIR__ . '/inc/editorial.php';
require_once __DIR__ . '/inc/event-contact.php';
require_once __DIR__ . '/inc/free-resources.php';
require_once __DIR__ . '/inc/resource-requests.php';
require_once __DIR__ . '/inc/fluent-forms.php';
require_once __DIR__ . '/inc/system-pages.php';
require_once __DIR__ . '/inc/seo.php';
require_once __DIR__ . '/inc/form-privacy.php';
add_filter( 'wp_preload_resources', function ( $resources ) {
	if ( ( is_front_page() || is_page_template( 'front-page.php' ) ) && ( $hero = ( vp_home_section( 'home_hero', get_queried_object_id() )['hero_image'] ?? 0 ) ) ) {
		$src = wp_get_attachment_image_url( $hero, 'full' );
		if ( $src ) {
			$resources[] = array_filter( array(
				'href' => $src, 'as' => 'image', 'fetchpriority' => 'high',
				'imagesrcset' => wp_get_attachment_image_srcset( $hero, 'full' ), 'imagesizes' => '100vw',
			) );
		}
	}
	return $resources;
} );
if ( is_admin() || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
	require_once __DIR__ . '/inc/resource-requests-admin.php';
	require_once __DIR__ . '/inc/service-migration.php';
	require_once __DIR__ . '/inc/import.php';
}
