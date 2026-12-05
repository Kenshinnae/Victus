<?php
defined( 'ABSPATH' ) || exit;

/** Import the public English archive under the existing starter-import lock. */
final class VP_English_Library {
	private $data;
	private $ids;
	private $files = array();
	private $tokens = array();
	private $old_urls = array();

	private function checked( $value ) {
		if ( is_wp_error( $value ) ) { throw new RuntimeException( $value->get_error_message() ); }
		return $value;
	}

	public function run( $ids ) {
		if ( get_option( 'vp_english_library_v1' ) ) { return; }
		$this->ids = $ids;
		$this->data = wp_json_file_decode( get_theme_file_path( 'starter-content/english-library.json' ), array( 'associative' => true ) );
		if ( empty( $this->data['articles'] ) ) { throw new RuntimeException( 'The English content archive is missing.' ); }
		foreach ( $this->data['library'] as $file => $title ) {
			$id = $this->attachment( $file, $title );
			$this->files[ $file ] = $id;
			$this->tokens[ '{{url:' . $file . '}}' ] = wp_get_attachment_url( $id );
			$this->tokens[ '{{id:' . $file . '}}' ] = (string) $id;
		}
		foreach ( $this->data['routes'] as $key => $slug ) {
			$id = $ids[ 'post:' . $key ] ?? 0;
			if ( ! $id || ! get_post( $id ) ) { continue; }
			$old = get_post_field( 'post_name', $id );
			$old_path = ( 'service' === get_post_type( $id ) ? '/services/' : '/' ) . $old . '/';
			$this->save_slug( $id, $slug );
			$this->old_urls[ home_url( $old_path ) ] = get_permalink( $id );
		}
		$this->tokens['{{site}}'] = untrailingslashit( home_url() );
		$directory = get_permalink( $ids['post:free-resources'] );
		foreach ( $this->data['pages'] as $key => $fields ) {
			if ( 0 === strpos( $key, 'free-resource-' ) && isset( $ids[ 'post:' . $key ] ) ) {
				$this->tokens[ '{{request:' . $key . '}}' ] = add_query_arg( 'vp_resource_request', $ids[ 'post:' . $key ], $directory );
			}
		}
		foreach ( $this->data['articles'] as $article ) { $this->article( $article ); }
		foreach ( array( 'system-page:privacy-policy', 'system-page:terms-of-use' ) as $key ) {
			$id = $ids[ $key ] ?? 0;
			if ( ! $id ) { continue; }
			$body = get_post_field( 'post_content', $id, 'raw' );
			$updated = str_replace( home_url( '/contact-us/' ), vp_contact_permalink(), $body );
			if ( $body !== $updated ) { $this->checked( wp_update_post( wp_slash( array( 'ID' => $id, 'post_content' => $updated ) ), true ) ); }
		}
		$this->pages();
		$this->settings();
		$this->download_form();
		update_option( 'vp_english_library_v1', 1, false );
	}

	private function download_form() {
		$form = \FluentForm\App\Models\Form::find( vp_form_id( 'download' ) );
		if ( ! $form ) { return; }
		$config = json_decode( $form->form_fields, true );
		foreach ( $config['fields'] as $index => $field ) {
			if ( 'resource_email' === ( $field['attributes']['name'] ?? '' ) && 'Your email address' === ( $field['attributes']['placeholder'] ?? '' ) ) {
				$config['fields'][ $index ]['attributes']['placeholder'] = 'Your Email....';
				$form->form_fields = wp_json_encode( $config );
				$form->save();
				break;
			}
		}
	}

