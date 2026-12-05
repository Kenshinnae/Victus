<section class="giving wrap"><div class="two-col"><div>
	<?php vp_heading( $args, 'giving' ); ?>
	<div class="body-copy"><?php echo wpautop( esc_html( $args['giving_copy'] ) ); ?></div>
	<div class="actions"><?php vp_home_button( $args, 'giving_cta', 'navy' ); vp_home_button( $args, 'foundation_cta', 'white' ); ?></div>
</div><?php echo vp_photo( $args['giving_image'], 'large', array( 'class' => 'giving-photo', 'sizes' => '(max-width: 760px) 90vw, 640px' ) ); ?></div></section>
