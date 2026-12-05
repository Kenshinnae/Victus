<?php
$id = $args['id'];
$context = vp_field( 'context', $id ) ?: vp_field( 'position', $id );
$summary = vp_field( 'summary', $id ) ?: vp_field( 'quote', $id );
$value = vp_field( 'metric_value', $id );
?>
<article class="case-card"><a href="<?php echo esc_url( get_permalink( $id ) ); ?>">
	<?php if ( $context ) : ?><p class="case-card-context"><?php echo esc_html( $context ); ?></p><?php endif; ?>
	<div class="case-card-surface"><div class="case-card-copy"><h3><?php echo esc_html( get_the_title( $id ) ); ?></h3>
		<?php if ( $summary ) : ?><p><?php echo esc_html( $summary ); ?></p><?php endif; ?></div>
		<?php if ( '' !== (string) $value ) : ?><div class="case-card-metric"><div><span><?php echo vp_text( 'metric_prefix', $id ); ?></span><b><?php echo esc_html( $value ); ?></b></div><small><?php echo vp_case_lines( vp_field( 'metric_caption', $id ) ); ?></small></div><?php endif; ?>
	</div>
</a></article>