	private function attachment( $file, $title ) {
		$found = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'fields' => 'ids', 'numberposts' => 1, 'meta_key' => '_vp_library_file', 'meta_value' => $file ) );
		$id = $found ? $found[0] : 0;
		if ( ! $id ) {
			$path = get_theme_file_path( 'starter-content/library/' . basename( $file ) );
			if ( ! is_readable( $path ) ) { throw new RuntimeException( 'Missing library file ' . $file ); }
			$upload = wp_upload_bits( $file, null, file_get_contents( $path ) );
			if ( $upload['error'] ) { throw new RuntimeException( $upload['error'] ); }
			$type = wp_check_filetype( $file );
			$id = $this->checked( wp_insert_attachment( array(
				'post_title' => $title, 'post_name' => sanitize_title( pathinfo( $file, PATHINFO_FILENAME ) ), 'post_mime_type' => $type['type'], 'post_status' => 'inherit',
				'meta_input' => array( '_vp_library_file' => $file, '_wp_attachment_image_alt' => $title ),
			), $upload['file'], 0, true ) );
		}
		if ( wp_attachment_is_image( $id ) && ! wp_get_attachment_metadata( $id ) ) {
			$meta = wp_generate_attachment_metadata( $id, get_attached_file( $id ) );
			if ( ! $meta ) { throw new RuntimeException( 'Could not prepare responsive images for ' . $file ); }
			wp_update_attachment_metadata( $id, $meta );
		}
		return $id;
	}

	private function save_slug( $id, $slug ) {
		if ( get_post_field( 'post_name', $id ) === $slug ) { return; }
		$this->checked( wp_update_post( array( 'ID' => $id, 'post_name' => $slug ), true ) );
		if ( get_post_field( 'post_name', $id ) !== $slug ) { throw new RuntimeException( 'The requested permalink is already in use: ' . $slug ); }
	}

	private function fill( $text ) {
		$value = strtr( $text, $this->tokens );
		if ( preg_match( '/\{\{(?:id|url|request|site)[:}]/', $value ) ) { throw new RuntimeException( 'Unresolved content reference.' ); }
		return $value;
	}

	private function article( $item ) {
		$key = 'post:' . $item['key'];
		$id = $this->ids[ $key ] ?? 0;
		if ( ! $id ) {
			$found = get_posts( array( 'post_type' => 'post', 'post_status' => 'any', 'fields' => 'ids', 'numberposts' => 1, 'meta_key' => '_vp_public_post_id', 'meta_value' => $item['source_id'] ) );
			$id = $found ? $found[0] : 0;
		}
		if ( $id && ( ! get_post( $id ) || get_post_meta( $id, '_vp_public_post_complete', true ) ) ) { return; }
		$conflict = get_page_by_path( $item['slug'], OBJECT, array( 'post' ) );
		if ( $conflict && (int) $id !== $conflict->ID ) { throw new RuntimeException( 'Another article uses /' . $item['slug'] . '/.' ); }
		$post = array(
			'post_type' => 'post', 'post_name' => $item['slug'], 'post_title' => $item['title'],
			'post_date' => $item['date'], 'post_date_gmt' => $item['gmt'], 'post_content' => $this->fill( $item['content'] ),
			'meta_input' => array( '_vp_public_post_id' => $item['source_id'] ),
		);
		if ( $id ) {
			$old = get_permalink( $id );
			$post['ID'] = $id;
			$this->checked( wp_update_post( wp_slash( $post ), true ) );
			$this->old_urls[ $old ] = get_permalink( $id );
		} else {
			$post['post_status'] = 'publish';
			$post['post_author'] = get_post_field( 'post_author', $this->ids['post:article-1'] ?? 0 );
			$id = $this->checked( wp_insert_post( wp_slash( $post ), true ) );
		}
		if ( $item['thumbnail'] ) { set_post_thumbnail( $id, $this->files[ $item['thumbnail'] ] ); }
		$terms = array( 'post_tag' => array(), 'category' => array() );
		foreach ( $item['terms'] as $data ) {
			$tax = $data['taxonomy'];
			$term = get_term_by( 'slug', $data['slug'], $tax );
			if ( ! $term && 'victus-people-newsletter' === $data['slug'] && ( $previous = get_term_by( 'slug', 'newsletter', 'category' ) ) ) {
				$this->checked( wp_update_term( $previous->term_id, 'category', array( 'slug' => $data['slug'], 'name' => $data['name'] ) ) );
				$term = $previous;
			}
			$term_id = $term ? $term->term_id : $this->checked( wp_insert_term( $data['name'], $tax, array( 'slug' => $data['slug'] ) ) )['term_id'];
			$terms[ $tax ][] = (int) $term_id;
		}
		foreach ( $terms as $tax => $values ) { $this->checked( wp_set_post_terms( $id, $values, $tax ) ); }
		$this->checked( wp_set_object_terms( $id, $item['author'], 'vp_contributor' ) );
		update_post_meta( $id, '_vp_public_post_complete', 1 );
	}

	/** Locate the designed row by layout so an editor's saved order stays intact. */
	private function row_prefix( $id, $layout ) {
		$group = 'service' === get_post_type( $id ) ? 'service_sections' : 'event_sections';
		$index = array_search( $layout, (array) get_post_meta( $id, $group, true ), true );
		return false === $index ? '' : $group . '_' . $index . '_';
	}

	private function pages() {
		$replace = array();
		foreach ( $this->data['matches'] as $seed => $file ) {
			if ( isset( $this->ids[ 'media:' . $seed ] ) ) { $replace[ $this->ids[ 'media:' . $seed ] ] = $this->files[ $file ]; }
		}
		foreach ( $this->ids as $key => $id ) {
			if ( 0 !== strpos( $key, 'post:' ) || ! get_post( $id ) || 'post' === get_post_type( $id ) ) { continue; }
			$meta = get_post_meta( $id );
			foreach ( $meta as $field => $values ) {
				$ref = $meta[ '_' . $field ][0] ?? '';
				$acf = $ref && 0 === strpos( $ref, 'field_' ) ? acf_get_field( $ref ) : null;
				$value = get_post_meta( $id, $field, true );
				if ( '_thumbnail_id' === $field || 'image' === ( $acf['type'] ?? '' ) ) {
					if ( isset( $replace[ (int) $value ] ) ) { update_post_meta( $id, $field, $replace[ (int) $value ] ); }
				} elseif ( 'gallery' === ( $acf['type'] ?? '' ) && is_array( $value ) ) {
					update_post_meta( $id, $field, array_map( static function ( $image ) use ( $replace ) { return $replace[ $image ] ?? $image; }, $value ) );
				} elseif ( is_string( $value ) && false !== strpos( $value, home_url() ) ) {
					$updated = strtr( $value, $this->old_urls );
					if ( $updated !== $value ) { update_post_meta( $id, $field, wp_slash( $updated ) ); }
				}
			}
			if ( 'post:case-index' === $key ) {
				foreach ( $meta as $field => $values ) {
					if ( preg_match( '/^directory_sections_\d+_url$/', $field ) && '#contact' === $values[0] ) {
						update_post_meta( $id, $field, 'https://tidycal.com/victus-people/askusanything' );
					}
				}
			}
			$spec = $this->data['pages'][ substr( $key, 5 ) ] ?? null;
			if ( ! $spec ) { continue; }
			foreach ( $spec['set'] as $field => $value ) {
				if ( 'resource_file' === $field ) {
					$current = get_post_meta( $id, 'resource_url', true );
					if ( get_post_meta( $id, 'resource_file', true ) || ( $current && $current !== ( $spec['original_url'] ?? '' ) ) ) { continue; }
					update_field( 'field_vp_resource_file', (int) $this->fill( $value ), $id );
					delete_post_meta( $id, 'resource_url' );
				} elseif ( 0 === strpos( $field, 'gallery_video_' ) ) {
					update_field( 'field_vp_home_' . $field, $this->fill( $value ), $id );
				} else {
					update_post_meta( $id, $field, $this->fill( $value ) );
				}
			}
			foreach ( $spec['rows'] as $layout => $fields ) {
				$prefix = $this->row_prefix( $id, $layout );
				if ( ! $prefix ) { continue; }
				foreach ( $fields as $field => $value ) { update_post_meta( $id, $prefix . $field, $this->fill( $value ) ); }
			}
			foreach ( $spec['append'] as $path => $items ) {
				$field = $path;
				if ( false !== strpos( $path, '/' ) ) {
					list( $layout, $name ) = explode( '/', $path, 2 );
					$prefix = $this->row_prefix( $id, $layout );
					if ( ! $prefix ) { continue; }
					$field = $prefix . $name;
				}
				$gallery = array_merge( (array) get_post_meta( $id, $field, true ), array_map( array( $this, 'fill' ), $items ) );
				update_post_meta( $id, $field, array_values( array_unique( array_filter( array_map( 'absint', $gallery ) ) ) ) );
			}
		}
	}

	private function settings() {
		foreach ( $this->data['settings'] as $key => $value ) {
			$current = get_option( 'options_' . $key );
			if ( ! $current || '#contact' === $current || $current === vp_contact_permalink() || isset( $this->old_urls[ $current ] ) ) {
				update_field( 'field_vp_options_' . $key, $this->fill( $value ), 'option' );
			}
		}
		$rows = get_field( 'field_vp_options_socials', 'option' ) ?: array();
		foreach ( $rows as &$row ) {
			if ( ! $row['url'] && isset( $this->data['social'][ $row['platform'] ] ) ) { $row['url'] = $this->data['social'][ $row['platform'] ]; }
		}
		unset( $row );
		if ( $rows ) { update_field( 'field_vp_options_socials', $rows, 'option' ); }
	}
}

