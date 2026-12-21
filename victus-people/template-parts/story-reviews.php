<?php
if ( empty( $args['stories'] ) ) { return; }
get_template_part( 'template-parts/reviews', null, array(
	'selected_testimonials' => $args['stories'],
	'review_eyebrow'        => $args['eyebrow'] ?? 'Testimonials',
	'review_title'          => $args['heading'] ?? '',
	'section_class'         => 'event-reviews',
	'section_id'            => wp_unique_id( 'event-testimonials-' ),
) );
