<?php
defined( 'ABSPATH' ) || exit;

// An existing page-specific equivalent keeps its fields and saved content.
function vp_component_palettes() {
	$native = array(
		'home_sections'      => array( 'faq' => 'home_faq', 'cta' => 'home_end' ),
		'service_sections'   => array( 'faq' => 'faq', 'text' => 'editorial', 'gallery' => 'gallery' ),
		'directory_sections' => array( 'cta' => 'closing' ),
		'event_sections'     => array( 'faq' => 'event_faq', 'cta' => 'event_closing' ),
		'about_sections'     => array(), 'contact_sections' => array(), 'blog_sections' => array(),
		'resources_sections' => array(), 'extra_sections' => array(), 'builder_sections' => array(),
	);
	$common = array(
		'faq' => 'common_faq', 'text' => 'common_text', 'media' => 'common_media',
		'gallery' => 'common_gallery', 'cta' => 'common_cta', 'form' => 'common_form',
	);
	return array_map( static function ( $overrides ) use ( $common ) { return array_replace( $common, $overrides ); }, $native );
}

function vp_component_schema() {
	$heading = array( 'name' => 'heading', 'label' => 'Heading', 'type' => 'text' );
	$body = array( 'name' => 'body', 'label' => 'Text', 'type' => 'wysiwyg', 'tabs' => 'visual', 'toolbar' => 'basic', 'media_upload' => 0, 'delay' => 1 );
	return array(
		'faq' => array( 'label' => 'Frequently asked questions', 'fields' => array(
			$heading + array( 'default_value' => 'Frequently asked questions' ),
			array( 'name' => 'items', 'label' => 'Questions and answers', 'type' => 'repeater', 'layout' => 'block', 'button_label' => 'Add question',
				'sub_fields' => array(
					array( 'name' => 'question', 'label' => 'Question', 'type' => 'text', 'required' => 1 ),
					array( 'name' => 'answer', 'label' => 'Answer', 'type' => 'textarea', 'rows' => 3, 'required' => 1 ),
				),
			),
		) ),
		'text' => array( 'label' => 'Text section', 'fields' => array( $heading, $body ) ),
		'media' => array( 'label' => 'Text and image', 'fields' => array( $heading, $body,
			array( 'name' => 'image', 'label' => 'Image', 'type' => 'image', 'return_format' => 'id', 'preview_size' => 'medium' ),
			array( 'name' => 'image_side', 'label' => 'Image position on desktop', 'type' => 'button_group', 'choices' => array( 'left' => 'Left', 'right' => 'Right' ), 'default_value' => 'right' ),
		) ),
		'gallery' => array( 'label' => 'Photo gallery', 'fields' => array( $heading,
			array( 'name' => 'photos', 'label' => 'Photos', 'type' => 'gallery', 'return_format' => 'id', 'preview_size' => 'medium', 'instructions' => 'Drag photos into display order. Visitors can select a photo to enlarge it.' ),
		) ),
		'form' => array( 'label' => 'Form', 'fields' => array(
			array( 'name' => 'heading', 'label' => 'Heading', 'type' => 'textarea', 'rows' => 2, 'placeholder' => 'Heading (optional)' ),
			array( 'name' => 'subheading', 'label' => 'Subheading', 'type' => 'textarea', 'rows' => 2, 'placeholder' => 'Subheading (optional)' ),
			array( 'name' => 'section_form', 'label' => 'Fluent Forms', 'type' => 'select', 'ui' => 1, 'allow_null' => 1,
				'choices' => array(), 'placeholder' => 'Choose a form', 'return_format' => 'value' ),
		) ),
		'cta' => array( 'label' => 'Call to action', 'fields' => array( $heading,
			array( 'name' => 'accent', 'label' => 'Highlighted words after the heading', 'type' => 'text' ),
			array( 'name' => 'body', 'label' => 'Short description', 'type' => 'textarea', 'rows' => 2 ),
			array( 'name' => 'link', 'label' => 'Button', 'type' => 'link', 'return_format' => 'array', 'instructions' => 'Choose a destination and enter the button text.' ),
		) ),
	);
}

function vp_component_fields( $fields, $prefix ) {
	foreach ( $fields as &$field ) {
		$field['key'] = $prefix . '_' . $field['name'];
		if ( 'image_side' === $field['name'] ) {
			// Without a photo this section renders as text, with no image column.
			$field['conditional_logic'] = array( array(
				array( 'field' => $prefix . '_image', 'operator' => '!=empty', 'value' => '' ),
			) );
		}
		if ( isset( $field['sub_fields'] ) ) {
			$field['sub_fields'] = vp_component_fields( $field['sub_fields'], $field['key'] );
		}
	}
	return $fields;
}

// Expand once as ACF registers each local JSON group, before it extracts subfields.
// Every placement has stable field keys for the editor, AJAX, revisions and saving.
add_filter( 'acf/prepare_field_for_import/type=flexible_content', static function ( $field ) {
	if ( 0 !== strpos( $field['key'] ?? '', 'field_vp_' ) ) { return $field; }
	$palette = vp_component_palettes()[ $field['name'] ] ?? array();
	if ( ! $palette ) { return $field; }
	foreach ( vp_component_schema() as $type => $component ) {
		$name = 'common_' . $type;
		if ( $palette[ $type ] !== $name ) { continue; }
		$key = 'layout_vp_' . $field['name'] . '_' . $name;
		$field['layouts'][ $key ] = array(
			'key' => $key, 'name' => $name, 'label' => $component['label'], 'display' => 'block',
			'sub_fields' => vp_component_fields( $component['fields'], 'field_vp_' . $field['name'] . '_' . $type ),
		);
	}
	return $field;
}, 5 );

// Return true for a shared row even if the editor has left its content empty.
function vp_render_component( $row ) {
	$name = $row['acf_fc_layout'] ?? '';
	if ( 0 !== strpos( $name, 'common_' ) ) { return false; }
	if ( 'common_form' === $name ) {
		static $forms = 0;
		if ( ! vp_section_form_available( $row ) ) { return true; }
		$row['section_id'] = 1 === ++$forms ? 'form' : 'form-' . $forms;
	}
	get_template_part( 'template-parts/components/' . sanitize_key( substr( $name, 7 ) ), null, $row );
	return true;
}

function vp_extra_sections() {
	foreach ( vp_rows( 'extra_sections' ) as $row ) { vp_render_component( $row ); }
}

