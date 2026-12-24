<?php
defined( 'ABSPATH' ) || exit;

function vp_starter_page_url( $key ) {
	$ids = get_option( 'vp_starter_v1_ids', array() );
	$id = vp_language_post( $ids[ $key ] ?? 0 );
	return $id && 'publish' === get_post_status( $id ) ? get_permalink( $id ) : '';
}

// Resolve old public URLs to the actual editable WordPress permalink.
add_action( 'template_redirect', function () {
	if ( ! is_404() || ! in_array( $_SERVER['REQUEST_METHOD'] ?? '', array( 'GET', 'HEAD' ), true ) ) { return; }
	global $wp;
	$aliases = array(
		'contact-us' => 'post:contact-us', 'i2i-live-event' => 'post:i2i-live-event',
		'blogpost' => 'post:blog', '1665-2' => 'post:home',
		'services/insights-discovery' => 'post:service-1', 'services/high-performing-teams' => 'post:service-2',
		'services/leadership-development-training-program' => 'post:service-3', 'services/executive-coaching' => 'post:service-4',
		'services/cross-cultural-training-program' => 'post:service-5',
	);
	$key = $aliases[ trim( $wp->request, '/' ) ] ?? '';
	if ( $key && ( $url = vp_starter_page_url( $key ) ) ) { wp_safe_redirect( $url, 301 ); exit; }
}, 5 );

add_filter( 'acf/load_field/key=field_vp_contact_form_fluent_form', function ( $field ) {
	$field['choices'] = array();
	if ( class_exists( \FluentForm\App\Models\Form::class ) ) {
		foreach ( \FluentForm\App\Models\Form::where( 'status', 'published' )->orderBy( 'title' )->get( array( 'id', 'title' ) ) as $form ) {
			$field['choices'][ $form->id ] = $form->title;
		}
	}
	return $field;
} );
