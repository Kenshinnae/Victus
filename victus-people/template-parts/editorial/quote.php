<section class="about-quote wrap" aria-label="<?php echo esc_attr( vp_ui( 'Our purpose' ) ); ?>"><blockquote><span aria-hidden="true">“</span><?php echo vp_case_lines( $args['quote'] ); ?></blockquote>
	<?php get_template_part( 'template-parts/cta', null, array( 'label' => $args['button'], 'url' => $args['url'], 'style' => 'navy' ) ); ?>
</section>
