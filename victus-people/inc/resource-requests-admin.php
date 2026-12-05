<?php
defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', function () {
	add_submenu_page( 'edit.php?post_type=vp_resource', 'Download requests', 'Download requests', 'manage_options', 'vp-download-requests', 'vp_download_report' );
} );

function vp_report_filters( $input ) {
	$email = isset( $input['email'] ) && is_string( $input['email'] ) ? trim( wp_unslash( $input['email'] ) ) : '';
	$id = isset( $input['resource'] ) && is_string( $input['resource'] ) ? absint( $input['resource'] ) : 0;
	return array( 'email' => substr( $email, 0, 254 ), 'resource' => $id );
}

function vp_report_where( $filters ) {
	global $wpdb;
	$where = ' WHERE 1=1';
	if ( is_email( $filters['email'] ) ) {
		$where .= $wpdb->prepare( ' AND email = %s', strtolower( $filters['email'] ) );
	} elseif ( '' !== $filters['email'] ) {
		$where .= $wpdb->prepare( ' AND email LIKE %s', '%' . $wpdb->esc_like( $filters['email'] ) . '%' );
	}
	if ( $filters['resource'] ) { $where .= $wpdb->prepare( ' AND resource_id = %d', $filters['resource'] ); }
	return $where;
}

function vp_download_report() {
	if ( ! current_user_can( 'manage_options' ) ) { wp_die( 'Access denied.', '', array( 'response' => 403 ) ); }
	global $wpdb;
	$table = vp_request_table();
	$base = admin_url( 'edit.php?post_type=vp_resource&page=vp-download-requests' );
	$filters = vp_report_filters( $_GET );
	$where = vp_report_where( $filters );
	$count = (int) $wpdb->get_var( "SELECT COUNT(*) FROM $table $where" );
	$pages = max( 1, (int) ceil( $count / 50 ) );
	$page = min( $pages, max( 1, isset( $_GET['paged'] ) && is_scalar( $_GET['paged'] ) ? absint( $_GET['paged'] ) : 1 ) );
	$rows = $wpdb->get_results( "SELECT email, resource_id, resource_title, requested_gmt FROM $table $where ORDER BY id DESC" . $wpdb->prepare( ' LIMIT 50 OFFSET %d', ( $page - 1 ) * 50 ) );
	// Use the last recorded title, including resources that have since been deleted.
	$resources = $wpdb->get_results( "SELECT r.resource_id, r.resource_title FROM $table r JOIN (SELECT MAX(id) AS id FROM $table GROUP BY resource_id) latest ON latest.id = r.id ORDER BY r.resource_title" );
	?>
	<div class="wrap"><h1>Download requests</h1>
		<p>Each row records an email address and the resource requested when access was granted. Select an email or a resource to see its history.</p>
		<form method="get" action="<?php echo esc_url( admin_url( 'edit.php' ) ); ?>">
			<input type="hidden" name="post_type" value="vp_resource"><input type="hidden" name="page" value="vp-download-requests">
			<label for="vp-report-email">Email address</label>
			<input id="vp-report-email" type="search" name="email" value="<?php echo esc_attr( $filters['email'] ); ?>" placeholder="Search email addresses">
			<label for="vp-report-resource">Resource</label>
			<select id="vp-report-resource" name="resource"><option value="">All resources</option>
			<?php foreach ( $resources as $resource ) : ?><option value="<?php echo (int) $resource->resource_id; ?>" <?php selected( $filters['resource'], $resource->resource_id ); ?>><?php echo esc_html( $resource->resource_title ); ?></option><?php endforeach; ?>
			</select>
			<button class="button" type="submit">Filter</button>
			<?php if ( array_filter( $filters ) ) : ?><a class="button" href="<?php echo esc_url( $base ); ?>">Clear filters</a><?php endif; ?>
		</form>
		<div class="tablenav top"><span class="alignleft"><?php echo esc_html( sprintf( _n( '%s request', '%s requests', $count ), number_format_i18n( $count ) ) ); ?></span>
			<?php if ( $count ) : ?><form method="post" class="alignright" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="vp_export_resource_requests">
				<input type="hidden" name="email" value="<?php echo esc_attr( $filters['email'] ); ?>">
				<input type="hidden" name="resource" value="<?php echo (int) $filters['resource']; ?>">
				<?php wp_nonce_field( 'vp_export_resource_requests' ); ?>
				<button class="button" type="submit">Export results as CSV</button>
			</form><?php endif; ?>
		</div>
		<table class="widefat striped"><thead><tr><th scope="col">Email address</th><th scope="col">Resource requested</th><th scope="col">Requested (<?php echo esc_html( wp_timezone_string() ); ?>)</th></tr></thead><tbody>
		<?php foreach ( $rows as $row ) : ?><tr>
			<td><a href="<?php echo esc_url( add_query_arg( 'email', rawurlencode( $row->email ), $base ) ); ?>"><?php echo esc_html( $row->email ); ?></a></td>
			<td><a href="<?php echo esc_url( add_query_arg( 'resource', (int) $row->resource_id, $base ) ); ?>"><?php echo esc_html( $row->resource_title ); ?></a></td>
			<td><?php echo esc_html( get_date_from_gmt( $row->requested_gmt, 'Y-m-d H:i:s' ) ); ?></td>
		</tr><?php endforeach; ?>
		<?php if ( ! $rows ) : ?><tr><td colspan="3">No requests found.</td></tr><?php endif; ?>
		</tbody></table>
		<?php if ( $pages > 1 ) : ?><div class="tablenav bottom"><div class="tablenav-pages"><?php
			$filtered = add_query_arg( array( 'email' => rawurlencode( $filters['email'] ), 'resource' => $filters['resource'] ), $base );
			echo wp_kses_post( paginate_links( array( 'base' => add_query_arg( 'paged', '%#%', $filtered ), 'current' => $page, 'total' => $pages, 'add_args' => false ) ) );
		?></div></div><?php endif; ?>
	</div>
	<?php
}

