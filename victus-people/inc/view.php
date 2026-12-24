<?php
defined( 'ABSPATH' ) || exit;

function vp_field( $name, $id = false ) {
	$value = function_exists( 'get_field' ) ? get_field( $name, $id ?: get_queried_object_id() ) : null;
	if ( 'option' === $id && is_string( $value ) && isset( vp_shared_labels()[ $name ] ) ) {
		return vp_ui( $value );
	}
	if ( 'option' === $id && is_string( $value ) && ( 'header_cta_url' === $name || 0 === strpos( $name, 'resource_' ) ) ) {
		return vp_language_option_url( $value );
	}
	return $value;
}
function vp_text( $key, $id = false ) {
	return esc_html( (string) vp_field( $key, $id ) );
}
function vp_rows( $name ) {
	return (array) ( vp_field( $name ) ?: array() );
}
function vp_photo( $id, $size, $attrs = array() ) {
	return $id ? wp_get_attachment_image( (int) $id, $size, false, $attrs + array( 'loading' => 'lazy', 'decoding' => 'async' ) ) : '';
}
function vp_gallery_photo( $id, $attrs = array() ) {
	$photo = vp_photo( $id, 'large', $attrs );
	$full  = wp_get_attachment_image_url( (int) $id, 'full' );
	if ( ! $photo || ! $full ) { return $photo; }
	$caption = wp_strip_all_tags( (string) wp_get_attachment_caption( $id ) );
	$alt = trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );
	$label = $alt ? 'View enlarged photo — ' . $alt : 'View enlarged photo';
	return '<a class="gallery-photo" href="' . esc_url( $full ) . '" aria-label="' . esc_attr( $label ) . '" data-caption="' . esc_attr( $caption ) . '">' . $photo . '</a>';
}
function vp_icon_url( $file ) {
	return esc_url( get_theme_file_uri( 'assets/icons/' . $file ) );
}
function vp_url( $url, $local_anchor = false ) {
	$url = trim( (string) $url );
	if ( '' === $url || '#' === $url ) {
		return '';
	}
	if ( preg_match( '/^#form(?:-[0-9]+)?$/D', $url ) ) { return esc_url( $url ); }
	return esc_url( ! $local_anchor && '#' === $url[0] && '#contact' !== $url && ! is_front_page() ? vp_language_home() . $url : $url );
}
function vp_button( $name, $style = 'orange', $id = false ) {
	$url = vp_field( $name . '_url', $id );
	if ( 'header_cta' === $name && ! $url && false === get_option( 'options_header_cta_url' ) ) {
		$url = vp_contact_permalink();
	}
	get_template_part( 'template-parts/cta', null, array(
		'label' => vp_field( $name . '_label', $id ), 'url' => $url, 'style' => $style,
		'loading' => in_array( $name, array( 'hero_cta', 'header_cta' ), true ) ? 'eager' : 'lazy',
	) );
}
function vp_heading( $row, $section ) {
	$label = esc_html( $row[ $section . '_eyebrow' ] );
	if ( '' !== $label ) {
		echo '<p class="eyebrow">' . $label . '</p>';
	}
	echo '<h2>' . nl2br( esc_html( $row[ $section . '_title' ] ) ) . '</h2>';
}
function vp_posts( $type ) {
	return get_posts( array( 'suppress_filters' => false, 'post_type' => $type, 'posts_per_page' => -1, 'post_status' => 'publish', 'orderby' => array( 'menu_order' => 'ASC', 'ID' => 'ASC' ) ) );
}

// Unpublished services are omitted from both service navigation locations.
add_filter( 'wp_nav_menu_objects', function ( $items, $args ) {
	if ( ! in_array( $args->theme_location ?? '', array( 'primary', 'services' ), true ) ) { return $items; }
	return array_filter( $items, function ( $item ) {
		if ( 'post_type' === $item->type && 'service' === $item->object ) { return 'publish' === get_post_status( $item->object_id ); }
		if ( ! preg_match( '/^#service-([0-9]+)$/', $item->url, $match ) ) { return true; }
		return 'service' === get_post_type( $match[1] ) && 'publish' === get_post_status( $match[1] );
	} );
}, 10, 2 );

// Detail and archive views belong to the directory page selected in the menu.
add_filter( 'wp_nav_menu_objects', function ( $items, $args ) {
	if ( ! in_array( $args->theme_location ?? '', array( 'primary', 'explore' ), true ) ) { return $items; }
	if ( is_singular( 'case_study' ) ) {
		$template = 'page-case-studies.php';
	} elseif ( is_singular( 'post' ) || is_home() || is_category() || is_tag() || is_author() || is_tax( 'vp_contributor' ) || is_date() ) {
		$template = 'page-blog.php';
	} else {
		return $items;
	}
	foreach ( $items as $item ) {
		if ( 'page' === $item->object && ! $item->current && get_page_template_slug( $item->object_id ) === $template ) {
			$item->classes[] = 'vp-current-section';
		}
	}
	return $items;
}, 11, 2 );

