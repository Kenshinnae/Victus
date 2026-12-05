<?php
defined( 'ABSPATH' ) || exit;

function vp_request_table() {
	global $wpdb;
	return $wpdb->prefix . 'vp_resource_requests';
}

function vp_install_resource_requests() {
	global $wpdb;
	if ( '1' === get_option( 'vp_resource_requests_schema' ) ) { return true; }
	$table = vp_request_table();
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	dbDelta( "CREATE TABLE $table (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		request_key char(64) NOT NULL,
		email varchar(254) NOT NULL,
		resource_id bigint(20) unsigned NOT NULL,
		resource_title text NOT NULL,
		requested_gmt datetime NOT NULL,
		PRIMARY KEY  (id),
		UNIQUE KEY request_key (request_key),
		KEY email (email(191)),
		KEY resource_id (resource_id)
	) " . $wpdb->get_charset_collate() . ';' );
	if ( $table !== $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $table ) ) ) ) { return false; }

	// Only update the original survey destination. Preserve a destination already changed by the editor.
	$ids = get_option( 'vp_starter_v1_ids', array() );
	$id = $ids['post:free-resource-1'] ?? 0;
	if ( $id && 'vp_resource' === get_post_type( $id ) ) {
		$old = 'https://victuspeople.com/free-resources/#wpforms-3118';
		if ( $old === get_post_meta( $id, 'resource_url', true ) ) {
			update_post_meta( $id, 'resource_url', 'https://victuspeople.com/wp-content/uploads/2026/04/Cross-Cultural-Leadership-Survey-Thailand-2026-1.pdf', $old );
		}
		if ( ! metadata_exists( 'post', $id, 'resource_inline_form' ) ) {
			add_post_meta( $id, 'resource_inline_form', '1', true );
			add_post_meta( $id, '_resource_inline_form', 'field_vp_resource_resource_inline_form', true );
		}
	}
	update_option( 'vp_resource_requests_schema', '1', false );
	return true;
}
add_action( 'after_switch_theme', 'vp_install_resource_requests' );
add_action( 'admin_init', 'vp_install_resource_requests' );
add_action( 'wp', function () {
	if ( is_page_template( 'page-free-resources.php' ) ) { vp_install_resource_requests(); }
} );

function vp_request_destination( $id ) {
	$post = $id ? get_post( $id ) : null;
	if ( ! $post || 'vp_resource' !== $post->post_type || 'publish' !== $post->post_status || '' !== $post->post_password ) { return ''; }
	$file_id = absint( get_post_meta( $id, 'resource_file', true ) );
	return $file_id ? ( wp_get_attachment_url( $file_id ) ?: '' ) : vp_resource_url( get_post_meta( $id, 'resource_url', true ) );
}

function vp_request_form_url( $id ) {
	return add_query_arg( 'vp_resource_request', (int) $id, get_permalink( get_queried_object_id() ) );
}

add_action( 'template_redirect', function () {
	if ( ! is_page_template( 'page-free-resources.php' ) || ! isset( $_GET['vp_resource_request'] ) ) { return; }
	nocache_headers();
	header( 'X-Robots-Tag: noindex, nofollow' );
	header( 'Referrer-Policy: no-referrer' );
	$id = is_string( $_GET['vp_resource_request'] ) && ctype_digit( $_GET['vp_resource_request'] ) ? (int) $_GET['vp_resource_request'] : 0;
	$destination = vp_request_destination( $id );
	set_query_var( 'vp_gate_id', $destination ? $id : 0 );
	if ( ! $destination ) { status_header( 404 ); return; }
}, 5 );

add_filter( 'wp_privacy_personal_data_exporters', function ( $exporters ) {
	$exporters['vp-resource-requests'] = array(
		'exporter_friendly_name' => 'Free resource requests',
		'callback' => static function ( $email, $page = 1 ) {
			global $wpdb;
			$rows = $wpdb->get_results( $wpdb->prepare(
				'SELECT id, email, resource_title, requested_gmt FROM %i WHERE email = %s ORDER BY id LIMIT 100 OFFSET %d',
				vp_request_table(), strtolower( $email ), ( max( 1, $page ) - 1 ) * 100
			) );
			$data = array();
			foreach ( $rows as $row ) {
				$data[] = array( 'group_id' => 'vp-resource-requests', 'group_label' => 'Free resource requests',
					'item_id' => 'resource-request-' . $row->id, 'data' => array(
						array( 'name' => 'Email', 'value' => $row->email ),
						array( 'name' => 'Resource', 'value' => $row->resource_title ),
						array( 'name' => 'Requested (UTC)', 'value' => $row->requested_gmt ),
					) );
			}
			return array( 'data' => $data, 'done' => count( $rows ) < 100 );
		},
	);
	return $exporters;
} );

add_filter( 'wp_privacy_personal_data_erasers', function ( $erasers ) {
	$erasers['vp-resource-requests'] = array(
		'eraser_friendly_name' => 'Free resource requests',
		'callback' => static function ( $email ) {
			global $wpdb;
			$count = $wpdb->delete( vp_request_table(), array( 'email' => strtolower( $email ) ) );
			return array( 'items_removed' => $count > 0, 'items_retained' => false === $count,
				'messages' => false === $count ? array( 'Could not erase the resource requests.' ) : array(), 'done' => true );
		},
	);
	return $erasers;
} );
