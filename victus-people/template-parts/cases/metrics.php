<section class="case-metrics wrap">
	<?php if ( $lead = $args['lead'] ?: vp_field( 'summary' ) ) : ?><p><?php echo vp_case_lines( $lead ); ?></p><?php endif; ?>
	<?php if ( $args['metrics'] ) : ?><dl><?php foreach ( $args['metrics'] as $metric ) : ?><div><dt><?php echo vp_case_lines( $metric['label'] ); ?></dt><dd><?php echo esc_html( $metric['value'] ); ?></dd></div><?php endforeach; ?></dl><?php endif; ?>
	<?php if ( $args['note_prefix'] || $args['note'] ) : ?><p class="case-note"><b><?php echo esc_html( $args['note_prefix'] ); ?></b> <?php echo esc_html( $args['note'] ); ?></p><?php endif; ?>
</section>
