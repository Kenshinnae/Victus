<?php
defined( 'ABSPATH' ) || exit;

// Core copies this ACF bookkeeping alongside content when it creates or restores a revision.
add_action( 'init', function () {
	register_post_meta( 'service', '_service_sections_layout_meta', array(
		'type' => 'object', 'single' => true, 'show_in_rest' => false, 'revisions_enabled' => true,
	) );
}, 20 );

// Prepared layouts apply their own typography. Preserve authored paragraph and line breaks.
add_filter( 'acf/pre_format_value', function ( $result, $value, $post_id, $field, $escape_html ) {
	if ( null === $result && ! $escape_html && ! is_admin() && 'wysiwyg' === $field['type'] && 0 === strpos( $field['key'], 'field_vps_' ) ) {
		return (string) $value;
	}
	return $result;
}, 10, 5 );

// A layout contains only the design's wrappers and named field bindings.
// Page content, images, order and visibility belong to this service's ACF rows.
function vp_service_layout( $name ) {
	static $templates = array();
	if ( ! isset( $templates[ $name ] ) ) {
		$file = get_theme_file_path( 'inc/service-layouts/' . sanitize_key( $name ) . '.json' );
		$templates[ $name ] = is_file( $file ) ? json_decode( file_get_contents( $file ), true ) : array();
	}
	return $templates[ $name ];
}

function vp_service_inline( $html ) {
	$html = preg_replace( '~</p>\s*<p\b[^>]*>~i', '<br>', trim( (string) $html ) );
	return wp_kses( $html, array(
		'br' => array(), 'strong' => array(), 'b' => array(), 'em' => array(), 'i' => array(),
		'u' => array(), 'sup' => array(), 'sub' => array(), 'mark' => array( 'style' => true ),
		'span' => array( 'style' => true ), 'a' => array( 'href' => true, 'rel' => true, 'target' => true ),
	) );
}

function vp_service_paragraphs( $value, $class ) {
	$value = trim( (string) $value );
	$html = wp_kses_post( preg_match( '~^<(?:p|ul|ol|div|blockquote)\b~i', $value ) ? $value : wpautop( $value ) );
	$tags = new WP_HTML_Tag_Processor( $html );
	while ( $tags->next_tag() ) {
		if ( ! in_array( $tags->get_tag(), array( 'P', 'OL', 'UL' ), true ) ) { continue; }
		foreach ( explode( ' ', $class ) as $token ) {
			if ( $token ) { $tags->add_class( $token ); }
		}
	}
	return $tags->get_updated_html();
}

// The original import and the newer English library use different identifiers.
function vp_service_wheel_type( $id ) {
	if ( ! $id ) { return ''; }
	$artwork = get_post_meta( $id, '_vp_library_file', true ) ?: get_post_meta( $id, '_vp_starter_key', true );
	$wheels = array(
		'media:the-four-insights-discovery-colour-energies' => 'energies', 'colourful-personality-b92ed1c3f414.webp' => 'energies',
		'media:the-insights-discovery-colour-wheel' => 'types', 'insight-discovery-5adb168608a9.webp' => 'types',
	);
	return $wheels[ $artwork ] ?? '';
}

// New layouts need no attachment. The original image is also the print and no-JS view.
function vp_service_wheel_image( $wheel ) {
	$images = array(
		'energies' => array( 'the-four-insights-discovery-colour-energies.webp', 'The four Insights Discovery colour energies', 1000, 989 ),
		'types'    => array( 'the-insights-discovery-colour-wheel.webp', 'The Insights Discovery colour wheel', 576, 624 ),
	);
	if ( ! isset( $images[ $wheel ] ) ) { return ''; }
	list( $file, $alt, $width, $height ) = $images[ $wheel ];
	return sprintf(
		'<img src="%s" alt="%s" width="%d" height="%d" loading="lazy" decoding="async">',
		esc_url( get_theme_file_uri( 'starter-content/media/' . $file ) ), esc_attr( $alt ), $width, $height
	);
}

// Keep only actual custom replacements and links editable. Round-trip the old
// values as hidden inputs so ACF can still move them with a reordered layout.
add_filter( 'acf/prepare_field', static function ( $field ) {
	if ( empty( $field['vp_wheel_reference'] ) ) { return $field; }
	$value = $field['value'] ?? '';
	if ( $value && ( 'image' !== $field['type'] || ! vp_service_wheel_type( $value ) ) ) { return $field; }
	$field['type'] = 'vp_wheel_reference';
	$field['wrapper'] = array( 'hidden' => 'hidden' );
	$field['label'] = $field['instructions'] = '';
	return $field;
} );

