<?php
defined( 'ABSPATH' ) || exit;

// Mark only images belonging to an archived workshop strip.
add_filter( 'render_block_data', function ( $block ) {
	if ( is_singular( 'service' ) && in_array( 'gallery-track', explode( ' ', $block['attrs']['className'] ?? '' ), true ) ) {
		foreach ( $block['innerBlocks'] as &$child ) {
			if ( 'core/image' === $child['blockName'] ) { $child['attrs']['vpGalleryPhoto'] = true; }
		}
		unset( $child );
	}
	return $block;
} );

add_filter( 'render_block_core/image', function ( $html, $block ) {
	if ( ! is_singular( 'service' ) ) { return $html; }
	if ( ! empty( $block['attrs']['vpGalleryPhoto'] ) && ! empty( $block['attrs']['id'] ) && false === strpos( $html, '<a ' ) ) {
		$photo = vp_gallery_photo( $block['attrs']['id'], array( 'sizes' => '(max-width: 500px) 84vw, 400px' ) );
		if ( $photo ) { return preg_replace_callback( '~<img\b[^>]*>~i', static function () use ( $photo ) { return $photo; }, $html, 1 ); }
	}
	$tag = new WP_HTML_Tag_Processor( $html );
	if ( $tag->next_tag( 'img' ) ) {
		$tag->set_attribute( 'loading', 'lazy' );
		$tag->set_attribute( 'decoding', 'async' );
	}
	return $tag->get_updated_html();
}, 10, 2 );

add_shortcode( 'vp_service_score', function () {
	$home = (int) get_option( 'page_on_front' );
	if ( ! $home ) { return ''; }
	// A hidden score section still supplies the shared service score.
	$layouts = get_post_meta( $home, 'home_sections', true );
	if ( is_array( $layouts ) ) {
		$index = array_search( 'home_score', $layouts, true );
		$value = false === $index ? null : get_post_meta( $home, 'home_sections_' . $index . '_score_value', true );
	} else {
		$value = metadata_exists( 'post', $home, '_home_sections' ) ? null : get_post_meta( $home, 'score_value', true );
	}
	if ( ! is_numeric( $value ) ) { return ''; }
	ob_start();
	get_template_part( 'template-parts/score', null, array( 'value' => $value, 'class' => 'sd-score', 'label' => vp_ui( 'Client satisfaction' ) ) );
	return ob_get_clean();
} );

add_shortcode( 'vp_journey_wheel', function () {
	ob_start();
	get_template_part( 'template-parts/journey-wheel' );
	return ob_get_clean();
} );

// Compatibility for sites displaying a legacy service before migration.
add_filter( 'render_block_core/group', function ( $html, $block ) {
	$classes = explode( ' ', $block['attrs']['className'] ?? '' );
	if ( in_array( 'gallery-track', $classes, true ) ) {
		$tag = new WP_HTML_Tag_Processor( $html );
		if ( $tag->next_tag() ) {
			$tag->set_attribute( 'tabindex', '0' );
			$tag->set_attribute( 'role', 'region' );
			$tag->set_attribute( 'aria-label', 'Workshop photos' );
		}
		return $tag->get_updated_html();
	}
	foreach ( array( 'assessment', 'profile', 'digital', 'email', 'podcast', 'chat' ) as $resource ) {
		if ( ! in_array( 'sd-link-' . $resource, $classes, true ) ) { continue; }
		$url = 'email' === $resource ? vp_social_destination( vp_field( 'email', 'option' ) ) : vp_field( 'resource_' . $resource, 'option' );
		if ( ! $url || false !== strpos( $html, '<a ' ) ) { return $html; }
		// Link the visible caption. Its stretched hit area also covers the artwork.
		return preg_replace_callback( '~<p([^>]*)>(.*?)</p>~s', static function ( $match ) use ( $url ) {
			return '<p' . $match[1] . '><a class="sd-resource-link" href="' . esc_url( $url ) . '">' . $match[2] . '</a></p>';
		}, $html, 1 );
	}
	if ( ! in_array( 'sd-gallery', $classes, true ) ) { return $html; }
	$tag = new WP_HTML_Tag_Processor( $html );
	if ( ! $tag->next_tag() ) { return $html; }
	$tag->set_attribute( 'data-gallery', '' );
	$html = $tag->get_updated_html();
	$count = 0;
	foreach ( $block['innerBlocks'] as $child ) {
		if ( ! in_array( 'gallery-track', explode( ' ', $child['attrs']['className'] ?? '' ), true ) ) { continue; }
		$count = count( array_filter( $child['innerBlocks'], static function ( $slide ) { return 'core/image' === $slide['blockName']; } ) );
	}
	ob_start();
	get_template_part( 'template-parts/slider-controls', null, array( 'count' => $count, 'label' => 'workshop photo' ) );
	$controls = ob_get_clean();
	return preg_replace( '~</div>\s*$~', $controls . '</div>', $html, 1 );
}, 10, 2 );

// Preserve unlinked button labels in archived service content.
add_filter( 'render_block_core/button', function ( $html, $block ) {
	if ( ! is_singular( 'service' ) ) { return $html; }
	$tag = new WP_HTML_Tag_Processor( $html );
	if ( ! $tag->next_tag( 'a' ) ) { return $html; }
	$classes = $block['attrs']['className'] ?? '';
	if ( preg_match( '/\bsd-action-(navy|orange)\b/', $classes, $matches ) ) {
		ob_start();
		get_template_part( 'template-parts/cta', null, array(
			'label' => wp_specialchars_decode( trim( wp_strip_all_tags( $html ) ), ENT_QUOTES ),
			'url' => $tag->get_attribute( 'href' ) ?: '', 'style' => $matches[1],
		) );
		return '<div class="wp-block-button ' . esc_attr( $classes ) . '">' . ob_get_clean() . '</div>';
	}
	if ( ! $tag->get_attribute( 'href' ) ) {
		return preg_replace( '~<a(\s[^>]*)>(.*?)</a>~s', '<span$1>$2</span>', $html, 1 );
	}
	return $html;
}, 10, 2 );
