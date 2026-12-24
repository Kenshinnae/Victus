<?php
defined( 'ABSPATH' ) || exit;

add_action( 'pre_get_posts', static function ( $query ) {
	if ( ! is_admin() && $query->is_main_query() && $query->is_post_type_archive( 'service' ) ) {
		$query->set( 'orderby', array( 'menu_order' => 'ASC', 'ID' => 'ASC' ) );
	}
} );

// The old author URLs belonged to guest bylines, not to the WordPress publishing account.
add_action( 'template_redirect', static function () {
	if ( ! in_array( $_SERVER['REQUEST_METHOD'] ?? '', array( 'GET', 'HEAD' ), true ) ) { return; }
	global $wp;
	$path = trim( $wp->request, '/' );
	if ( 0 === strpos( $path, 'wp-content/uploads/' ) && '.pdf' === strtolower( substr( $path, -4 ) ) && is_404() ) {
		$map = wp_json_file_decode( get_theme_file_path( 'starter-content/legacy-downloads.json' ), array( 'associative' => true ) );
		$key = $map[ rawurldecode( $path ) ] ?? '';
		$manifest = get_option( 'vp_starter_v1_ids', array() );
		$resource = $manifest[ 'post:' . $key ] ?? 0;
		$directory = vp_starter_page_url( 'post:free-resources' );
		if ( ! $key || ! $directory || ! vp_request_destination( $resource ) ) { return; }
		$url = add_query_arg( 'vp_resource_request', $resource, $directory );
	} elseif ( preg_match( '~^author/admin(girish|jirina)(?:/page/([1-9][0-9]*))?$~D', $path, $match ) ) {
		$term = get_term_by( 'slug', $match[1], 'vp_contributor' );
		if ( ! $term ) { return; }
		$url = get_term_link( $term );
		if ( is_wp_error( $url ) ) { return; }
		if ( (int) ( $match[2] ?? 0 ) > 1 ) { $url = user_trailingslashit( trailingslashit( $url ) . 'page/' . $match[2], 'paged' ); }
	} elseif ( preg_match( '~^blogpost/page/([1-9][0-9]*)$~D', $path, $match ) ) {
		$id = vp_blog_page_id();
		if ( ! $id || 'publish' !== get_post_status( $id ) ) { return; }
		$rows = vp_field( 'blog_sections', $id ) ?: array();
		$index = array_search( 'articles', wp_list_pluck( $rows, 'acf_fc_layout' ), true );
		if ( false === $index ) { return; }
		$url = get_permalink( $id );
		if ( (int) $match[1] > 1 ) { $url = add_query_arg( 'article_page_' . $index, $match[1], $url ); }
	} else {
		return;
	}
	wp_safe_redirect( $url, 301 );
	exit;
}, 1 );

// Reflect the same contributors that readers see below the article.
add_filter( 'wpseo_schema_article', static function ( $data ) {
	if ( ! is_singular( 'post' ) ) { return $data; }
	$terms = get_the_terms( get_queried_object_id(), 'vp_contributor' );
	if ( ! $terms || is_wp_error( $terms ) ) { return $data; }
	$authors = array();
	foreach ( $terms as $term ) {
		$url = get_term_link( $term );
		if ( is_wp_error( $url ) ) { continue; }
		$authors[] = array( '@type' => 'Person', '@id' => $url . '#person', 'url' => $url, 'name' => $term->name );
	}
	if ( $authors ) { $data['author'] = count( $authors ) === 1 ? $authors[0] : $authors; }
	return $data;
} );

// Include the actual directory page in the article and case study hierarchy.
add_filter( 'wpseo_breadcrumb_links', static function ( $links ) {
	if ( ! is_singular( array( 'post', 'case_study' ) ) || count( $links ) < 2 ) { return $links; }
	$id = is_singular( 'post' ) ? vp_blog_page_id() : vp_language_post( get_option( 'vp_starter_v1_ids', array() )['post:case-index'] ?? 0 );
	if ( ! $id || 'publish' !== get_post_status( $id ) || in_array( $id, array_column( $links, 'id' ) ) ) { return $links; }
	array_splice( $links, 1, 0, array( array( 'id' => $id, 'text' => get_the_title( $id ), 'url' => get_permalink( $id ) ) ) );
	return $links;
} );

