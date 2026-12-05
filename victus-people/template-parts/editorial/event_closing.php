<section class="closing angle-panel wrap"><div><p class="eyebrow"><?php echo esc_html( $args['eyebrow'] ); ?></p><h2><?php echo vp_case_lines( $args['heading'] ); ?> <em><?php echo esc_html( $args['accent'] ); ?></em></h2></div>
	<div class="closing-action"><p><?php echo vp_case_lines( $args['body'] ); ?></p><?php get_template_part( 'template-parts/cta', null, array( 'label' => $args['button'], 'url' => $args['url'] ?: vp_contact_permalink(), 'style' => 'orange' ) ); ?></div>
</section>
