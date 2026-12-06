<?php
defined( 'ABSPATH' ) || exit;

// These illustrations belong to the editor. Public templates always render their own content.
add_action( 'acf/input/admin_enqueue_scripts', static function () {
	if ( ! is_admin() ) { return; }
	$screen = get_current_screen();
	if ( ! $screen ) { return; }
	$settings = 'toplevel_page_vp-settings' === $screen->id;
	if ( ! $settings && ( 'post' !== $screen->base || ! in_array( $screen->post_type, array( 'page', 'service', 'case_study', 'vp_resource' ), true ) ) ) { return; }

	$script = 'assets/js/section-editor.js';
	$style  = 'assets/css/section-editor.css';
	$images = 'assets/images/section-examples';
	$names  = array_map( static function ( $file ) { return basename( $file, '.webp' ); }, glob( get_theme_file_path( $images ) . '/*.webp' ) ?: array() );
	wp_enqueue_style( 'vp-section-editor', get_theme_file_uri( $style ), array(), filemtime( get_theme_file_path( $style ) ) );
	wp_enqueue_script( 'vp-section-editor', get_theme_file_uri( $script ), array( 'acf-input' ), filemtime( get_theme_file_path( $script ) ), true );
	wp_enqueue_style( 'vp-field-editor', get_theme_file_uri( 'assets/css/field-editor.css' ), array( 'vp-section-editor' ), filemtime( get_theme_file_path( 'assets/css/field-editor.css' ) ) );
	wp_enqueue_script( 'vp-field-editor', get_theme_file_uri( 'assets/js/field-editor.js' ), array( 'vp-section-editor' ), filemtime( get_theme_file_path( 'assets/js/field-editor.js' ) ), true );
	wp_add_inline_script( 'vp-section-editor', 'window.vpSectionExamples = ' . wp_json_encode( array(
		'base' => trailingslashit( get_theme_file_uri( $images ) ),
		'names' => array_values( $names ),
		'palettes' => vp_component_palettes(),
	) ) . ';', 'before' );
} );


add_action( 'wp_dashboard_setup', static function () {
	if ( current_user_can( 'edit_pages' ) || current_user_can( 'edit_posts' ) ) {
		wp_add_dashboard_widget( 'vp_content_shortcuts', 'Edit website content', 'vp_content_shortcuts', null, null, 'normal', 'high' );
	}
} );

function vp_content_shortcuts() {
	$templates = array(
		'page-about.php'          => 'About Us',
		'page-i2i-live-event.php' => 'i2i Live Event',
		'page-contact-us.php'     => 'Contact Us',
		'page-case-studies.php'   => 'Case Study',
		'page-free-resources.php' => 'Free Resources',
		'page-blog.php'           => 'Blog',
	);
	$ids = array();
	if ( current_user_can( 'edit_pages' ) ) {
		$ids['home'] = (int) get_option( 'page_on_front' );
		$pages = get_posts( array(
			'post_type' => 'page', 'post_status' => 'publish', 'numberposts' => -1,
			'meta_key' => '_wp_page_template', 'meta_value' => array_keys( $templates ), 'meta_compare' => 'IN',
			'orderby' => 'ID', 'order' => 'ASC', 'update_post_term_cache' => false,
		) );
		foreach ( $pages as $page ) {
			$template = get_page_template_slug( $page );
			if ( ! isset( $ids[ $template ] ) ) { $ids[ $template ] = $page->ID; }
		}
		$blog = (int) get_option( 'page_for_posts' );
		if ( $blog ) { $ids['page-blog.php'] = $blog; }
	}
	$page_links = array();
	foreach ( array( 'home' => 'Homepage' ) + $templates as $template => $label ) {
		$id = $ids[ $template ] ?? 0;
		if ( $id && current_user_can( 'edit_post', $id ) ) { $page_links[ $label ] = get_edit_post_link( $id, 'raw' ); }
	}
	$items = array();
	foreach ( array( 'service' => 'Services', 'case_study' => 'Case studies', 'testimonial' => 'Testimonials', 'vp_resource' => 'Downloadable resources', 'post' => 'Blog articles' ) as $type => $label ) {
		$object = get_post_type_object( $type );
		if ( $object && current_user_can( $object->cap->edit_posts ) ) {
			$items[ $label ] = 'post' === $type ? admin_url( 'edit.php' ) : add_query_arg( 'post_type', $type, admin_url( 'edit.php' ) );
		}
	}
	foreach ( array( 'Edit a page layout' => $page_links, 'Add or edit individual items' => $items ) as $heading => $links ) {
		if ( ! $links ) { continue; }
		echo '<h3>' . esc_html( $heading ) . '</h3><ul class="ul-disc">';
		foreach ( $links as $label => $url ) {
			echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
		}
		echo '</ul>';
	}
	if ( function_exists( 'acf_add_options_page' ) && current_user_can( 'edit_theme_options' ) ) {
		echo '<p><a href="' . esc_url( admin_url( 'admin.php?page=vp-settings' ) ) . '">Edit the header, footer and contact details</a></p>';
	}
}

