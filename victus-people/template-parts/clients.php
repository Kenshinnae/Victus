<?php if ( $metrics = ( $args['metrics'] ?: array() ) ) : ?>
<dl class="metrics"><?php foreach ( $metrics as $metric ) : ?>
	<div><dt><?php echo esc_html( $metric['label'] ); ?></dt><dd><span class="metric-figure"><span class="metric-final"><?php echo esc_html( $metric['number'] ); ?></span></span><sup><?php echo esc_html( $metric['unit'] ); ?></sup></dd></div>
<?php endforeach; ?></dl>
<?php endif; ?>
<?php if ( $logos = ( $args['clients'] ?: array() ) ) : ?>
<section class="clients wrap"<?php if ( isset( $args['section_id'] ) ) { echo ' id="' . esc_attr( $args['section_id'] ) . '"'; } ?> aria-label="<?php echo esc_attr( $args['client_heading'] ); ?>">
	<h2 class="eyebrow"><?php echo esc_html( $args['client_heading'] ); ?></h2>
	<div class="logo-window"><div class="logo-track"><?php for ( $copy = 0; $copy < 2; $copy++ ) : ?>
		<div class="logo-run"<?php echo $copy ? ' aria-hidden="true"' : ''; ?>><?php foreach ( $logos as $logo ) :
			$width = absint( get_post_meta( $logo, '_vp_logo_width', true ) );
			$height = absint( get_post_meta( $logo, '_vp_logo_height', true ) );
			echo vp_photo( $logo, 'medium', array( 'class' => 'client-logo', 'style' => $width && $height ? sprintf( 'width:%dpx;height:%dpx', $width, $height ) : '' ) );
		endforeach; ?></div>
	<?php endfor; ?></div></div>
</section>
<?php endif; ?>