add_action( 'acf/render_field/type=vp_wheel_reference', static function ( $field ) {
	acf_hidden_input( array( 'name' => $field['name'], 'value' => $field['value'] ?? '' ) );
} );

// Leave ordinary delivery notes as text unless the editor supplied three named stages.
function vp_service_course_steps( $value ) {
	$steps = explode( '→', $value );
	if ( 3 !== count( $steps ) ) { return ''; }
	$items = '';
	foreach ( $steps as $step ) {
		if ( ! preg_match( '/^(.+?)\s*(\([^()]+\))$/u', trim( $step ), $parts ) ) { return ''; }
		$items .= '<li><strong>' . esc_html( $parts[1] ) . '</strong> <span>' . esc_html( $parts[2] ) . '</span></li>';
	}
	return '<ol class="sd-course-steps" role="list">' . $items . '</ol>';
}

function vp_service_node( $node, $row ) {
	$kind  = $node['kind'] ?? 'container';
	$tag   = $node['tag'] ?? 'div';
	$class = $node['styles'][ $row[ $node['style_field'] ?? '' ] ?? '' ] ?? ( $node['class'] ?? '' );
	$class = trim( $class . ' ' . ( $node['presentation'] ?? '' ) );
	$attrs = $class ? ' class="' . esc_attr( $class ) . '"' : '';
	$value = $row[ $node['field'] ?? '' ] ?? '';
	$html  = '';

	switch ( $kind ) {
		case 'repeat':
			$item_node = $node['item'];
			if ( 'details' === ( $item_node['kind'] ?? '' ) ) {
				$item_node['accordion_group'] = wp_unique_id( 'vp-accordion-' );
			}
			foreach ( (array) $value as $item ) {
				if ( is_array( $item ) ) { $html .= vp_service_node( $item_node, $item ); }
			}
			return $html;
		case 'paragraphs':
			return vp_service_paragraphs( $value, $class );
		case 'text':
		case 'rich':
			if ( 'flow' === ( $node['format'] ?? '' ) ) { return vp_service_paragraphs( $value, $class ); }
			if ( 'course-steps' === ( $node['format'] ?? '' ) ) {
				$steps = vp_service_course_steps( $value );
				if ( $steps ) { return $steps; }
			}
			$html = ( 'rich' === $kind || 'inline' === ( $node['format'] ?? '' ) ) ? vp_service_inline( $value ) : nl2br( esc_html( $value ), false );
			if ( 'survey-responses' === ( $node['format'] ?? '' ) && isset( $row['survey_intro'] ) ) {
				$html = preg_replace( '/^([^<\n]+:)(?=<br>)/u', '<strong>$1</strong>', $html );
			}
			if ( '' === trim( $html ) ) { return ''; }
			if ( 'a' === $tag ) {
				$url = vp_url( $row[ $node['url'] ] ?? '' );
				if ( $url ) { $attrs .= ' href="' . $url . '"'; }
				else { $tag = 'span'; }
			}
			break;
		case 'details':
			if ( ! empty( $node['accordion_group'] ) ) { $attrs .= ' name="' . esc_attr( $node['accordion_group'] ) . '"'; }
			$title = trim( (string) ( $row[ $node['title'] ] ?? '' ) );
			if ( '' === $title ) { return ''; }
			$label = esc_html( $title );
			if ( in_array( 'sd-phase', explode( ' ', $class ), true ) ) {
				$parts = explode( ' · ', $title, 2 );
				if ( count( $parts ) === 2 ) {
					$label = '<span class="sd-phase-heading"><span>' . esc_html( $parts[0] ) . '</span><strong>' . esc_html( $parts[1] ) . '</strong></span>';
				}
			}
			$html = '<summary>' . $label . '</summary><div class="disclosure-answer">' . vp_service_paragraphs( $row[ $node['body'] ] ?? '', 'sd-body' ) . '</div>';
			break;
		case 'image':
			$html = vp_photo( $value, 'full' );
			$wheel = $html ? vp_service_wheel_type( $value ) : ( $node['wheel'] ?? '' );
			if ( ! $html && $wheel ) { $html = vp_service_wheel_image( $wheel ); }
			if ( ! $html ) { return ''; }
			$url = vp_url( $row[ $node['url'] ] ?? '' );
			if ( $wheel ) {
				$attrs .= ' data-discovery-wheel="' . esc_attr( $wheel ) . '" id="' . esc_attr( wp_unique_prefixed_id( 'colour-wheel-' . $wheel . '-' ) ) . '"';
				if ( 'types' === $wheel ) {
					$sprite = 'assets/service-icons/discovery-gestures.svg';
					$attrs .= ' data-gestures="' . esc_url( add_query_arg( 'ver', filemtime( get_theme_file_path( $sprite ) ), get_theme_file_uri( $sprite ) ) ) . '"';
				} else {
					ob_start();
					get_template_part( 'template-parts/discovery-energies', null, array(
						'label' => get_post_meta( $value, '_wp_attachment_image_alt', true ) ?: 'The four Insights Discovery colour energies',
						'linked' => (bool) $url,
					) );
					$html .= ob_get_clean();
				}
			}
			if ( $url ) {
				$video = vp_event_youtube_id( html_entity_decode( $url ) );
				$player = $video ? ' data-video="' . esc_attr( $video ) . '" aria-label="' . esc_attr( 'Watch ' . wp_strip_all_tags( $row['heading'] ?? 'video' ) ) . '"' : '';
				$html = '<a href="' . $url . '"' . $player . '>' . $html . '</a>';
			}
			break;
		case 'icon':
			$file = sanitize_file_name( $value ?: $node['asset'] );
			$html = '<img src="' . esc_url( get_theme_file_uri( 'assets/service-icons/' . $file ) ) . '" alt="" width="24" height="24" loading="lazy" decoding="async">';
			break;
		case 'gallery':
			$attrs .= ' tabindex="0" role="region" aria-label="Workshop photos"';
			foreach ( (array) $value as $id ) {
				$img = vp_gallery_photo( $id, array( 'sizes' => '(max-width: 500px) 84vw, 400px' ) );
				if ( $img ) { $html .= '<figure class="' . esc_attr( $node['figure_class'] ) . '">' . $img . '</figure>'; }
			}
			break;
		default:
			if ( 'hr' === $tag ) { return '<hr' . $attrs . '>'; }
			if ( in_array( 'wp-block-button', explode( ' ', $class ), true ) ) {
				$button = $node['children'][0];
				ob_start();
				get_template_part( 'template-parts/cta', null, array(
					'label' => $row[ $button['field'] ] ?? '', 'url' => $row[ $button['url'] ] ?? '',
					'style' => in_array( 'sd-action-orange', explode( ' ', $class ), true ) ? 'orange' : 'navy',
				) );
				$html = ob_get_clean();
				break;
			}
			if ( isset( $node['component'] ) ) {
				if ( 'vp_service_score' === $node['component'] && is_numeric( $row['score_override'] ?? null ) ) {
					ob_start();
					get_template_part( 'template-parts/score', null, array( 'value' => $row['score_override'], 'class' => 'sd-score', 'label' => 'Client satisfaction' ) );
					$html = ob_get_clean();
				} else {
					$html = do_shortcode( '[' . $node['component'] . ']' );
				}
			}
			foreach ( $node['children'] ?? array() as $child ) { $html .= vp_service_node( $child, $row ); }
			// Derived copy is not a separate field in the original import template.
			if ( isset( $node['append'] ) ) { $html .= vp_service_node( $node['append'], $row ); }
			if ( ! $html ) { return ''; }
			if ( in_array( 'sd-gallery', explode( ' ', $class ), true ) ) {
				$attrs .= ' data-gallery';
				foreach ( $node['children'] as $child ) {
					if ( 'gallery' !== ( $child['kind'] ?? '' ) ) { continue; }
					ob_start();
					get_template_part( 'template-parts/slider-controls', null, array( 'count' => count( (array) ( $row[ $child['field'] ] ?? array() ) ), 'label' => 'workshop photo' ) );
					$html .= ob_get_clean();
				}
			}
			if ( preg_match( '/\bsd-link-(assessment|profile|digital|email|podcast|chat)\b/', $class, $match ) ) {
				$resource = $match[1];
				$url = 'email' === $resource ? vp_social_destination( vp_field( 'email', 'option' ) ) : vp_field( 'resource_' . $resource, 'option' );
				if ( $url && false === strpos( $html, '<a ' ) ) {
					$html = preg_replace_callback( '~(<p\b[^>]*>)(.*?)(</p>)~s', static function ( $parts ) use ( $url ) {
						return $parts[1] . '<a class="sd-resource-link" href="' . esc_url( $url ) . '">' . $parts[2] . '</a>' . $parts[3];
					}, $html, 1 );
				}
			}
	}
	return '<' . $tag . $attrs . '>' . $html . '</' . $tag . '>';
}

