<?php
defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_meta( 'page', '_directory_sections_layout_meta', array(
		'type' => 'object', 'single' => true, 'show_in_rest' => false, 'revisions_enabled' => true,
	) );
}, 20 );

function vp_case_lines( $text ) {
	return nl2br( esc_html( (string) $text ), false );
}

function vp_case_heading( $row ) {
	if ( ! empty( $row['eyebrow'] ) ) { echo '<p class="eyebrow">' . esc_html( $row['eyebrow'] ) . '</p>'; }
	if ( ! empty( $row['heading'] ) ) { echo '<h2>' . vp_case_lines( $row['heading'] ) . '</h2>'; }
}

function vp_case_copy( $text ) {
	$text = esc_html( (string) $text );
	// Keep pasted bullet lists editable in the same plain-text field.
	if ( false !== strpos( $text, '•' ) ) {
		$text = preg_replace_callback( '/(?:^•[ \t]+[^\r\n]+(?:\R|$))+/mu', static function ( $match ) {
			$items = preg_split( '/^•[ \t]+/mu', trim( $match[0] ), -1, PREG_SPLIT_NO_EMPTY );
			return '<ul><li>' . implode( '</li><li>', array_map( 'trim', $items ) ) . '</li></ul>';
		}, $text );
	}
	return wpautop( $text );
}

function vp_case_quote( $row, $class = 'case-quote-card' ) {
	if ( empty( $row['quote'] ) ) { return; }
	?>
	<blockquote class="<?php echo esc_attr( $class ); ?>">
		<span class="case-quote-mark" aria-hidden="true">“</span>
		<div><?php echo vp_case_copy( $row['quote'] ); ?></div>
		<?php if ( ! empty( $row['author'] ) ) : ?><cite><?php echo esc_html( $row['author'] ); ?></cite><?php endif; ?>
	</blockquote>
	<?php
}

function vp_case_button( $row ) {
	get_template_part( 'template-parts/cta', null, array( 'label' => $row['button'] ?? '', 'url' => $row['url'] ?? '', 'style' => 'orange' ) );
}

function vp_case_directory_sections() {
	$rows = vp_rows( 'directory_sections' );
	$names = wp_list_pluck( $rows, 'acf_fc_layout' );
	$intro = 'banner';
	if ( ! in_array( $intro, $names, true ) ) {
		echo '<h1 class="' . ( ( $rows || metadata_exists( 'post', get_the_ID(), '_directory_sections' ) ) ? 'sr-only' : 'wrap case-fallback-title vp-enter' ) . '">' . esc_html( get_the_title() ) . '</h1>';
	}
	foreach ( $rows as $index => $row ) {
		if ( vp_render_component( $row ) ) { continue; }
		$name = $row['acf_fc_layout'];
		$row['index'] = $index;
		$row['primary_heading'] = array_search( $intro, $names, true ) === $index;
		get_template_part( 'template-parts/cases/' . sanitize_key( $name ), null, $row );
	}
}

function vp_case_story_order() {
	return array( 'introduction', 'metrics', 'quotation', 'starting_point', 'timeline', 'findings', 'agreements', 'results', 'responses', 'next_steps' );
}

function vp_case_original_quotation( $id ) {
	$person = get_post_meta( $id, 'person', true );
	if ( ! $person && 'testimonial' === get_post_type( $id ) ) { $person = get_the_title( $id ); }
	$byline = array( $person, get_post_meta( $id, 'position', true ) );
	return array( 'visible' => 1, 'quote' => get_post_meta( $id, 'quote', true ), 'author' => implode( ', ', array_filter( $byline ) ) );
}

function vp_case_wheel_layer( $key, $placement ) {
	printf( '<image aria-hidden="true" pointer-events="none" href="%s" x="%s" y="%s" width="%s" height="%s"/>',
		esc_url( get_theme_file_uri( 'assets/case-chart/' . $key . '.webp' ) ), esc_attr( $placement['x'] ), esc_attr( $placement['y'] ), esc_attr( $placement['width'] ), esc_attr( $placement['height'] ) );
}

function vp_case_wheel_data( $row ) {
	$colours = array( 'red', 'blue', 'yellow', 'green' );
	$counts = array_intersect_key( $row, array_flip( $colours ) );
	$entered = array_filter( $counts, 'is_numeric' );
	$row['energies'] = array();
	$row['caption'] = '';
	if ( ! $entered ) { return $row; }

	foreach ( $colours as $colour ) {
		$copy = vp_field( 'field_vp_options_case_energy_' . $colour, 'option' );
		$row['energies'][] = array(
			'energy' => $colour, 'people' => absint( $counts[ $colour ] ?? 0 ),
			'label' => $copy['label'], 'description' => $copy['description'],
		);
	}
	$total = array_sum( wp_list_pluck( $row['energies'], 'people' ) );
	$row['caption'] = sprintf( 'Leading colour energy, %d team %s', $total, 1 === $total ? 'member' : 'members' );
	return $row;
}

// An attribution or trend setting alone has no visible content. Zero is a valid result.
function vp_case_row_has_content( $row ) {
	if ( ! is_array( $row ) ) { return false; }
	unset( $row['author'], $row['trend'] );
	foreach ( $row as $value ) {
		if ( is_array( $value ) ? ! empty( $value ) : '' !== trim( (string) $value ) ) { return true; }
	}
	return false;
}

function vp_case_detail_sections() {
	foreach ( vp_case_story_order() as $section ) {
		$row = vp_field( 'field_vp_case_case_' . $section, get_the_ID() );
		if ( 'introduction' === $section ) {
			if ( is_array( $row ) && empty( $row['visible'] ) ) {
				echo '<h1 class="sr-only">' . esc_html( get_the_title() ) . '</h1>';
			} else {
				get_template_part( 'template-parts/cases/introduction', null, array( 'heading' => $row['heading'] ?? '', 'primary_heading' => true ) );
			}
			continue;
		}
		if ( empty( $row['visible'] ) ) { continue; }
		unset( $row['visible'] );
		if ( 'metrics' === $section && empty( $row['lead'] ) ) { $row['lead'] = vp_field( 'summary' ); }

		foreach ( $row as $field => $value ) {
			if ( is_array( $value ) ) { $row[ $field ] = array_values( array_filter( $value, 'vp_case_row_has_content' ) ); }
		}
		// Table and progress column labels only appear alongside their data.
		$content = array_diff_key( $row, array_flip( array( 'measure', 'before', 'after', 'change', 'worked', 'growing' ) ) );
		if ( ! vp_case_row_has_content( $content ) ) { continue; }
		if ( 'findings' === $section ) { $row = vp_case_wheel_data( $row ); }
		if ( 'quotation' === $section && vp_field( 'quote' ) ) {
			get_template_part( 'template-parts/cases/testimonial', null, $row );
		} else {
			get_template_part( 'template-parts/cases/' . $section, null, $row );
		}
	}
	get_template_part( 'template-parts/cases/recommendation' );
}

// Keep curated cases at the front while letting WordPress paginate all published cases.
add_filter( 'posts_orderby', function ( $order, $query ) {
	$pinned = $query->get( 'vp_pinned_cases' ) ?: $query->get( 'vp_pinned_posts' );
	if ( ! is_array( $pinned ) || ! $pinned ) { return $order; }
	global $wpdb;
	$ids = implode( ',', array_map( 'absint', $pinned ) );
	$rank = "FIELD({$wpdb->posts}.ID, $ids)";
	return "($rank = 0) ASC, $rank ASC, " . $order;
}, 10, 2 );
