<?php
$photos = $args['photos'] ?: array();
$video = vp_event_youtube_id( $args['video_url'] ?? '' );
if ( $video && ! empty( $args['video_poster'] ) ) {
	array_splice( $photos, min( 3, count( $photos ) ), 0, array( 'video' ) );
}
?>
<div class="satisfaction"><div class="score-content">
	<?php if ( $args['eyebrow'] ) : ?><p class="eyebrow"><?php echo esc_html( $args['eyebrow'] ); ?></p><?php endif; ?>
	<h2><?php echo vp_case_lines( $args['heading'] ); ?></h2>
	<?php if ( $photos ) : ?><div class="gallery" data-gallery>
		<div class="gallery-track" tabindex="0" role="region" aria-label="Workshop photos and highlights">
			<?php foreach ( $photos as $id ) :
				if ( 'video' === $id ) : ?>
					<div class="workshop-video"><a href="<?php echo esc_url( $args['video_url'] ); ?>" data-video="<?php echo esc_attr( $video ); ?>" aria-label="Watch the Victus People workshop highlights"><?php echo vp_photo( $args['video_poster'], 'large' ); ?></a></div>
				<?php else : echo vp_gallery_photo( $id, array( 'sizes' => '(max-width: 699px) 80vw, 400px' ) );
				endif;
			endforeach; ?>
		</div>
		<?php get_template_part( 'template-parts/slider-controls', null, array( 'count' => count( $photos ), 'label' => 'workshop slide' ) ); ?>
	</div><?php endif; ?></div>
	<?php if ( is_numeric( $args['score'] ) ) {
		get_template_part( 'template-parts/score', null, array( 'value' => $args['score'], 'note' => $args['note'] ) );
	} ?>
</div>