// Keep the saved comparison visible between installing the theme and applying
// the content update. A saved empty repeater is an intentional editor choice.
function vp_legacy_comparison( $id, $index, $row ) {
	$prefix = 'service_sections_' . $index . '_';
	if ( metadata_exists( 'post', $id, '_' . $prefix . 'models' ) || ! metadata_exists( 'post', $id, '_' . $prefix . 'items' ) ) {
		return '';
	}
	foreach ( array( 'label', 'title', 'description_2', 'photo', 'image_link', 'photo_3', 'image_link_3', 'photo_4', 'image_link_4' ) as $key ) {
		$row[ $key ] = get_post_meta( $id, $prefix . $key, true );
	}
	$row['items'] = array();
	$count = (int) get_post_meta( $id, $prefix . 'items', true );
	for ( $i = 0; $i < $count; ++$i ) {
		$row['items'][] = array(
			'title'       => get_post_meta( $id, $prefix . "items_{$i}_title", true ),
			'description' => get_post_meta( $id, $prefix . "items_{$i}_description", true ),
		);
	}
	return vp_service_node( vp_service_layout( 'comparison' ), $row );
}

function vp_service_legacy_body( $id ) {
	if ( get_post_meta( $id, '_vp_service_builder_version', true ) || metadata_exists( 'post', $id, '_service_sections' ) || metadata_exists( 'post', $id, 'service_sections' ) ) {
		return '';
	}
	return trim( (string) get_post_field( 'post_content', $id, 'raw' ) );
}

