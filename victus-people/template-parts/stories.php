<section class="stories wrap" id="client-stories">
	<?php
	get_template_part( 'template-parts/story-gallery', null, array(
		'eyebrow' => $args['score_eyebrow'], 'heading' => $args['score_title'], 'photos' => ( $args['activities'] ?: array() ),
		'video_url' => $args['gallery_video_url'], 'video_poster' => $args['gallery_video_poster'],
		'score' => $args['score_value'], 'note' => $args['score_note'],
	) );
	?>
</section>
<?php if ( $args['show_cases'] ?? true ) :
	$ids = vp_home_carousel_posts( 'case_study', $args['featured_cases'] ?? array() );
	if ( $ids ) : ?>
		<section class="home-case-carousel" id="case-studies" data-home-carousel aria-label="Case studies" aria-roledescription="carousel">
			<div class="home-carousel-track home-case-track" data-home-track tabindex="0" role="group" aria-label="Case studies">
				<?php foreach ( $ids as $id ) { get_template_part( 'template-parts/cases/card', null, array( 'id' => $id ) ); } ?>
			</div>
			<div class="wrap">
				<?php get_template_part( 'template-parts/slider-controls', null, array( 'count' => count( $ids ), 'label' => 'case study' ) ); ?>
			</div>
		</section>
	<?php endif; ?>
<?php endif; ?>
