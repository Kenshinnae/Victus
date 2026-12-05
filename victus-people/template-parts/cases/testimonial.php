<section class="case-legacy wrap">
	<?php echo vp_photo( get_post_thumbnail_id(), 'large' ); ?>
	<div><?php vp_case_quote( $args ); ?>
	<?php echo vp_photo( vp_field( 'logo' ), 'medium', array( 'class' => 'case-client-logo' ) ); ?></div>
</section>
