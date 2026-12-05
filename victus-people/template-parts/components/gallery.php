<?php
$photos = $args['photos'] ?? array();
if ( ! $photos ) { return; }
?>
<section class="component-gallery wrap">
	<?php if ( ! empty( $args['heading'] ) ) : ?><h2><?php echo esc_html( $args['heading'] ); ?></h2><?php endif; ?>
	<div class="gallery" data-gallery>
		<div class="gallery-track" tabindex="0" role="region" aria-label="<?php echo esc_attr( $args['heading'] ?: 'Photo gallery' ); ?>">
			<?php foreach ( $photos as $photo ) { echo vp_gallery_photo( $photo, array( 'sizes' => '(max-width: 500px) 84vw, 400px' ) ); } ?>
		</div>
		<?php get_template_part( 'template-parts/slider-controls', null, array( 'count' => count( $photos ), 'label' => 'photo' ) ); ?>
	</div>
</section>
