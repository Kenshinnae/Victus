<?php
defined( 'ABSPATH' ) || exit;

/**
 * The manifest keeps WordPress IDs independent of editable titles, slugs and order.
 * Store each ID immediately so a stopped import can continue from that object.
 */
require_once __DIR__ . '/english-library.php';
require_once __DIR__ . '/search-import.php';

class VP_Starter_Import {
	private $ids = array();
	private $data;
	private $media_dir;

	public function run() {
		global $wpdb;
		if ( ! function_exists( 'acf_add_options_page' ) ) {
			throw new RuntimeException( 'Activate Advanced Custom Fields PRO before importing.' );
		}
		$lock = 'vp_starter_' . md5( DB_NAME . $wpdb->prefix );
		if ( '1' !== (string) $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, 0)', $lock ) ) ) {
			throw new RuntimeException( 'An import is already running. Try again when it finishes.' );
		}
		try {
			$this->ids = get_option( 'vp_starter_v1_ids', array() );
			$dir = get_template_directory() . '/starter-content/';
			$this->media_dir = $dir . 'media/';
			$this->data = json_decode( file_get_contents( $dir . 'content.json' ), true, 512, JSON_THROW_ON_ERROR );
			require_once ABSPATH . 'wp-admin/includes/image.php';
			require_once ABSPATH . 'wp-admin/includes/file.php';
			if ( get_option( 'vp_starter_v1_complete' ) ) {
				$this->service_submenu();
				$this->service_details();
				$this->case_studies();
				$this->editorial_pages();
				$this->free_resources();
				$this->event_contact_pages();
				vp_install_fluent_forms();
				$this->information_pages();
				( new VP_English_Library() )->run( $this->ids );
				vp_import_search_settings();
				return 'Starter content is up to date. Your edits and deletions have been preserved.';
			}
			foreach ( $this->data['media'] as $key => $alt ) { $this->media( $key, $alt ); }
			foreach ( $this->data['posts'] as $item ) { $this->post( $item ); }
			$home = $this->post( array( 'key' => 'home', 'type' => 'page', 'title' => 'Home', 'fields' => $this->data['home'] ) );
			$this->fields( 'options', 'option', $this->data['options'] );
			$this->menus();
			$this->service_submenu();
			$this->service_details();
			$this->case_studies();
			$this->editorial_pages();
			$this->free_resources();
			$this->event_contact_pages();
			vp_install_fluent_forms();
			$this->information_pages();
			( new VP_English_Library() )->run( $this->ids );
			if ( $home && ! get_option( 'page_on_front' ) ) {
				update_option( 'page_on_front', $home );
				update_option( 'show_on_front', 'page' );
			}
			vp_import_search_settings();
			update_option( 'vp_starter_v1_complete', 1, false );
			return 'Imported the site pages, services and case studies, articles, resources, media, menus, contact and resource request forms and policy pages.';
		} finally {
			$wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) );
		}
	}

	private function remember( $key, $id ) {
		$this->ids[ $key ] = (int) $id;
		update_option( 'vp_starter_v1_ids', $this->ids, false );
		return (int) $id;
	}

	private function check( $result ) {
		if ( is_wp_error( $result ) ) { throw new RuntimeException( $result->get_error_message() ); }
		return $result;
	}

	private function existing( $key, $type ) {
		if ( array_key_exists( $key, $this->ids ) ) { return $this->ids[ $key ]; }
		$found = get_posts( array(
			'post_type' => $type, 'post_status' => array_keys( get_post_stati() ), 'numberposts' => 1,
			'meta_key' => '_vp_starter_key', 'meta_value' => $key, 'fields' => 'ids',
		) );
		return $found ? $this->remember( $key, $found[0] ) : 0;
	}

	private function media( $name, $alt ) {
		$key = 'media:' . $name;
		$id = $this->existing( $key, 'attachment' );
		if ( ! $id ) {
			$path = $this->media_dir . $name . '.webp';
			if ( ! is_readable( $path ) ) { throw new RuntimeException( 'Missing starter image: ' . $name ); }
			$upload = wp_upload_bits( 'victus-' . $name . '.webp', null, file_get_contents( $path ) );
			if ( $upload['error'] ) { throw new RuntimeException( $upload['error'] ); }
			$id = $this->check( wp_insert_attachment( array(
				'post_mime_type' => 'image/webp', 'post_title' => $alt ?: 'Hero background', 'post_status' => 'inherit',
				'meta_input' => array( '_vp_starter_key' => $key, '_wp_attachment_image_alt' => $alt ),
			), $upload['file'], 0, true ) );
			$this->remember( $key, $id );
		}
		if ( get_post( $id ) && ! wp_get_attachment_metadata( $id ) ) {
			$metadata = wp_generate_attachment_metadata( $id, get_attached_file( $id ) );
			if ( ! $metadata ) { throw new RuntimeException( 'Could not generate responsive sizes for ' . $name ); }
			wp_update_attachment_metadata( $id, $metadata );
		}
		if ( get_post( $id ) && preg_match( '/^client-(\d+)$/', $name, $match ) ) {
			$sizes = array( array(130,26), array(79,50), array(68,50), array(101,38), array(169,40), array(37,50), array(70,50), array(130,20), array(71,50), array(115,50), array(164,50) );
			list( $w, $h ) = $sizes[ $match[1] - 1 ];
			add_post_meta( $id, '_vp_logo_width', $w, true );
			add_post_meta( $id, '_vp_logo_height', $h, true );
		}
	}

	private function resolve( $value ) {
		if ( is_array( $value ) ) { return array_map( array( $this, 'resolve' ), $value ); }
		if ( is_string( $value ) && 0 === strpos( $value, '@' ) ) {
			$key = substr( $value, 1 );
			if ( ! isset( $this->ids[ $key ] ) ) { throw new RuntimeException( 'Unknown starter reference: ' . $key ); }
			return $this->ids[ $key ];
		}
		return $value;
	}

	private function fields( $group, $id, $values ) {
		foreach ( $values as $name => $value ) {
			$exists = 'option' === $id ? false !== get_option( 'options_' . $name, false ) : metadata_exists( 'post', $id, $name );
			if ( $exists ) { continue; }
			$key = 'field_vp_' . $group . '_' . $name;
			if ( ! acf_get_field( $key ) ) { throw new RuntimeException( 'Missing ACF field: ' . $key ); }
			update_field( $key, $this->resolve( $value ), $id );
		}
	}

	private function post( $item ) {
		$key = 'post:' . $item['key'];
		$id = $this->existing( $key, $item['type'] );
		if ( ! $id ) {
			$args = array( 'post_type' => $item['type'], 'post_status' => 'publish', 'post_title' => $item['title'],
				'post_content' => $item['content'] ?? '', 'menu_order' => $item['order'] ?? 0, 'meta_input' => array( '_vp_starter_key' => $key ) );
			if ( isset( $item['slug'] ) ) { $args['post_name'] = sanitize_title( $item['slug'] ); }
			if ( isset( $item['date'] ) ) { $args['post_date'] = $item['date'] . ' 09:00:00'; }
			if ( isset( $item['category'] ) ) {
				$term = term_exists( $item['category'], 'category' ) ?: $this->check( wp_insert_term( $item['category'], 'category' ) );
				$args['post_category'] = array( (int) $term['term_id'] );
			}
			if ( ! empty( $item['image'] ) ) { $args['meta_input']['_thumbnail_id'] = $this->resolve( '@media:' . $item['image'] ); }
			$id = $this->remember( $key, $this->check( wp_insert_post( wp_slash( $args ), true ) ) );
		}
		if ( ! get_post( $id ) ) { return 0; }
		$groups = array( 'page' => 'home', 'case_study' => 'case', 'testimonial' => 'case', 'service' => 'service', 'post' => 'post', 'vp_resource' => 'resource' );
		$this->fields( $groups[ $item['type'] ], $id, $item['fields'] );
		if ( 'case_study' === $item['type'] && ! empty( $item['fields']['quote'] ) ) {
			$this->fields( 'case', $id, array( 'case_quotation' => vp_case_original_quotation( $id ) ) );
		}
		return $id;
	}

	// Upgrade only the original starter branch. Each child remains a native, editable menu item.
	private function service_submenu() {
		if ( get_option( 'vp_service_submenu_imported' ) ) { return; }
		$menu = $this->ids['menu:primary'] ?? 0;
		$parent = $this->ids['menu:primary:0'] ?? 0;
		$items = $menu ? wp_get_nav_menu_items( $menu ) : array();
		if ( ! $items || ! in_array( $parent, wp_list_pluck( $items, 'ID' ), true ) ) { return; }
		$existing = array();
		foreach ( $items as $item ) {
			if ( (int) $item->menu_item_parent !== $parent ) { continue; }
			if ( ! in_array( 'vp-service-item', (array) $item->classes, true ) ) { return; }
			$existing[ $item->url ] = $item->ID;
		}
		foreach ( $this->data['service_menu'] as $key => $description ) {
			$service = $this->ids[ 'post:' . $key ] ?? 0;
			$marker = 'submenu:' . $key;
			if ( isset( $this->ids[ $marker ] ) || ! $service || 'publish' !== get_post_status( $service ) ) { continue; }
			$url = '#service-' . $service;
			$id = $existing[ $url ] ?? $this->check( wp_update_nav_menu_item( $menu, 0, array(
				'menu-item-title' => get_the_title( $service ), 'menu-item-url' => $url,
				'menu-item-parent-id' => $parent, 'menu-item-description' => $description,
				'menu-item-classes' => 'vp-service-item vp-icon-' . $key,
				'menu-item-type' => 'custom', 'menu-item-status' => 'publish',
			) ) );
			$this->remember( $marker, $id );
		}
		update_option( 'vp_service_submenu_imported', 1, false );
	}

	private function resolve_service_value( $value ) {
		if ( is_array( $value ) ) { return array_map( array( $this, 'resolve_service_value' ), $value ); }
		if ( ! is_string( $value ) ) { return $value; }
		if ( 0 === strpos( $value, '@media:' ) ) {
			$id = $this->ids[ substr( $value, 1 ) ] ?? 0;
			return $id && wp_attachment_is_image( $id ) ? $id : 0;
		}
		return preg_replace_callback( '~<a href="@service:(service-[1-5])">(.*?)</a>~s', function ( $match ) {
			$id = $this->ids[ 'post:' . $match[1] ] ?? 0;
			if ( ! $id || 'publish' !== get_post_status( $id ) ) { return $match[2]; }
			return '<a href="' . esc_url( get_permalink( $id ) ) . '">' . $match[2] . '</a>';
		}, $value );
	}

	private function design_rows( $key ) {
		$path = get_template_directory() . '/starter-content/services/' . $key . '.json';
		$rows = json_decode( file_get_contents( $path ), true, 512, JSON_THROW_ON_ERROR );
		return $this->resolve_service_value( $rows );
	}

	// A new installation can start a single service before importing any homepage content.
	private function prepare_design_media( $key, $hero, $captions ) {
		global $wpdb;
		$dir = get_template_directory() . '/starter-content/';
		$json = file_get_contents( $dir . 'services/' . $key . '.json' );
		preg_match_all( '/@media:([a-z0-9-]+)/', $json . ' ' . $hero, $matches );
		$required = array_unique( $matches[1] );
		$missing = array_filter( $required, function ( $name ) { return ! array_key_exists( 'media:' . $name, $this->ids ); } );
		if ( ! $missing ) { return; }
		$lock = 'vp_starter_' . md5( DB_NAME . $wpdb->prefix );
		if ( '1' !== (string) $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, 10)', $lock ) ) ) {
			throw new RuntimeException( 'Starter images are currently being imported. Save the service again shortly.' );
		}
		try {
			$this->ids = get_option( 'vp_starter_v1_ids', array() );
			$this->media_dir = $dir . 'media/';
			$home = wp_json_file_decode( $dir . 'content.json', array( 'associative' => true ) );
			$captions += $home['media'];
			require_once ABSPATH . 'wp-admin/includes/image.php';
			foreach ( $missing as $name ) {
				if ( ! array_key_exists( 'media:' . $name, $this->ids ) ) { $this->media( $name, $captions[ $name ] ?? '' ); }
			}
		} finally {
			$wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) );
		}
	}

	public function apply_design( $id, $number ) {
		$this->ids = get_option( 'vp_starter_v1_ids', array() );
		$key = 'service-' . absint( $number );
		$dir = get_template_directory() . '/starter-content/services/';
		$seed = wp_json_file_decode( $dir . 'content.json', array( 'associative' => true ) );
		if ( ! isset( $seed['services'][ $key ] ) ) { return; }
		$this->prepare_design_media( $key, $seed['services'][ $key ]['detail_image'], $seed['media'] );
		$rows = $this->design_rows( $key );
		vp_service_store_rows( $id, $rows );
		foreach ( $seed['services'][ $key ] as $field => $value ) {
			if ( 'detail_heading' === $field || get_post_meta( $id, $field, true ) ) { continue; }
			update_field( 'field_vp_service_' . $field, $this->resolve_service_value( $value ), $id );
		}
	}

	private function service_details() {
		$dir = get_template_directory() . '/starter-content/services/';
		$seed = json_decode( file_get_contents( $dir . 'content.json' ), true, 512, JSON_THROW_ON_ERROR );
		foreach ( $seed['media'] as $key => $alt ) {
			if ( ! isset( $this->ids[ 'media:' . $key ] ) || ! get_option( 'vp_detail_media_imported' ) ) {
				$this->media( $key, $alt );
			}
		}
		update_option( 'vp_detail_media_imported', 1, false );
		foreach ( $seed['services'] as $key => $fields ) {
			$id = $this->ids[ 'post:' . $key ] ?? 0;
			if ( 'service' !== get_post_type( $id ) ) { continue; }
			$installed = get_post_meta( $id, '_vp_detail_imported', true );
			if ( ! get_post_meta( $id, '_vp_service_builder_version', true ) && ! metadata_exists( 'post', $id, '_service_sections' ) ) {
				$body = get_post_field( 'post_content', $id, 'raw' );
				$fresh = ! $installed && '' === trim( $body );
				$rows = $fresh ? $this->design_rows( $key ) : vp_service_make_rows( $body, $key );
				vp_service_store_rows( $id, $rows );
			}
			if ( $installed ) { continue; }
			$this->fields( 'service', $id, $fields );
			$number = (int) substr( $key, strlen( 'service-' ) );
			foreach ( array( 'submenu:' . $key, 'menu:services:' . ( $number - 1 ) ) as $marker ) {
				$menu_id = $this->ids[ $marker ] ?? 0;
				if ( 'nav_menu_item' !== get_post_type( $menu_id ) || 'custom' !== get_post_meta( $menu_id, '_menu_item_type', true ) ) { continue; }
				$url = get_post_meta( $menu_id, '_menu_item_url', true );
				if ( ! in_array( $url, array( '', '#', '#service-' . $id ), true ) ) { continue; }
				update_post_meta( $menu_id, '_menu_item_object_id', $id );
				update_post_meta( $menu_id, '_menu_item_object', 'service' );
				update_post_meta( $menu_id, '_menu_item_type', 'post_type' );
				clean_post_cache( $menu_id );
			}
			add_post_meta( $id, '_vp_detail_imported', 1, true );
		}
	}

	private function case_studies() {
		if ( get_option( 'vp_case_studies_v1_complete' ) ) { return; }
		$data = json_decode( file_get_contents( get_theme_file_path( 'starter-content/case-studies.json' ) ), true, 512, JSON_THROW_ON_ERROR );
		foreach ( $data['posts'] as $item ) { $this->post( $item ); }
		$page = $this->post( array( 'key' => 'case-index', 'type' => 'page', 'title' => 'Case Study', 'slug' => 'case-study', 'fields' => array() ) );
		if ( $page ) {
			add_post_meta( $page, '_wp_page_template', 'page-case-studies.php', true );
			$this->fields( 'case_index', $page, array( 'directory_sections' => $data['directory'] ) );
			foreach ( $this->data['menus'] as $location => $items ) {
				foreach ( $items as $index => $item ) {
					if ( '#client-stories' !== $item[1] || 'Case Study' !== $item[0] ) { continue; }
					$id = $this->ids[ 'menu:' . $location . ':' . $index ] ?? 0;
					if ( 'custom' === get_post_meta( $id, '_menu_item_type', true ) && '#client-stories' === get_post_meta( $id, '_menu_item_url', true ) ) {
						update_post_meta( $id, '_menu_item_object_id', $page );
						update_post_meta( $id, '_menu_item_object', 'page' );
						update_post_meta( $id, '_menu_item_type', 'post_type' );
						clean_post_cache( $id );
					}
				}
			}
		}
		update_option( 'vp_case_studies_v1_complete', 1, false );
	}

	private function article_blocks( $blocks ) {
		$content = array();
		foreach ( $blocks as list( $type, $value ) ) {
			switch ( $type ) {
				case 'image':
					$id = $this->ids[ 'media:' . $value ] ?? 0;
					if ( ! $id ) { continue 2; }
					$src = wp_get_attachment_image_url( $id, 'large' );
					$alt = get_post_meta( $id, '_wp_attachment_image_alt', true );
					$content[] = '<!-- wp:image ' . wp_json_encode( array( 'id' => $id, 'sizeSlug' => 'large', 'linkDestination' => 'none' ) ) . ' --><figure class="wp-block-image size-large"><img src="' . esc_url( $src ) . '" alt="' . esc_attr( $alt ) . '" class="wp-image-' . absint( $id ) . '"/></figure><!-- /wp:image -->';
					break;
				case 'list':
					$items = array();
					foreach ( $value as $text ) { $items[] = '<!-- wp:list-item --><li>' . esc_html( $text ) . '</li><!-- /wp:list-item -->'; }
					$content[] = '<!-- wp:list --><ul class="wp-block-list">' . implode( "\n", $items ) . '</ul><!-- /wp:list -->';
					break;
				case 'separator':
					$content[] = '<!-- wp:separator --><hr class="wp-block-separator has-alpha-channel-opacity"/><!-- /wp:separator -->';
					break;
				case 'heading':
					$content[] = '<!-- wp:heading --><h2 class="wp-block-heading">' . esc_html( $value ) . '</h2><!-- /wp:heading -->';
					break;
				default:
					$content[] = '<!-- wp:paragraph --><p>' . esc_html( $value ) . '</p><!-- /wp:paragraph -->';
			}
		}
		return implode( "\n\n", $content );
	}

	private function editorial_pages() {
		if ( get_option( 'vp_editorial_import_v1' ) ) { return; }
		$data = json_decode( file_get_contents( get_theme_file_path( 'starter-content/editorial.json' ) ), true, 512, JSON_THROW_ON_ERROR );
		foreach ( $data['media'] as $key => $alt ) { $this->media( $key, $alt ); }
		foreach ( array( 'article-5' => 100, 'article-6' => 26.44 ) as $image => $focus ) {
			add_post_meta( $this->ids[ 'media:' . $image ], '_vp_card_focus', $focus, true );
		}
		foreach ( $data['posts'] as $post ) { $this->post( $post ); }

		$article = $this->ids['post:article-1'] ?? 0;
		$originals = array_column( $this->data['posts'], 'content', 'key' );
		if ( $article && get_post( $article ) && get_post_field( 'post_content', $article ) === ( $originals['article-1'] ?? null ) ) {
			$term = term_exists( 'Girish', 'vp_contributor' ) ?: $this->check( wp_insert_term( 'Girish', 'vp_contributor', array( 'description' => $data['author_bio'] ) ) );
			$author = (int) $term['term_id'];
			if ( ! metadata_exists( 'term', $author, 'portrait' ) ) { update_field( 'field_vp_author_portrait', $this->ids['media:author-girish'], 'term_' . $author ); }
			$this->check( wp_set_post_terms( $article, array( $author ), 'vp_contributor', true ) );
			$this->check( wp_set_post_tags( $article, $data['tags'], true ) );
			if ( ! metadata_exists( 'post', $article, 'article_cover' ) ) { update_field( 'field_vp_post_cover', $this->ids['media:newsletter-cover'], $article ); }
			$this->check( wp_update_post( wp_slash( array( 'ID' => $article, 'post_content' => $this->article_blocks( $data['article'] ) ) ), true ) );
		}

		$terms = array();
		foreach ( array( 'Newsletter', 'Team Development', 'Personal Development' ) as $name ) {
			$term = get_term_by( 'name', $name, 'category' );
			if ( $term ) { $terms[] = $term->term_id; }
		}
		$data['blog'][1]['categories'] = $terms;
		foreach ( array( 'about' => 'About Us', 'blog' => 'Blog' ) as $key => $label ) {
			$page = $this->post( array( 'key' => $key, 'title' => $label, 'type' => 'page', 'slug' => $key, 'fields' => array() ) );
			if ( ! $page ) { continue; }
			add_post_meta( $page, '_wp_page_template', 'page-' . $key . '.php', true );
			$this->fields( $key, $page, array( $key . '_sections' => $data[ $key ] ) );
			$this->link_menu_page( $label, $page );
		}
		update_option( 'vp_editorial_import_v1', 1, false );
	}


	private function link_menu_page( $label, $page ) {
		foreach ( $this->data['menus'] as $location => $items ) {
			foreach ( $items as $index => $item ) {
				if ( $item[0] !== $label ) { continue; }
				$id = $this->ids[ 'menu:' . $location . ':' . $index ] ?? 0;
				if ( ! $id || 'custom' !== get_post_meta( $id, '_menu_item_type', true ) || ! in_array( get_post_meta( $id, '_menu_item_url', true ), array( $item[1], '#' ), true ) ) { continue; }
				update_post_meta( $id, '_menu_item_object_id', $page );
				update_post_meta( $id, '_menu_item_object', 'page' );
				update_post_meta( $id, '_menu_item_type', 'post_type' );
				clean_post_cache( $id );
			}
		}
	}

	private function information_pages() {
		$pages = json_decode( file_get_contents( get_theme_file_path( 'starter-content/information-pages.json' ) ), true, 512, JSON_THROW_ON_ERROR );
		$this->retire_extra_starter_pages( $pages );
		$contact = $this->ids['post:contact-us'] ?? 0;
		foreach ( $pages as $slug => $spec ) {
			if ( isset( $this->ids[ 'system-page:' . $slug ] ) ) { continue; }
			$existing = get_page_by_path( $slug, OBJECT, 'page' );
			$privacy = 'privacy-policy' === $slug;
			if ( $privacy && get_privacy_policy_url() ) {
				$existing = get_post( get_option( 'wp_page_for_privacy_policy' ) );
			}
			$replace_core_sample = false;
			if ( $privacy && $existing && 'draft' === $existing->post_status ) {
				require_once ABSPATH . 'wp-admin/includes/class-wp-privacy-policy-content.php';
				$replace_core_sample = WP_Privacy_Policy_Content::get_default_content() === $existing->post_content;
			}
			if ( $existing && ! $replace_core_sample ) {
				$id = $existing->ID;
			} else {
				$content = strtr( $spec['content'], array( '{{contact}}' => esc_url( get_permalink( $contact ) ), '{{privacy}}' => esc_url( get_privacy_policy_url() ) ) );
				$id = $this->check( wp_insert_post( wp_slash( array(
					'ID' => $replace_core_sample ? $existing->ID : 0, 'post_title' => $spec['title'], 'post_name' => $slug, 'post_type' => 'page',
					'post_status' => 'publish', 'post_content' => $content, 'page_template' => 'page-information.php', 'comment_status' => 'closed',
				) ), true ) );
			}
			if ( $privacy && 'publish' === get_post_status( $id ) ) { update_option( 'wp_page_for_privacy_policy', $id ); }
			$this->remember( 'system-page:' . $slug, $id );
			$this->link_menu_page( $spec['title'], $id );
		}
		if ( ! get_option( 'vp_editorial_public_copy_v1' ) ) {
			$editorial = wp_json_file_decode( get_theme_file_path( 'starter-content/editorial.json' ), array( 'associative' => true ) );
			foreach ( array( 'about' => 'quote', 'blog' => 'blog_hero' ) as $page_key => $layout ) {
				$id = $this->ids[ 'post:' . $page_key ] ?? 0;
				if ( ! $id ) { continue; }
				$rows_key = $page_key . '_sections';
				foreach ( (array) get_post_meta( $id, $rows_key, true ) as $index => $row_layout ) {
					if ( $row_layout !== $layout ) { continue; }
					$key = $rows_key . '_' . $index . ( 'quote' === $layout ? '_url' : '_body' );
					$previous = get_post_meta( $id, $key, true );
					if ( 'quote' === $layout && '#contact' === $previous ) {
						update_post_meta( $id, $key, 'https://tidycal.com/victus-people/askusanything', $previous );
					} elseif ( 'blog_hero' === $layout && md5( $previous ) === 'baf14e89013d4852e8908fe6bcf2487d' ) {
						update_post_meta( $id, $key, $editorial['blog'][0]['body'], $previous );
					}
				}
			}
			$author = get_term_by( 'name', 'Girish', 'vp_contributor' );
			if ( $author && md5( $author->description ) === '5903949443603b828576ae9cf6edc849' ) {
				$this->check( wp_update_term( $author->term_id, 'vp_contributor', array( 'description' => $editorial['author_bio'] ) ) );
			}
			update_option( 'vp_editorial_public_copy_v1', 1, false );
		}
		if ( ! get_option( 'vp_public_destinations_v1' ) ) {
			$links = array( 'instagram' => 'https://www.instagram.com/victuspeople/', 'tiktok' => 'https://www.tiktok.com/@victuspeople', 'linkedin' => 'https://www.linkedin.com/company/victus-people/', 'youtube' => 'https://www.youtube.com/@Victuspeople' );
			foreach ( (array) ( get_field( 'socials', 'option' ) ?: array() ) as $index => $row ) {
				if ( empty( $row['url'] ) && isset( $links[ $row['platform'] ] ) ) { update_sub_field( array( 'socials', $index + 1, 'url' ), $links[ $row['platform'] ], 'option' ); }
			}
			update_option( 'vp_public_destinations_v1', 1, false );
		}
	}

	// Version 2.11.0 added four pages outside the design. Draft only the original,
	// unedited starter copies. Menu IDs identify the links that release appended.
	private function retire_extra_starter_pages( $policies ) {
		if ( empty( $this->ids['system-menu:services'] ) && empty( $this->ids['system-page:services'] ) ) { return; }
		if ( get_option( 'vp_retired_extra_pages_v1' ) ) { return; }
		$originals = array(
			'services' => 'a7f52bbf71bef576cf77884bb7a066870c4b34e078087bd4c1e44a90cef4a177',
			'registration-form-in-person-event' => '9b0375d5bff635e48735827b82a7783df75a6e81e034c225a3c711bb609a484c',
			'registration-form-webinar' => '21cf59bb8ff5bf982d9cff20b84c13ed15649f45aff7fed6a6a9d87364454aa0',
			'workshop-feedback' => '8dc0ccb8ccab0d2e3fdf05b33e1bcea2719a424c9de95e42bd0ab9cc394826ea',
		);
		$menu = $this->ids['menu:explore'] ?? 0;
		foreach ( $originals as $slug => $hash ) {
			$id = $this->ids[ 'system-page:' . $slug ] ?? 0;
			$item = $this->ids[ 'system-menu:' . $slug ] ?? 0;
			if ( $id && $item && $menu && has_term( $menu, 'nav_menu', $item ) && (int) get_post_meta( $item, '_menu_item_object_id', true ) === $id ) {
				$this->check( wp_remove_object_terms( $item, $menu, 'nav_menu' ) );
			}
			$page = $id ? get_post( $id ) : null;
			if ( ! $page || 'page' !== $page->post_type || $slug !== $page->post_name || 'publish' !== $page->post_status ) { continue; }
			$tokens = array( '[fluentform id="' . vp_form_id( $slug ) . '"]' => '[fluentform id="{{form}}"]' );
			if ( $policy = get_privacy_policy_url() ) { $tokens[ esc_url( $policy ) ] = '{{privacy}}'; }
			if ( $hash === hash( 'sha256', strtr( $page->post_content, $tokens ) ) ) {
				$this->check( wp_update_post( array( 'ID' => $id, 'post_status' => 'draft', 'page_template' => 'page-information.php' ), true ) );
			}
		}
		// Update the two starter notices only if their published wording still matches the originals.
		$old_notices = array( 'privacy-policy' => 'a34ca4ac59f86584ce91bc72ea45aa83c6c453c358d264adf4ae7b4b012cef68', 'terms-of-use' => 'aceb2571bcf1217d9572656c4f8dd153ed6f68970bc4cc68fee48caa54318345' );
		$urls = array( '{{contact}}' => esc_url( vp_contact_permalink() ), '{{privacy}}' => esc_url( get_privacy_policy_url() ) );
		foreach ( $old_notices as $slug => $hash ) {
			$id = $this->ids[ 'system-page:' . $slug ] ?? 0;
			if ( ! $id ) { continue; }
			$content = get_post_field( 'post_content', $id, 'raw' );
			if ( $hash === hash( 'sha256', strtr( $content, array_flip( array_filter( $urls ) ) ) ) ) {
				$this->check( wp_update_post( wp_slash( array( 'ID' => $id, 'post_content' => strtr( $policies[ $slug ]['content'], $urls ) ) ), true ) );
			}
		}
		update_option( 'vp_retired_extra_pages_v1', 1, false );
	}

	private function event_contact_pages() {
		if ( get_option( 'vp_event_contact_v1' ) ) { return; }
		$data = json_decode( file_get_contents( get_theme_file_path( 'starter-content/event-contact.json' ) ), true, 512, JSON_THROW_ON_ERROR );
		foreach ( $data['media'] as $name => $alt ) { $this->media( $name, $alt ); }
		foreach ( array( 'contact' => array( 'contact-us', 'Contact Us' ), 'event' => array( 'i2i-live-event', 'i2i Live Event' ) ) as $kind => $details ) {
			list( $slug, $title ) = $details;
			$page = $this->post( array( 'key' => $slug, 'slug' => $slug, 'title' => $title, 'type' => 'page', 'fields' => array() ) );
			if ( ! $page ) { continue; }
			add_post_meta( $page, '_wp_page_template', 'page-' . $slug . '.php', true );
			$this->fields( $kind, $page, array( $kind . '_sections' => $data[ $kind ] ) );
			$this->link_menu_page( $title, $page );
		}
		update_option( 'vp_event_contact_v1', 1, false );
	}

	private function free_resources() {
		if ( get_option( 'vp_free_resources_v1_complete' ) ) { return; }
		$data = json_decode( file_get_contents( get_theme_file_path( 'starter-content/free-resources.json' ) ), true, 512, JSON_THROW_ON_ERROR );
		$terms = array();
		foreach ( $data['categories'] as $name ) {
			$term = term_exists( $name, 'vp_resource_category' ) ?: $this->check( wp_insert_term( $name, 'vp_resource_category' ) );
			$terms[ $name ] = (int) $term['term_id'];
		}
		foreach ( $data['media'] as $name => $alt ) { $this->media( $name, $alt ); }
		foreach ( $data['resources'] as $item ) {
			$item['fields']['resource_categories'] = array( $terms[ $item['term'] ] );
			$this->post( $item );
		}
		$page = $this->post( array( 'key' => 'free-resources', 'title' => 'Free Resources', 'type' => 'page', 'slug' => 'free-resources', 'fields' => array() ) );
		if ( $page ) {
			add_post_meta( $page, '_wp_page_template', 'page-free-resources.php', true );
			foreach ( $data['sections'] as &$section ) {
				if ( 'resource_directory' === $section['acf_fc_layout'] ) {
					$section['category_order'] = array_values( $terms );
					$section['initial_category'] = $terms['Leadership Development'];
				}
			}
			unset( $section );
			$this->fields( 'resources', $page, array( 'resources_sections' => $data['sections'] ) );
			$this->link_menu_page( 'Free Resources', $page );
		}
		update_option( 'vp_free_resources_v1_complete', 1, false );
	}

	private function menus() {
		$locations = get_nav_menu_locations();
		foreach ( $this->data['menus'] as $location => $items ) {
			if ( ! empty( $locations[ $location ] ) ) { continue; }
			$key = 'menu:' . $location;
			$name = 'Victus People — ' . ucfirst( $location );
			$menu = $this->ids[ $key ] ?? 0;
			if ( ! $menu ) {
				// An independently created menu with the same name belongs to its editor.
				if ( wp_get_nav_menu_object( $name ) ) { $name .= ' (starter)'; }
				$menu = $this->remember( $key, $this->check( wp_create_nav_menu( $name ) ) );
			}
			if ( ! wp_get_nav_menu_object( $menu ) ) { continue; }
			foreach ( $items as $i => $row ) {
				$item_key = $key . ':' . $i;
				if ( isset( $this->ids[ $item_key ] ) ) { continue; }
				$id = $this->check( wp_update_nav_menu_item( $menu, 0, array(
					'menu-item-title' => $row[0], 'menu-item-url' => $row[1], 'menu-item-type' => 'custom', 'menu-item-status' => 'publish', 'menu-item-position' => $i + 1,
				) ) );
				$this->remember( $item_key, $id );
			}
			$locations[ $location ] = $menu;
			set_theme_mod( 'nav_menu_locations', $locations );
		}
	}
}

add_action( 'admin_menu', function () {
	add_theme_page( 'Starter content', 'Starter content', 'edit_theme_options', 'vp-starter', function () {
		echo '<div class="wrap"><h1>Victus People starter content</h1><p>Import the site pages, services and case studies, resources, articles and media. Activate Advanced Custom Fields PRO and Fluent Forms (free) first. The import also creates the contact and resource request forms. Run it again to add new starter items while retaining your edits.</p>';
		if ( isset( $_POST['vp_import'] ) && current_user_can( 'edit_theme_options' ) ) {
			check_admin_referer( 'vp_import' );
			try { $message = ( new VP_Starter_Import() )->run(); }
			catch ( Throwable $e ) { $message = $e->getMessage(); }
			echo '<p role="status">' . esc_html( $message ) . '</p>';
		}
		echo '<form method="post">';
		wp_nonce_field( 'vp_import' );
		submit_button( 'Import starter content', 'primary', 'vp_import' );
		echo '</form></div>';
	} );
} );
if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command( 'victus import', function () {
		try { WP_CLI::success( ( new VP_Starter_Import() )->run() ); }
		catch ( Throwable $e ) { WP_CLI::error( $e->getMessage() ); }
	} );
}