// The blog and case directories paginate individual ACF sections through query parameters.
add_action( 'template_redirect', static function () {
	if ( ! $_GET || ! is_page() ) { return; }
	$blog = is_page_template( 'page-blog.php' );
	if ( ! $blog && ! is_page_template( 'page-case-studies.php' ) ) { return; }
	$rows = vp_rows( $blog ? 'blog_sections' : 'directory_sections' );
	$changes = array();
	foreach ( $rows as $index => $row ) {
		if ( ( $blog ? 'articles' : 'directory' ) !== $row['acf_fc_layout'] ) { continue; }
		if ( $blog && vp_blog_query_number( 'article_category_' . $index ) ) {
			add_filter( 'wpseo_robots_array', static function ( $robots ) { $robots['index'] = 'noindex'; return $robots; } );
			return;
		}
		$key = ( $blog ? 'article_page_' : 'case_set_' ) . $index;
		$page = vp_blog_query_number( $key );
		if ( $page < 2 ) { continue; }
		$type = $blog ? 'post' : 'case_study';
		$size = min( 24, max( 1, (int) ( $blog ? ( ( $row['per_page'] ?? 0 ) ?: 6 ) : ( ( $row['batch'] ?? 0 ) ?: 4 ) ) ) );
		$count_query = array( 'post_type' => $type, 'post_status' => 'publish', 'posts_per_page' => 1, 'fields' => 'ids', 'ignore_sticky_posts' => true );
		if ( ! $blog ) { $count_query['has_password'] = false; }
		$count = ( new WP_Query( $count_query ) )->found_posts;
		if ( $page > ceil( $count / $size ) ) {
			global $wp_query;
			$wp_query->set_404();
			status_header( 404 );
			nocache_headers();
			add_filter( 'redirect_canonical', '__return_false' );
			return;
		}
		$changes[ $key ] = $page;
	}
	if ( ! $changes ) { return; }
	$url = add_query_arg( $changes, get_permalink( get_queried_object_id() ) );
	$suffix = ' – Page ' . implode( ', ', $changes );
	add_filter( 'wpseo_frontend_presentation', static function ( $presentation, $context ) use ( $url, $suffix ) {
		$presentation->canonical = $url;
		$presentation->open_graph_url = $url;
		$context->canonical = $url;
		$context->main_schema_id = $url;
		if ( substr( $presentation->title, -strlen( $suffix ) ) !== $suffix ) { $presentation->title .= $suffix; }
		return $presentation;
	}, 10, 2 );
}, 4 );

// Yoast reads the block editor and the featured image. These photographs live in ACF.
add_filter( 'wpseo_sitemap_urlimages', static function ( $images, $id ) {
	$type = get_post_type( $id );
	$photos = array();
	$rows = array();
	if ( 'service' === $type ) {
		$rows = vp_field( 'service_sections', $id ) ?: array();
		if ( ! vp_field( 'detail_hide_hero', $id ) ) { $photos[] = vp_field( 'detail_image', $id ); }
	} elseif ( 'post' === $type ) {
		$photos[] = vp_field( 'article_cover', $id );
	} elseif ( 'page' === $type ) {
		$templates = array( 'page-about.php' => 'about', 'page-i2i-live-event.php' => 'event', 'page-free-resources.php' => 'resources', 'page-case-studies.php' => 'directory', 'page-contact-us.php' => 'contact', 'page-blog.php' => 'blog' );
		$templates['template-victus-builder.php'] = 'builder';
		$group = $templates[ get_page_template_slug( $id ) ] ?? 'extra';
		$rows = (int) get_option( 'page_on_front' ) === (int) $id ? vp_home_sections( $id ) : ( vp_field( $group . '_sections', $id ) ?: array() );
	}
	$fields = array(
		'home_hero' => array( 'hero_image' ), 'home_highlights' => array( 'clients' ),
		'home_score' => array( 'activities' ), 'home_giving' => array( 'giving_image' ),
		'about_hero' => array( 'image' ), 'event_gallery' => array( 'photos' ), 'event_video' => array( 'poster' ),
		'common_gallery' => array( 'photos' ), 'common_media' => array( 'image' ),
	);
	foreach ( $rows as $row ) {
		$layout = $row['acf_fc_layout'] ?? '';
		if ( 'resource_feature' === $layout && vp_request_destination( $row['resource'] ?? 0 ) ) {
			$photos[] = get_post_thumbnail_id( $row['resource'] );
		}
		$keys = $fields[ $layout ] ?? ( 'service' === $type ? array( 'photo', 'photo_2', 'photo_3', 'photo_4', 'photos' ) : array() );
		foreach ( $keys as $key ) {
			foreach ( (array) ( $row[ $key ] ?? array() ) as $photo ) { $photos[] = $photo; }
		}
	}
	$known = array_fill_keys( array_column( $images, 'src' ), true );
	foreach ( array_unique( array_filter( $photos, 'is_numeric' ) ) as $photo ) {
		$url = wp_get_attachment_image_url( $photo, 'full' );
		if ( $url && ! isset( $known[ $url ] ) ) {
			$images[] = array( 'src' => $url );
			$known[ $url ] = true;
		}
	}
	return $images;
}, 10, 2 );

// Local previews can be shared through a tunnel. Keep the block tied to the local
// hostname so a database migration cannot accidentally carry it onto the live domain.
add_filter( 'wp_headers', static function ( $headers ) {
	$host = (string) wp_parse_url( home_url(), PHP_URL_HOST );
	if ( '.local' === substr( $host, -6 ) ) { $headers['X-Robots-Tag'] = 'noindex, follow'; }
	return $headers;
} );