function vp_service_body( $id ) {
	if ( '' !== vp_service_legacy_body( $id ) ) {
		// Keep rendering the saved post until an editor saves its builder rows.
		the_content();
		return;
	}
	foreach ( (array) vp_field( 'service_sections', $id ) as $index => $row ) {
		if ( ! is_array( $row ) ) { continue; }
		if ( vp_render_component( $row ) ) { continue; }
		$name = $row['acf_fc_layout'];
		if ( 'comparison' === $name ) {
			if ( empty( $row['models'] ) && empty( $row['energies'] ) ) {
				$legacy = vp_legacy_comparison( $id, $index, $row );
				if ( $legacy ) { echo $legacy; continue; }
			}
			get_template_part( 'template-parts/discovery-comparison', null, $row );
			continue;
		}
		if ( 'editorial' === $name ) {
			$title = $row['editorial_heading'] ?? '';
			echo '<section class="sd-section sd-editorial">';
			if ( $title ) { echo '<h2>' . esc_html( $title ) . '</h2>'; }
			echo wp_kses_post( $row['editorial_copy'] ?? '' ) . '</section>';
			continue;
		}
		if ( 'research_stats' === $name ) {
			// A blank line separates the introduction from the responses in the saved textarea.
			$copy = str_replace( array( "\r\n", "\r" ), "\n", trim( $row['description'] ?? '' ) );
			$parts = preg_split( '/\n[ \t]*\n+/', $copy, 2 );
			if ( 2 === count( $parts ) ) {
				list( $row['survey_intro'], $row['description'] ) = $parts;
			}
		}
		$template = vp_service_layout( $name );
		if ( $template ) { echo vp_service_node( $template, $row ); }
	}
}

add_filter( 'acf/prepare_field/name=design_preset', function ( $field ) {
	$id = acf_get_valid_post_id();
	return is_numeric( $id ) && ( get_post_meta( $id, 'service_sections', true ) || '' !== vp_service_legacy_body( $id ) ) ? false : $field;
} );

add_action( 'acf/save_post', function ( $id ) {
	if ( ! is_numeric( $id ) || 'service' !== get_post_type( $id ) ) { return; }
	update_post_meta( $id, '_vp_service_builder_version', 1 );
	$preset = (int) get_post_meta( $id, 'design_preset', true );
	if ( ! $preset ) { return; }
	if ( $preset <= 5 && ! get_post_meta( $id, 'service_sections', true ) ) {
		try {
			$import = new VP_Starter_Import();
			$import->apply_design( $id, $preset );
		} catch ( Throwable $error ) {
			set_transient( 'vp_preset_error_' . get_current_user_id(), $error->getMessage(), MINUTE_IN_SECONDS );
			return;
		}
	}
	delete_field( 'field_vp_service_design_preset', $id );
}, 20 );


add_action( 'admin_notices', function () {
	$screen = get_current_screen();
	if ( ! $screen || 'service' !== $screen->post_type ) { return; }
	$key = 'vp_preset_error_' . get_current_user_id();
	$error = get_transient( $key );
	if ( $error ) {
		delete_transient( $key );
		echo '<div class="notice notice-error"><p>' . esc_html( 'The starting design could not be loaded. ' . $error ) . '</p></div>';
	}
} );
