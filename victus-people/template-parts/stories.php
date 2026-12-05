<section class="stories wrap" id="client-stories">
	<?php
	get_template_part( 'template-parts/story-gallery', null, array(
		'eyebrow' => $args['score_eyebrow'], 'heading' => $args['score_title'], 'photos' => ( $args['activities'] ?: array() ),
		'video_url' => $args['gallery_video_url'], 'video_poster' => $args['gallery_video_poster'],
		'score' => $args['score_value'], 'note' => $args['score_note'],
	) );
	?>
</section>
