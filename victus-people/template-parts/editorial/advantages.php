<section class="about-advantages process panel"><div class="inner">
	<?php vp_case_heading( $args ); if ( $args['stats'] ) : ?>
	<dl class="metrics"><?php foreach ( $args['stats'] as $stat ) : ?><div><dt><?php echo esc_html( $stat['label'] ); ?></dt><dd><span class="metric-figure"><span class="metric-final"><?php echo esc_html( $stat['number'] ); ?></span></span><sup><?php echo esc_html( $stat['unit'] ); ?></sup></dd></div><?php endforeach; ?></dl>
	<?php endif; ?><div class="advantage-grid"><div><?php foreach ( $args['items'] ?: array() as $item ) : ?><div class="advantage"><h3 class="editorial-rule"><?php echo esc_html( $item['title'] ); ?></h3><?php echo vp_case_copy( $item['body'] ); ?></div><?php endforeach; ?></div>
	<?php echo vp_photo( $args['image'], 'large', array( 'sizes' => '(min-width:800px) 46vw, 92vw' ) ); ?></div>
</div></section>
