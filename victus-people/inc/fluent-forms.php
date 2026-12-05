<?php
defined( 'ABSPATH' ) || exit;

use FluentForm\App\Models\Form;
use FluentForm\App\Models\FormMeta;

function vp_form_id( $key ) {
	$ids = get_option( 'vp_fluent_forms', array() );
	return absint( $ids[ $key ] ?? 0 );
}

// Called under the starter import lock. Only seed new forms; the builder owns subsequent edits.
function vp_install_fluent_forms() {
	if ( ! class_exists( Form::class ) ) { throw new RuntimeException( 'Install and activate Fluent Forms (free), then run the starter import again.' ); }
	$forms = json_decode( file_get_contents( get_theme_file_path( 'starter-content/fluent-forms.json' ) ), true, 512, JSON_THROW_ON_ERROR );
	$ids = get_option( 'vp_fluent_forms', array() );
	foreach ( $forms as $spec ) {
		$key = $spec['slug'];
		if ( isset( $ids[ $key ] ) ) { continue; }
		$confirmation = $spec['confirmation'];
		$recipient = vp_field( 'email', 'option' );
		if ( 'contact' === $key ) {
			$manifest = get_option( 'vp_starter_v1_ids', array() );
			$rows = get_field( 'contact_sections', $manifest['post:contact-us'] ?? 0 ) ?: array();
			foreach ( $rows as $index => $row ) {
				if ( 'contact_form' !== $row['acf_fc_layout'] ) { continue; }
				// Existing ACF content can already have custom copy and a delivery address.
				$row += array( 'form_copy' => array(), 'consent' => '', 'success' => '', 'button' => '', 'recipient' => '' );
				$page_id = $manifest['post:contact-us'];
				$prefix = 'contact_sections_' . $index . '_';
				foreach ( array( 'button', 'recipient', 'success', 'consent' ) as $key_name ) {
					if ( metadata_exists( 'post', $page_id, $prefix . $key_name ) ) { $row[ $key_name ] = get_post_meta( $page_id, $prefix . $key_name, true ); }
				}
				$copy = $row['form_copy'] ?: array();
				foreach ( array( 'full_name', 'company', 'email', 'phone', 'service', 'message' ) as $input ) {
					foreach ( array( 'label', 'placeholder' ) as $item ) {
						$name = $input . '_' . $item;
						if ( metadata_exists( 'post', $page_id, $prefix . 'form_copy_' . $name ) ) {
							$copy[ $name ] = get_post_meta( $page_id, $prefix . 'form_copy_' . $name, true );
						}
					}
				}
				$apply_copy = static function ( &$fields ) use ( &$apply_copy, $copy, $row ) {
					foreach ( $fields as &$field ) {
						if ( ! empty( $field['columns'] ) ) {
							foreach ( $field['columns'] as &$column ) { $apply_copy( $column['fields'] ); }
							unset( $column );
							continue;
						}
						$name = $field['attributes']['name'];
						if ( ! empty( $copy[ $name . '_label' ] ) ) { $field['settings']['label'] = $copy[ $name . '_label' ]; }
						if ( isset( $copy[ $name . '_placeholder' ] ) ) {
							if ( 'select' === $field['element'] ) { $field['settings']['placeholder'] = $copy[ $name . '_placeholder' ]; }
							else { $field['attributes']['placeholder'] = $copy[ $name . '_placeholder' ]; }
						}
						if ( 'consent' === $name && $row['consent'] ) { $field['settings']['tnc_html'] = esc_html( $row['consent'] ); }
					}
				};
				$apply_copy( $spec['form_fields']['fields'] );
				$confirmation = $row['success'] ?: $confirmation;
				$recipient = $row['recipient'] ?: $recipient;
				if ( $row['button'] ) { $spec['form_fields']['submitButton']['settings']['button_ui']['text'] = $row['button']; }
				break;
			}
		}
		$id = Form::insertGetId( array( 'title' => $spec['title'], 'form_fields' => wp_json_encode( $spec['form_fields'] ), 'status' => 'published', 'type' => 'form', 'created_by' => get_current_user_id() ) );
		if ( ! $id ) { throw new RuntimeException( 'Could not create ' . $spec['title'] ); }
		$settings = Form::getFormsDefaultSettings();
		$settings['confirmation']['messageToShow'] = $confirmation;
		FormMeta::persist( $id, 'formSettings', $settings );
		if ( 'contact' === $key ) {
			FormMeta::persist( $id, 'notifications', array( 'name' => 'Contact enquiries', 'enabled' => true, 'sendTo' => array( 'type' => 'email', 'email' => is_email( $recipient ) ? $recipient : '{wp.admin_email}', 'routing' => array() ),
				'subject' => 'Victus People website enquiry', 'message' => '<p>{all_data}</p>', 'replyTo' => '{inputs.email}', 'fromName' => '', 'fromEmail' => '', 'bcc' => '', 'email_template' => '', 'conditionals' => array( 'status' => false ) ) );
		}
		$ids[ $key ] = (int) $id;
		update_option( 'vp_fluent_forms', $ids, false );
		do_action( 'fluentform/form_imported', $id );
	}
	vp_sync_service_options();
}

