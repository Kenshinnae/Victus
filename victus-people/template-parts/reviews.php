<section class="stories wrap"<?php if ( $args['stories_anchor'] ) { echo ' id="client-stories"'; } ?>>
	<?php
	get_template_part( 'template-parts/story-reviews', null, array(
		'heading' => $args['review_heading'], 'stories' => wp_list_pluck( vp_posts( 'case_study' ), 'ID' ),
	) );
	?>
</section>