add_action( 'admin_post_vp_export_resource_requests', function () {
	if ( 'POST' !== $_SERVER['REQUEST_METHOD'] || ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Access denied.', '', array( 'response' => 403 ) );
	}
	check_admin_referer( 'vp_export_resource_requests' );
	global $wpdb;
	$table = vp_request_table();
	$where = vp_report_where( vp_report_filters( $_POST ) );
	$last = (int) $wpdb->get_var( "SELECT MAX(id) FROM $table" );
	$cursor = 0;
	nocache_headers();
	header( 'Content-Type: text/csv; charset=UTF-8' );
	header( 'Content-Disposition: attachment; filename="resource-requests-' . gmdate( 'Y-m-d' ) . '.csv"' );
	$out = fopen( 'php://output', 'wb' );
	fwrite( $out, "\xEF\xBB\xBF" );
	fputcsv( $out, array( 'Email address', 'Resource ID', 'Resource requested', 'Requested (UTC)' ), ',', '"', '' );
	do {
		$rows = $wpdb->get_results( "SELECT id, email, resource_id, resource_title, requested_gmt FROM $table $where" . $wpdb->prepare( ' AND id > %d AND id <= %d ORDER BY id LIMIT 500', $cursor, $last ) );
		foreach ( $rows as $row ) {
			$cells = array( $row->email, $row->resource_id, $row->resource_title, $row->requested_gmt );
			foreach ( $cells as &$cell ) {
				if ( preg_match( '/^(?:\s*[=+@-]|[\t\r\n])/u', $cell ) ) { $cell = "'" . $cell; }
			}
			unset( $cell );
			fputcsv( $out, $cells, ',', '"', '' );
			$cursor = (int) $row->id;
		}
	} while ( count( $rows ) === 500 );
	fclose( $out );
	exit;
} );
