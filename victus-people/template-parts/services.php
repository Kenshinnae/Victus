<?php
$section_id = $args['section_id'] ?? 'services';
$services = isset( $args['section_id'] )
	? array_map( 'get_post', vp_home_carousel_posts( 'service', $args['selected_services'] ?? array() ) )
	: vp_posts( 'service' );
if ( ! $services && isset( $args['section_id'] ) ) { return; }
?>
<section id="<?php echo esc_attr( $section_id ); ?>" class="services panel soft"><div class="inner">
	<div class="section-intro"><div><?php vp_heading( $args, 'service' ); ?></div><?php if ( $args['service_intro'] ) : ?><p><?php echo nl2br( esc_html( $args['service_intro'] ) ); ?></p><?php endif; ?></div>
	<?php if ( $services ) : ?><div class="service-grid" tabindex="0" aria-label="Services"><?php foreach ( $services as $i => $service ) {
		get_template_part( 'template-parts/service-card', null, array( 'post' => $service, 'featured' => 0 === $i, 'prefix' => 'services' === $section_id ? 'service' : $section_id ) );
	} ?></div><?php endif; ?>
</div></section>
