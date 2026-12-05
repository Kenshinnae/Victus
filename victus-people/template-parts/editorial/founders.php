<section class="founders wrap"><div>
	<?php vp_case_heading( $args ); echo vp_case_copy( $args['intro'] ); ?>
</div><div class="founder-story">
	<h3 class="editorial-rule"><?php echo esc_html( $args['subheading'] ); ?></h3>
	<div class="founder-text"><?php echo vp_case_copy( $args['body'] ); ?></div>
	<?php if ( $args['byline'] || $args['bio'] ) : ?><footer><strong><?php echo esc_html( $args['byline'] ); ?></strong><p><?php echo esc_html( $args['bio'] ); ?></p></footer><?php endif; ?>
</div></section>
