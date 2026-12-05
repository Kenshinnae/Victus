<?php $services = vp_posts( 'service' ); ?>
<section id="services" class="services panel soft"><div class="inner">
	<div class="section-intro"><div><?php vp_heading( $args, 'service' ); ?></div><p><?php echo nl2br( esc_html( $args['service_intro'] ) ); ?></p></div>
	<?php if ( $services ) : ?><div class="service-grid" tabindex="0" aria-label="Services"><?php foreach ( $services as $i => $service ) {
		get_template_part( 'template-parts/service-card', null, array( 'post' => $service, 'featured' => 0 === $i ) );
	} ?></div><?php endif; ?>
</div></section>