add_filter( 'nav_menu_item_title', function ( $title, $item, $args, $depth ) {
	if ( 'primary' !== ( $args->theme_location ?? '' ) || 0 === $depth ) { return $title; }
	$icon = '';
	foreach ( (array) $item->classes as $class ) {
		if ( preg_match( '/^vp-icon-(service-[1-5])$/', $class, $match ) ) {
			$file = str_replace( 'service-', 'service-menu-', $match[1] ) . '.svg';
			$icon = '<span class="menu-icon"><img alt="" src="' . vp_icon_url( $file ) . '"></span>';
			break;
		}
	}
	$description = 'custom' === $item->type ? trim( wp_strip_all_tags( $item->post_content ) ) : trim( $item->description );
	return $icon . '<span class="menu-copy"><span>' . $title . '</span>' .
		( '' !== $description ? '<small>' . esc_html( $description ) . '</small>' : '' ) . '</span>';
}, 10, 4 );

// Keep the core menu walker and its hierarchy. Display unassigned custom links as labels.
add_filter( 'walker_nav_menu_start_el', function ( $output, $item, $depth, $args ) {
	if ( empty( $args->theme_location ) ) {
		return $output;
	}
	if ( ! vp_url( $item->url ) ) {
		return preg_replace( '~<a\b[^>]*>(.*?)</a>~s', '<span class="menu-label">$1</span>', $output );
	}
	return $output;
}, 10, 4 );
add_filter( 'nav_menu_link_attributes', function ( $attrs, $item, $args ) {
	if ( in_array( 'vp-current-section', $item->classes, true ) ) { $attrs['aria-current'] = 'location'; }
	if ( ! empty( $args->theme_location ) && isset( $attrs['href'] ) && 0 === strpos( $attrs['href'], '#' ) ) {
		$attrs['href'] = vp_url( $attrs['href'] );
	}
	return $attrs;
}, 10, 3 );

function vp_menu( $location ) {
	wp_nav_menu( array( 'theme_location' => $location, 'container' => false, 'fallback_cb' => false, 'menu_class' => 'menu menu-' . $location ) );
}
function vp_social_destination( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value || '#' === $value ) { return ''; }
	if ( is_email( $value ) ) { return 'mailto:' . $value; }
	if ( preg_match( '/^\+?\(?\d[\d\s().-]*$/', $value ) ) {
		return 'tel:' . preg_replace( '/[^0-9+]/', '', $value );
	}
	if ( preg_match( '~^(?:[\w-]+\.)+[a-z]{2,}(?:[/:?#]|$)~i', $value ) ) { $value = 'https://' . $value; }
	if ( preg_match( '~^https?://~i', $value ) && wp_parse_url( $value, PHP_URL_HOST ) && ! preg_match( '/\s/', $value ) ) { return esc_url_raw( $value ); }
	if ( 0 === stripos( $value, 'mailto:' ) && is_email( explode( '?', substr( $value, 7 ), 2 )[0] ) ) { return esc_url_raw( $value ); }
	if ( preg_match( '/^tel:\+?[\d(][\d\s().-]*(?:;ext=\d+)?$/i', $value ) ) { return esc_url_raw( str_replace( ' ', '', $value ) ); }
	if ( '#' === $value[0] || '/' === $value[0] ) { return esc_url_raw( $value ); }
	return '';
}

function vp_socials( $top = false ) {
	$platforms = array( 'instagram' => 'Instagram', 'tiktok' => 'TikTok', 'mail' => vp_ui( 'Email' ), 'phone' => vp_ui( 'Phone' ), 'linkedin' => 'LinkedIn', 'youtube' => 'YouTube' );
	$location = $top ? 'header' : 'footer';
	$new_tab = vp_field( 'social_new_tab', 'option' );
	$icons = array();
	foreach ( (array) ( vp_field( 'socials', 'option' ) ?: array() ) as $row ) {
		$placement = $row['placement'] ?? 'both';
		if ( $placement && 'both' !== $placement && $location !== $placement ) { continue; }
		$key = $row['platform'] ?? '';
		$loading = $top ? 'eager' : 'lazy';
		if ( 'custom' === $key ) {
			$label = trim( (string) ( $row['custom_label'] ?? '' ) );
			$icon = vp_photo( $row['custom_icon'] ?? 0, 'thumbnail', array( 'alt' => $label, 'loading' => $loading, 'sizes' => $top ? '20px' : '32px' ) );
			if ( ! $icon || '' === $label ) { continue; }
		} elseif ( isset( $platforms[ $key ] ) ) {
			$icon = '<img src="' . vp_icon_url( $key . ( $top ? '-top' : '' ) . '.svg' ) . '" alt="' . esc_attr( $platforms[ $key ] ) . '" loading="' . $loading . '">';
		} else { continue; }
		$value = trim( (string) ( $row['url'] ?? '' ) );
		if ( '' === $value && 'mail' === $key ) { $value = vp_field( 'email', 'option' ); }
		if ( '' === $value && 'phone' === $key ) { $value = vp_field( 'phone', 'option' ); }
		$url = vp_url( vp_social_destination( $value ) );
		$target = $new_tab && preg_match( '~^https?://~i', $url ) ? ' target="_blank" rel="noopener noreferrer"' : '';
		$class = 'social social-' . esc_attr( $key );
		$icons[] = $url ? '<a class="' . $class . '" href="' . $url . '"' . $target . '>' . $icon . '</a>' : '<span class="' . $class . '">' . $icon . '</span>';
	}
	if ( $icons ) {
		echo '<div class="socials">' . implode( '', $icons ) . '</div>';
	}
}
