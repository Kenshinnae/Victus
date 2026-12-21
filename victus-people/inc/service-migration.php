<?php
defined( 'ABSPATH' ) || exit;

/** Read old service pages and the portable starter designs into named ACF fields. */
function vp_service_elements( $element ) {
	$nodes = array();
	foreach ( $element->childNodes as $child ) {
		if ( $child instanceof DOMElement ) { $nodes[] = $child; }
	}
	return $nodes;
}

function vp_service_inner( $element ) {
	$value = '';
	foreach ( $element->childNodes as $child ) {
		if ( ! ( $child instanceof DOMComment ) ) { $value .= $element->ownerDocument->saveHTML( $child ); }
	}
	return $value;
}

function vp_service_lines( $element ) {
	return html_entity_decode( wp_strip_all_tags( preg_replace( '~<br\s*/?>~i', "\n", vp_service_inner( $element ) ) ), ENT_QUOTES | ENT_HTML5, 'UTF-8' );
}

function vp_service_attachment( $element ) {
	$image = $element->getElementsByTagName( 'img' )->item( 0 );
	if ( ! $image ) { return 0; }
	if ( preg_match( '/\bwp-image-(\d+)/', $image->getAttribute( 'class' ), $match ) ) { return (int) $match[1]; }
	$id = attachment_url_to_postid( $image->getAttribute( 'src' ) );
	if ( ! $id && $image->getAttribute( 'src' ) ) { throw new UnexpectedValueException( 'Image is outside the Media Library.' ); }
	return $id;
}

function vp_service_matches( $node, $element ) {
	if ( isset( $node['item'] ) ) { $node = $node['item']; }
	if ( ! $element || $node['tag'] !== $element->tagName ) { return false; }
	$classes = preg_split( '/\s+/', $element->getAttribute( 'class' ), -1, PREG_SPLIT_NO_EMPTY );
	foreach ( $node['styles'] ?? array( $node['class'] ?? '' ) as $style ) {
		if ( ! array_diff( preg_split( '/\s+/', $style, -1, PREG_SPLIT_NO_EMPTY ), $classes ) ) { return true; }
	}
	return false;
}

function vp_service_read_node( $node, $element, &$row ) {
	$kind = $node['kind'] ?? 'container';
	$key = $node['field'] ?? '';
	if ( isset( $node['style_field'] ) ) {
		$variant = array_search( $element->getAttribute( 'class' ), $node['styles'], true );
		$row[ $node['style_field'] ] = false === $variant ? '1' : (string) $variant;
	}
	switch ( $kind ) {
		case 'text':
		case 'rich':
			if ( 'text' === $kind ) {
				foreach ( vp_service_elements( $element ) as $inline ) {
					if ( 'br' !== $inline->tagName ) { throw new UnexpectedValueException( 'Custom inline formatting.' ); }
				}
			}
			$row[ $key ] = 'rich' === $kind ? vp_service_inner( $element ) : vp_service_lines( $element );
			if ( isset( $node['url'] ) ) { $row[ $node['url'] ] = $element->getAttribute( 'href' ); }
			return;
		case 'image':
			$row[ $key ] = vp_service_attachment( $element );
			$link = $element->getElementsByTagName( 'a' )->item( 0 );
			$row[ $node['url'] ] = $link ? $link->getAttribute( 'href' ) : '';
			return;
		case 'icon':
			if ( $key ) {
				$icon = $element->getElementsByTagName( 'img' )->item( 0 );
				if ( ! $icon ) { throw new UnexpectedValueException( 'Custom icon.' ); }
				$row[ $key ] = basename( $icon->getAttribute( 'src' ) );
			}
			return;
		case 'details':
			$children = vp_service_elements( $element );
			$summary = array_shift( $children );
			if ( ! $summary || 'summary' !== $summary->tagName ) { throw new UnexpectedValueException( 'Custom accordion.' ); }
			$row[ $node['title'] ] = vp_service_lines( $summary );
			$body = '';
			foreach ( $children as $child ) { $body .= $element->ownerDocument->saveHTML( $child ); }
			$row[ $node['body'] ] = $body;
			return;
		case 'gallery':
			$row[ $key ] = array_map( 'vp_service_attachment', vp_service_elements( $element ) );
			return;
	}

	$children = vp_service_elements( $element );
	$i = 0;
	foreach ( $node['children'] ?? array() as $position => $slot ) {
		$type = $slot['kind'] ?? '';
		if ( 'repeat' === $type || 'paragraphs' === $type ) {
			$items = array();
			while ( isset( $children[ $i ] ) && vp_service_matches( $slot, $children[ $i ] ) ) {
				if ( 'paragraphs' === $type ) { $items[] = '<p>' . vp_service_inner( $children[ $i ] ) . '</p>'; }
				else {
					$item = array();
					vp_service_read_node( $slot['item'], $children[ $i ], $item );
					$items[] = $item;
				}
				++$i;
			}
			$row[ $slot['field'] ] = 'paragraphs' === $type ? implode( "\n", $items ) : $items;
			continue;
		}
		if ( ! isset( $children[ $i ] ) || ! vp_service_matches( $slot, $children[ $i ] ) ) {
			throw new UnexpectedValueException( 'Expected ' . ( $slot['class'] ?? $slot['tag'] ) . ', found ' . ( isset( $children[ $i ] ) ? $children[ $i ]->getAttribute( 'class' ) : 'end of section' ) );
		}
		vp_service_read_node( $slot, $children[ $i++ ], $row );
	}
	if ( count( $children ) !== $i ) { throw new UnexpectedValueException( 'Custom section contents.' ); }
}

