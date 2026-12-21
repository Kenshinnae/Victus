<?php
$photos = array_filter( (array) ( $args['photos'] ?? array() ), 'wp_attachment_is_image' );
?>
<div class="satisfaction"><div class="score-content">
	<?php if ( $args['eyebrow'] ) : ?><p class="eyebrow"><?php echo esc_html( $args['eyebrow'] ); ?></p><?php endif; ?>
	<h2><?php echo vp_case_lines( $args['heading'] ); ?></h2>
	<?php if ( $photos ) : ?><div class="gallery" data-gallery>
		<div class="gallery-track" tabindex="0" role="region" aria-label="Workshop photos">
			<?php foreach ( $photos as $id ) :
				echo vp_gallery_photo( $id, array( 'sizes' => '(max-width: 699px) 80vw, 400px' ) );
			endforeach; ?>
		</div>
		<?php get_template_part( 'template-parts/slider-controls', null, array( 'count' => count( $photos ), 'label' => 'workshop photo' ) ); ?>
	</div><?php endif; ?></div>
	<?php if ( is_numeric( $args['score'] ) ) {
		get_template_part( 'template-parts/score', null, array( 'value' => $args['score'], 'note' => $args['note'] ) );
	} ?>
</div>

