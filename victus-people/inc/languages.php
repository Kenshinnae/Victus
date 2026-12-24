<?php
defined( 'ABSPATH' ) || exit;

// Polylang is optional. Never change the stored IDs or original English labels.
function vp_language_home() {
	return function_exists( 'pll_home_url' ) && pll_current_language() ? pll_home_url() : home_url( '/' );
}

function vp_language_post( $id ) {
	if ( ! $id || ! function_exists( 'pll_get_post' ) || ! pll_current_language() ) { return $id; }
	$translation = pll_get_post( $id );
	return $translation && 'publish' === get_post_status( $translation ) ? $translation : $id;
}

function vp_ui( $label ) {
	return $label && function_exists( 'pll__' ) ? pll__( $label ) : $label;
}

// Global options can point at a page and at a specific resource inside it.
function vp_language_option_url( $url ) {
	if ( ! function_exists( 'pll_current_language' ) || 'th' !== pll_current_language() || ! $url ) { return $url; }
	$base = trailingslashit( get_option( 'home' ) );
	if ( 0 !== strpos( $url, $base ) || 0 === strpos( $url, content_url( '/' ) ) ) { return $url; }
	$path = trim( substr( $url, strlen( $base ), strcspn( $url, '?#' ) - strlen( $base ) ), '/' );
	if ( ! $path ) { return vp_language_home() . substr( $url, strlen( $base ) ); }
	$page = get_page_by_path( $path, OBJECT, array( 'page' ) );
	$id = $page ? $page->ID : url_to_postid( strtok( $url, '?#' ) );
	$translated = vp_language_post( $id );
	if ( ! $id || $translated === $id ) { return $url; }
	$suffix = substr( $url, strcspn( $url, '?#' ) );
	$suffix = preg_replace_callback( '/([?&]vp_resource_request=)([0-9]+)/', static function ( $match ) {
		return $match[1] . vp_language_post( (int) $match[2] );
	}, $suffix );
	return get_permalink( $translated ) . $suffix;
}

function vp_language_switcher() {
	$languages = function_exists( 'pll_the_languages' ) ? pll_the_languages( array(
		'raw' => 1, 'hide_if_empty' => 0, 'hide_if_no_translation' => 0,
	) ) : array();
	$current = function_exists( 'pll_current_language' ) ? pll_current_language() : 'en';
	foreach ( array( 'en' => 'English', 'th' => 'Thai' ) as $code => $label ) {
		$language = $languages[ $code ] ?? array();
		if ( $code === ( $current ?: 'en' ) ) {
			echo '<span lang="' . esc_attr( $code ) . '" aria-current="true">' . esc_html( $label ) . '</span>';
		} elseif ( ! empty( $language['url'] ) && empty( $language['no_translation'] ) ) {
			echo '<a hreflang="' . esc_attr( $code ) . '" href="' . esc_url( $language['url'] ) . '">' . esc_html( $label ) . '</a>';
		} else {
			echo '<span aria-disabled="true">' . esc_html( $label ) . '</span>';
		}
	}
}

function vp_shared_labels() {
	return array(
		'header_cta_label' => '', 'footer_description' => '', 'address' => '', 'copyright' => '',
		'footer_explore_title' => 'Explore', 'footer_services_title' => 'Our Service',
		'footer_contact_title' => 'Let’s connect',
	);
}

add_action( 'admin_init', static function () {
	if ( ! function_exists( 'pll_register_string' ) ) { return; }
	foreach ( vp_shared_labels() as $name => $fallback ) {
		$label = get_option( 'options_' . $name ) ?: $fallback;
		if ( $label ) { pll_register_string( $name, $label, 'Victus People', true ); }
	}
	foreach ( array(
		'All Articles', 'Load more articles', 'Our Resources', 'Free resource', 'Download', 'Our services',
		'Table of Contents', 'Email', 'Phone', 'Learn more', 'Our purpose', 'Client satisfaction',
		'Full Name', 'Company / Brand', 'Phone Number', 'Message', 'Service of Interest',
		'Submit Request', 'Email address', 'Your Email....',
	) as $label ) {
		pll_register_string( $label, $label, 'Victus People' );
	}
} );

// Use the same Fluent Forms submission, validation and privacy configuration in both languages.
function vp_form_labels( $field, $form ) {
	if ( ! function_exists( 'pll_current_language' ) || 'th' !== pll_current_language() ||
		! in_array( (int) $form->id, array( vp_form_id( 'contact' ), vp_form_id( 'download' ) ), true ) ) {
		return $field;
	}
	if ( ! empty( $field['settings']['label'] ) ) {
		$field['settings']['label'] = vp_ui( $field['settings']['label'] );
	}
	if ( ! empty( $field['attributes']['placeholder'] ) ) {
		$field['attributes']['placeholder'] = vp_ui( $field['attributes']['placeholder'] );
	}
	if ( ! empty( $field['settings']['button_ui']['text'] ) ) {
		$field['settings']['button_ui']['text'] = vp_ui( $field['settings']['button_ui']['text'] );
	}
	return $field;
}

foreach ( array( 'input_text', 'input_email', 'textarea', 'select', 'button' ) as $vp_element ) {
	add_filter( 'fluentform/rendering_field_data_' . $vp_element, 'vp_form_labels', 15, 2 );
}
unset( $vp_element );
