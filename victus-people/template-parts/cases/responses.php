<section class="case-responses panel"><div class="inner">
	<?php if ( $args['heading'] ) : ?><h2><?php echo esc_html( $args['heading'] ); ?></h2><?php endif; ?>
	<?php if ( $args['gauges'] ) : ?><div class="case-gauges"><?php foreach ( $args['gauges'] as $g ) :
		$count = absint( $g['count'] ); $total = absint( $g['total'] ); $ratio = $total ? min( 100, 100 * $count / $total ) : 0; ?>
		<div class="<?php echo $ratio < 50 ? 'below-half' : ''; ?>"><svg aria-hidden="true" viewBox="0 0 200 100"><path d="M 20 100 A 80 80 0 0 1 180 100" pathLength="100"/><path class="gauge-value" d="M 20 100 A 80 80 0 0 1 180 100" pathLength="100" stroke-dasharray="<?php echo esc_attr( $ratio ); ?> 100"/></svg>
		<strong><?php echo esc_html( $count . ' of ' . $total ); ?></strong><p><?php echo esc_html( $g['label'] ); ?></p></div>
	<?php endforeach; ?></div><?php endif; ?>
	<?php if ( $args['quotes'] ) : ?><div class="case-response-quotes"><?php foreach ( $args['quotes'] as $q ) { vp_case_quote( $q ); } ?></div><?php endif; ?>
</div></section>
