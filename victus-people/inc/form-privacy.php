<?php
defined( 'ABSPATH' ) || exit;

use FluentForm\App\Models\EntryDetails;
use FluentForm\App\Models\Submission;

function vp_form_privacy_entries( $email, $page = 1 ) {
	if ( ! class_exists( EntryDetails::class ) || ! is_email( $email ) ) { return array(); }
	$ids = array_filter( array_map( 'absint', (array) get_option( 'vp_fluent_forms', array() ) ) );
	if ( ! $ids ) { return array(); }
	$matches = EntryDetails::whereIn( 'form_id', $ids )->whereIn( 'field_name', array( 'email', 'resource_email' ) )
		->where( 'field_value', $email )->distinct()->orderBy( 'submission_id' )
		->offset( ( max( 1, (int) $page ) - 1 ) * 100 )->limit( 100 )->pluck( 'submission_id' )->all();
	return $matches ? Submission::whereIn( 'id', $matches )->whereIn( 'form_id', $ids )->orderBy( 'id' )->get()->all() : array();
}

add_filter( 'wp_privacy_personal_data_exporters', function ( $exporters ) {
	$exporters['vp-forms'] = array(
		'exporter_friendly_name' => 'Victus People form submissions',
		'callback' => static function ( $email, $page = 1 ) {
			$rows = vp_form_privacy_entries( $email, $page );
			$data = array();
			foreach ( $rows as $row ) {
				$fields = array( array( 'name' => 'Form', 'value' => $row->form->title ?? 'Form submission' ), array( 'name' => 'Submitted', 'value' => (string) $row->created_at ) );
				foreach ( (array) json_decode( $row->response, true ) as $key => $value ) {
					if ( ! is_string( $key ) || str_starts_with( $key, '_' ) ) { continue; }
					$fields[] = array( 'name' => ucfirst( str_replace( '_', ' ', $key ) ), 'value' => esc_html( is_scalar( $value ) ? (string) $value : wp_json_encode( $value, JSON_UNESCAPED_UNICODE ) ) );
				}
				$data[] = array( 'group_id' => 'vp-forms', 'group_label' => 'Website form submissions', 'item_id' => 'form-entry-' . $row->id, 'data' => $fields );
			}
			return array( 'data' => $data, 'done' => count( $rows ) < 100 );
		},
	);
	return $exporters;
} );

add_filter( 'wp_privacy_personal_data_erasers', function ( $erasers ) {
	$erasers['vp-forms'] = array(
		'eraser_friendly_name' => 'Victus People form submissions',
		'callback' => static function ( $email ) {
			$rows = vp_form_privacy_entries( $email );
			$groups = array();
			foreach ( $rows as $row ) { $groups[ $row->form_id ][] = $row->id; }
			foreach ( $groups as $id => $entries ) { Submission::remove( $entries, $id ); }
			return array( 'items_removed' => (bool) $rows, 'items_retained' => false, 'messages' => array(), 'done' => count( $rows ) < 100 );
		},
	);
	return $erasers;
} );
