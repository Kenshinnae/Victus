<?php
defined( 'ABSPATH' ) || exit;

use FluentForm\App\Models\Form;
use FluentForm\App\Models\FormMeta;
use FluentForm\App\Modules\Acl\Acl;

function vp_form_id( $key ) {
	$ids = get_option( 'vp_fluent_forms', array() );
	return absint( $ids[ $key ] ?? 0 );
}

// The resource form needs a file ID supplied by its dedicated download button.
function vp_section_form_choices() {
	static $choices = null;
	if ( null !== $choices ) { return $choices; }
	$choices = array();
	if ( ! class_exists( Form::class ) || ! shortcode_exists( 'fluentform' ) ) { return $choices; }
	$download = vp_form_id( 'download' );
	foreach ( Form::where( 'status', 'published' )->orderBy( 'title' )->get( array( 'id', 'title' ) ) as $form ) {
		if ( (int) $form->id === $download ) { continue; }
		$choices[ $form->id ] = wp_strip_all_tags( $form->title ) . ' (#' . (int) $form->id . ')';
	}
	return $choices;
}

function vp_section_form_available( $row ) {
	$id = $row['section_form'] ?? '';
	return ( is_int( $id ) || is_string( $id ) ) && isset( vp_section_form_choices()[ $id ] );
}

add_filter( 'acf/prepare_field/name=section_form', static function ( $field ) {
	if ( 0 !== strpos( $field['key'], 'field_vp_' ) ) { return $field; }
	$field['choices'] = vp_section_form_choices();
	$field['instructions'] = 'Choose a published form. The section stays hidden until you select one.';
	if ( ! class_exists( Form::class ) || ! shortcode_exists( 'fluentform' ) ) {
		$field['instructions'] = 'Activate Fluent Forms to use this section.';
	} elseif ( ! $field['choices'] ) {
		$field['instructions'] = 'Publish a form in Fluent Forms, then reload this page.';
	}
	// Keep a previously selected ID if the form is temporarily unavailable.
	$id = absint( $field['value'] ?? 0 );
	if ( $id && ! isset( $field['choices'][ $id ] ) ) {
		$field['choices'][ $id ] = 'Unavailable form (#' . $id . ')';
		$field['wrapper']['data-unavailable'] = (string) $id;
		$field['instructions'] = 'This section is hidden. Choose a published form or restore the selected form in Fluent Forms.';
	}
	if ( class_exists( Acl::class ) && Acl::hasPermission( 'fluentform_forms_manager' ) ) {
		$field['instructions'] .= ' <a href="' . esc_url( admin_url( 'admin.php?page=fluent_forms' ) ) . '" target="_blank" rel="noopener">Manage forms ↗</a>';
	}
	return $field;
} );

// Detect ACF layouts before wp_head, including the revision used for Preview page.
function vp_has_form_section() {
	if ( ! ( is_page() || is_singular( 'service' ) || is_home() ) || ! function_exists( 'acf_get_valid_post_id' ) ) { return false; }
	$id = acf_get_valid_post_id( get_queried_object_id() );
	if ( ! $id || post_password_required( $id ) ) { return false; }
	foreach ( array_keys( vp_component_palettes() ) as $name ) {
		if ( in_array( 'common_form', (array) get_post_meta( $id, $name, true ), true ) ) { return true; }
	}
	return false;
}

add_filter( 'fluentform/load_styles', static function ( $load ) {
	return $load || vp_has_form_section();
} );

// Fluent Forms scopes the fields and scripts to an instance but repeats these
// three HTML IDs. Keep the submission names and data-form_id intact.
add_filter( 'do_shortcode_tag', static function ( $html, $tag, $attributes ) {
	if ( 'fluentform' !== $tag || empty( $attributes['id'] ) || ! vp_has_form_section() ) { return $html; }
	static $instances = array();
	$id = absint( $attributes['id'] );
	$instances[ $id ] = ( $instances[ $id ] ?? 0 ) + 1;
	if ( 1 === $instances[ $id ] ) { return $html; }
	$base = "fluentform_{$id}";
	$unique = $base . '_' . $instances[ $id ];
	$ids = array(
		$base => $unique,
		$base . '_errors' => $unique . '_errors',
		'_' . $base . '_fluentformnonce' => '_' . $unique . '_fluentformnonce',
	);
	$tags = new WP_HTML_Tag_Processor( $html );
	while ( $tags->next_tag() ) {
		$current = $tags->get_attribute( 'id' );
		if ( isset( $ids[ $current ] ) ) { $tags->set_attribute( 'id', $ids[ $current ] ); }
	}
	return $tags->get_updated_html();
}, 10, 3 );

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
			// Seed choices only on explicit creation. Existing forms belong to their editors.
			$options = array();
			foreach ( vp_posts( 'service' ) as $service ) {
				$options[] = array( 'label' => $service->post_title, 'value' => $service->post_title, 'calc_value' => '' );
			}
			foreach ( $spec['form_fields']['fields'] as &$select ) {
				if ( 'select' === $select['element'] && 'service' === ( $select['attributes']['name'] ?? '' ) ) {
					$select['settings']['advanced_options'] = $options;
				}
			}
			unset( $select );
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
}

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