function vp_service_named_blocks( $html ) {
	return array_values( array_filter( parse_blocks( $html ), static function ( $block ) {
		return ! empty( $block['blockName'] ) || '' !== trim( $block['innerHTML'] );
	} ) );
}

function vp_service_make_rows( $content, $design = '', $strict = false ) {
	$dir = get_template_directory() . '/starter-content/services/';
	$orders = wp_json_file_decode( $dir . 'section-order.json', array( 'associative' => true ) );
	static $names;
	if ( ! isset( $names ) ) {
		$names = wp_json_file_decode( $dir . 'legacy-section-names.json', array( 'associative' => true ) );
	}
	$map = $names[ $design ] ?? array();
	foreach ( $names as $labels ) { $map += $labels; }
	$rows = array();
	foreach ( vp_service_named_blocks( $content ) as $i => $block ) {
		$name = $map[ $block['attrs']['metadata']['name'] ?? '' ] ?? ( $orders[ $design ][ $i ] ?? '' );
		$original = preg_replace( '/<!--.*?-->/s', '', serialize_block( $block ) );
		// The old comparison uses retired fields. Keep its saved markup editable in full.
		if ( $name && ( $design || 'comparison' !== $name ) ) {
			$doc = new DOMDocument();
			$doc->loadHTML( '<html><head><meta charset="utf-8"></head><body>' . $original . '</body></html>', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING );
			$top = vp_service_elements( $doc->getElementsByTagName( 'body' )->item( 0 ) );
			$template = vp_service_layout( $name );
			try {
				if ( ! $template || 1 !== count( $top ) || ! vp_service_matches( $template, $top[0] ) ) { throw new UnexpectedValueException( 'Custom design.' ); }
				$row = array( 'acf_fc_layout' => $name );
				vp_service_read_node( $template, $top[0], $row );
				$rows[] = $row;
				continue;
			} catch ( UnexpectedValueException $e ) {
				if ( $strict ) { throw new RuntimeException( $design . ' / ' . $name . ': ' . $e->getMessage() ); }
			}
		}
		// Independently authored legacy sections remain editable and retain their original markup.
		$rows[] = array( 'acf_fc_layout' => 'editorial', 'editorial_copy' => wp_kses_post( $original ) );
	}
	return $rows;
}

function vp_service_store_rows( $id, $rows ) {
	update_field( 'field_vp_service_service_sections', $rows, $id );
	if ( (array) get_post_meta( $id, 'service_sections', true ) !== wp_list_pluck( $rows, 'acf_fc_layout' ) && $rows ) {
		throw new RuntimeException( 'The service sections could not be saved.' );
	}
	update_post_meta( $id, '_vp_service_builder_version', 1 );
}

// ACF renders flexible rows and nested repeater items by field key.
function vp_service_editor_values( $row, $fields ) {
	$values = array();
	foreach ( $fields as $field ) {
		if ( ! isset( $row[ $field['name'] ] ) ) { continue; }
		$value = $row[ $field['name'] ];
		if ( 'repeater' === $field['type'] ) {
			foreach ( $value as $i => $item ) {
				$value[ $i ] = vp_service_editor_values( $item, $field['sub_fields'] );
			}
		}
		$values[ $field['key'] ] = $value;
	}
	return $values;
}

// Populate the edit form from the saved body without writing on editor load.
add_filter( 'acf/prepare_field/key=field_vp_service_service_sections', static function ( $field ) {
	$id = acf_get_valid_post_id();
	if ( ! empty( $field['value'] ) || ! is_numeric( $id ) || 'service' !== get_post_type( $id ) || ! current_user_can( 'edit_post', $id ) ) { return $field; }
	$body = vp_service_legacy_body( $id );
	if ( '' === $body ) { return $field; }
	$layouts = array_column( $field['layouts'], 'sub_fields', 'name' );
	$field['value'] = array();
	foreach ( vp_service_make_rows( $body ) as $row ) {
		$name = $row['acf_fc_layout'];
		$field['value'][] = array( 'acf_fc_layout' => $name ) + vp_service_editor_values( $row, $layouts[ $name ] );
	}
	return $field;
} );