function vp_sync_service_options() {
	$id = vp_form_id( 'contact' );
	if ( ! $id || ! class_exists( Form::class ) ) { return; }
	$form = Form::find( $id );
	if ( ! $form ) { return; }
	$data = json_decode( $form->form_fields, true );
	$options = array();
	foreach ( vp_posts( 'service' ) as $service ) {
		$options[] = array( 'label' => $service->post_title, 'value' => $service->post_title, 'calc_value' => '' );
	}
	foreach ( $data['fields'] as &$field ) {
		if ( 'select' === $field['element'] && 'service' === $field['attributes']['name'] && $field['settings']['advanced_options'] !== $options ) {
			$field['settings']['advanced_options'] = $options;
			$form->form_fields = wp_json_encode( $data );
			$form->save();
			return;
		}
	}
}
add_action( 'save_post_service', 'vp_sync_service_options', 20, 0 );
add_action( 'deleted_post', function ( $id, $post ) {
	if ( 'service' === $post->post_type ) { vp_sync_service_options(); }
}, 10, 2 );

function vp_render_fluent_form( $id ) {
	if ( $id && class_exists( Form::class ) && shortcode_exists( 'fluentform' ) && Form::where( 'id', $id )->where( 'status', 'published' )->first() ) {
		echo do_shortcode( '[fluentform id="' . absint( $id ) . '"]' );
	} else {
		$email = sanitize_email( vp_field( 'email', 'option' ) );
		echo '<p>This form is temporarily unavailable.';
		if ( $email ) { echo ' <a href="' . esc_url( 'mailto:' . $email ) . '">Contact our team</a>.'; }
		echo '</p>';
	}
}

/**
 * Keep the section's notice with the consent field, including when editors
 * select another Fluent Form. The filter is active only for this render.
 */
function vp_render_contact_form( $id, $policy, $label ) {
	if ( ! $policy ) {
		vp_render_fluent_form( $id );
		return;
	}

	$link = '<a href="' . esc_url( $policy ) . '">' . esc_html( $label ) . '</a>';
	$placed = false;
	$with_notice = static function ( $field, $form ) use ( $id, $policy, $link, &$placed ) {
		if ( $placed || (int) $form->id !== $id ) {
			return $field;
		}
		$html = $field['settings']['tnc_html'] ?? '';
		$anchors = new WP_HTML_Tag_Processor( $html );
		while ( $anchors->next_tag( 'a' ) ) {
			if ( $policy === $anchors->get_attribute( 'href' ) ) {
				$placed = true;
				return $field;
			}
		}
		$placed = true;
		$field['settings']['tnc_html'] = rtrim( $html ) . ' ' . $link;
		return $field;
	};

	add_filter( 'fluentform/rendering_field_data_terms_and_condition', $with_notice, 20, 2 );
	try {
		vp_render_fluent_form( $id );
	} finally {
		remove_filter( 'fluentform/rendering_field_data_terms_and_condition', $with_notice, 20 );
	}
	if ( ! $placed ) {
		echo '<p class="form-policy">' . $link . '</p>';
	}
}


add_filter( 'fluentform/validation_errors', function ( $errors, $data, $form ) {
	if ( vp_form_id( 'download' ) !== (int) $form->id ) { return $errors; }
	$id = is_scalar( $data['resource_id'] ?? null ) ? absint( $data['resource_id'] ) : 0;
	if ( ! vp_request_destination( $id ) ) { $errors['resource_email'][] = 'This resource is unavailable. Please select another.'; }
	if ( ! is_string( $data['resource_email'] ?? null ) || ! is_email( $data['resource_email'] ) || strlen( $data['resource_email'] ) > 254 ) { $errors['resource_email'][] = 'Enter a valid email address.'; }
	return $errors;
}, 10, 3 );

add_filter( 'fluentform/insert_response_data', function ( $data, $id ) {
	if ( vp_form_id( 'download' ) === (int) $id ) {
		$data['resource_id'] = absint( $data['resource_id'] );
		$data['resource_email'] = strtolower( trim( $data['resource_email'] ) );
		$data['resource_title'] = get_post_field( 'post_title', $data['resource_id'], 'raw' );
	}
	return $data;
}, 10, 2 );

add_filter( 'fluentform/submission_confirmation', function ( $confirmation, $form, $settings, $entry, $data ) {
	if ( vp_form_id( 'download' ) !== (int) $form->id ) { return $confirmation; }
	global $wpdb;
	$id = absint( $data['resource_id'] );
	$url = vp_request_destination( $id );
	$key = hash( 'sha256', 'fluent:' . $form->id . ':' . $entry );
	$saved = $url && vp_install_resource_requests() && false !== $wpdb->query( $wpdb->prepare(
		'INSERT INTO %i (request_key,email,resource_id,resource_title,requested_gmt) VALUES (%s,%s,%d,%s,%s) ON DUPLICATE KEY UPDATE request_key = VALUES(request_key)',
		vp_request_table(), $key, strtolower( $data['resource_email'] ), $id, get_post_field( 'post_title', $id, 'raw' ), current_time( 'mysql', true )
	) );
	return $saved ? array( 'redirectUrl' => esc_url_raw( $url ), 'message' => 'Opening your resource…' ) : array( 'action' => 'show_form', 'message' => 'We could not open this resource. Please try again or contact our team.' );
}, 10, 5 );

add_action( 'fluentform/before_form_render', function ( $form ) {
	if ( in_array( (int) $form->id, (array) get_option( 'vp_fluent_forms', array() ), true ) ) {
		echo '<noscript><p>Please enable JavaScript to submit this form.</p></noscript>';
	}
} );
